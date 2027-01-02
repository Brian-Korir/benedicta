<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\AuditLog;
use App\Models\Bursary;
use App\Models\ClassSubject;
use App\Models\Homework;
use App\Models\Invoice;
use App\Models\MpesaTransaction;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use App\Support\TeacherContext;
use Carbon\Carbon;

/**
 * Live, school-scoped figures for the role dashboards.
 * Every query runs through the models' BelongsToSchool global scope,
 * so one school's dashboard can never read another school's rows.
 */
class DashboardMetricsService
{
    public function __construct(public TeacherContext $teacherContext)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function for(string $role): array
    {
        return match ($role) {
            'admin' => $this->admin(),
            'bursar' => $this->bursar(),
            'teacher' => $this->teacher(),
            default => [],
        };
    }

    /* ------------------------------------------------------------------ */
    /* Admin                                                               */
    /* ------------------------------------------------------------------ */

    private function admin(): array
    {
        $studentCount = Student::count();
        $teacherCount = Teacher::count();
        $classCount = SchoolClass::count();

        $attTotal = AttendanceRecord::count();
        $attPresent = AttendanceRecord::whereIn('status', ['present', 'late'])->count();
        $attendanceRate = $attTotal ? (int) round($attPresent / $attTotal * 100) : 0;

        $feesCollected = (float) Payment::where('status', 'completed')->sum('amount');
        $feesOutstanding = (float) Invoice::whereIn('status', ['issued', 'partial', 'overdue'])->sum('balance');

        // Enrollment by grade.
        $enrollment = Student::with('currentClass.gradeLevel')->get()
            ->groupBy(fn (Student $s) => $s->currentClass?->gradeLevel?->name ?? 'Ungraded')
            ->map(fn ($group, $name) => ['label' => $name, 'value' => $group->count()])
            ->sortBy('label')->values()->all();

        // Attendance rate per grade.
        $gradeAttendance = AttendanceRecord::with('student.currentClass.gradeLevel')->get()
            ->groupBy(fn (AttendanceRecord $r) => $r->student?->currentClass?->gradeLevel?->name ?? 'Other')
            ->map(function ($records, $grade) {
                $total = $records->count();
                $present = $records->whereIn('status', ['present', 'late'])->count();

                return ['grade' => $grade, 'pct' => $total ? (int) round($present / $total * 100) : 0];
            })->sortBy('grade')->values()->all();

        // CBC level distribution from published report cards.
        $levelCounts = ReportCard::whereNotNull('overall_level')
            ->selectRaw('overall_level as level, COUNT(*) as total')
            ->groupBy('overall_level')->pluck('total', 'level');
        $colors = ['EE' => '#10b981', 'ME' => '#0ea5e9', 'AE' => '#f59e0b', 'BE' => '#f43f5e'];
        $cbc = collect(['EE', 'ME', 'AE', 'BE'])
            ->map(fn ($l) => ['label' => $l, 'value' => (int) ($levelCounts[$l] ?? 0), 'color' => $colors[$l]])
            ->filter(fn ($s) => $s['value'] > 0)->values()->all();

        $recentAdmissions = Student::with(['currentClass.gradeLevel', 'guardians'])
            ->latest('id')->limit(6)->get();

        // Real "needs attention" items (empty when nothing is pending).
        $attention = [];
        $unmatchedMpesa = MpesaTransaction::where('status', 'unmatched')->count();
        if ($unmatchedMpesa > 0) {
            $attention[] = ['label' => "{$unmatchedMpesa} unmatched M-Pesa transaction(s)", 'icon' => 'mobile', 'tone' => 'warning', 'url' => route('finance.mpesa')];
        }
        $overdueInvoices = Invoice::whereIn('status', ['issued', 'partial'])
            ->whereDate('due_date', '<', today())->count();
        if ($overdueInvoices > 0) {
            $attention[] = ['label' => "{$overdueInvoices} overdue invoice(s)", 'icon' => 'alert', 'tone' => 'danger', 'url' => route('finance.invoices')];
        }
        $absentToday = AttendanceRecord::where('status', 'absent')
            ->whereHas('session', fn ($q) => $q->whereDate('date', today()))->count();
        if ($absentToday > 0) {
            $attention[] = ['label' => "{$absentToday} learner(s) absent today", 'icon' => 'clipboard-check', 'tone' => 'info', 'url' => route('teacher.attendance')];
        }

        $activity = AuditLog::latest('id')->limit(6)->get();

        return compact(
            'studentCount', 'teacherCount', 'classCount', 'attendanceRate',
            'feesCollected', 'feesOutstanding', 'enrollment', 'gradeAttendance',
            'cbc', 'recentAdmissions', 'attention', 'activity'
        );
    }

    /* ------------------------------------------------------------------ */
    /* Bursar                                                              */
    /* ------------------------------------------------------------------ */

    private function bursar(): array
    {
        $collected = (float) Payment::where('status', 'completed')->sum('amount');
        $outstanding = (float) Invoice::whereIn('status', ['issued', 'partial', 'overdue'])->sum('balance');
        $bursaryTotal = (float) Bursary::sum('amount');
        $mpesaMatched = (float) MpesaTransaction::where('status', 'matched')->sum('amount');
        $unmatched = MpesaTransaction::where('status', 'unmatched')->count();
        $mpesaCount = MpesaTransaction::count();

        // Last 7 days collections (in KSh thousands for readable bars).
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $payments = Payment::where('status', 'completed')
            ->where('payment_date', '>=', $days->first()->toDateString())->get();
        $weekly = $days->map(function (Carbon $day) use ($payments) {
            $sum = (float) $payments->filter(fn ($p) => $p->payment_date && $p->payment_date->equalTo($day))->sum('amount');

            return ['label' => $day->format('D'), 'value' => round($sum / 1000, 1), 'display' => number_format($sum / 1000, 1) . 'k'];
        })->all();

        // Payments by channel.
        $methodRows = Payment::where('status', 'completed')
            ->selectRaw('method, COUNT(*) as c, SUM(amount) as total')
            ->groupBy('method')->get();
        $methodColors = ['mpesa' => '#16a34a', 'cash' => '#0ea5e9', 'bank' => '#6366f1', 'cheque' => '#f59e0b'];
        $methods = $methodRows->map(fn ($r) => [
            'label' => strtoupper($r->method),
            'value' => (float) $r->total,
            'color' => $methodColors[$r->method] ?? '#0d9488',
        ])->values()->all();

        // Collection progress per grade.
        $gradeCollection = Invoice::with('student.currentClass.gradeLevel')->get()
            ->groupBy(fn (Invoice $i) => $i->student?->currentClass?->gradeLevel?->name ?? 'Other')
            ->map(function ($invoices, $grade) {
                $total = (float) $invoices->sum('total');
                $balance = (float) $invoices->sum('balance');
                $paid = max(0, $total - $balance);
                $pct = $total > 0 ? (int) round($paid / $total * 100) : 0;

                return ['grade' => $grade, 'pct' => $pct];
            })->sortBy('grade')->values()->all();

        $recentPayments = Payment::with('student')->latest('id')->limit(7)->get();

        $topArrears = Invoice::whereIn('status', ['issued', 'partial', 'overdue'])
            ->selectRaw('student_id, SUM(balance) as balance_total')
            ->groupBy('student_id')->orderByDesc('balance_total')->limit(6)
            ->with('student')->get();

        $recentBursaries = Bursary::with('student')->latest('id')->limit(4)->get();

        return compact(
            'collected', 'outstanding', 'bursaryTotal', 'mpesaMatched', 'unmatched',
            'mpesaCount', 'weekly', 'methods', 'gradeCollection',
            'recentPayments', 'topArrears', 'recentBursaries'
        );
    }

    /* ------------------------------------------------------------------ */
    /* Teacher                                                             */
    /* ------------------------------------------------------------------ */

    private function teacher(): array
    {
        $teacher = $this->teacherContext->teacher();
        $teacherId = $teacher?->id;

        $assignments = ClassSubject::with(['schoolClass.gradeLevel', 'subject'])
            ->when($teacherId, fn ($q) => $q->where('teacher_id', $teacherId))
            ->get();

        $classIds = $assignments->pluck('class_id')->unique()->values();
        $classCount = $classIds->count();
        $studentCount = Student::whereIn('current_class_id', $classIds)->count();

        $todayDow = (int) now()->format('N');
        $todayEntries = TimetableEntry::with('subject')
            ->where('day_of_week', $todayDow)
            ->when($teacherId, fn ($q) => $q->where('teacher_id', $teacherId))
            ->orderBy('start_time')->get();
        $nextEntry = $todayEntries->first();

        $sessionsToday = AttendanceSession::whereDate('date', today())
            ->whereIn('class_id', $classIds)->get();
        $registersDone = $sessionsToday->count();

        $pendingAssessments = Assessment::with(['subject', 'schoolClass'])
            ->withCount('scores')
            ->when($teacherId, fn ($q) => $q->where('teacher_id', $teacherId))
            ->latest('id')->limit(6)->get()
            ->map(function (Assessment $a) {
                $total = Student::where('current_class_id', $a->class_id)->where('status', 'active')->count();

                return [
                    'id' => $a->id,
                    'title' => $a->title,
                    'type' => $a->type,
                    'subject' => $a->subject?->name,
                    'class' => $a->schoolClass?->name,
                    'scores' => (int) $a->scores_count,
                    'total' => $total,
                ];
            })->all();

        $homework = Homework::with(['subject', 'schoolClass'])
            ->when($teacherId, fn ($q) => $q->where('teacher_id', $teacherId))
            ->latest('due_date')->limit(5)->get();

        $myClasses = $assignments->map(fn (ClassSubject $cs) => [
            'name' => $cs->schoolClass?->name,
            'grade' => $cs->schoolClass?->gradeLevel?->name,
            'subject' => $cs->subject?->name,
            'students' => $cs->schoolClass ? Student::where('current_class_id', $cs->class_id)->count() : 0,
        ])->values()->all();

        return compact(
            'teacher', 'classCount', 'studentCount', 'todayEntries', 'nextEntry',
            'registersDone', 'pendingAssessments', 'homework', 'myClasses'
        );
    }
}
