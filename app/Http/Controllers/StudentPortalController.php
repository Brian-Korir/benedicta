<?php

namespace App\Http\Controllers;

use App\Models\AssessmentScore;
use App\Models\AttendanceRecord;
use App\Models\Homework;
use App\Models\ReportCard;
use App\Models\TimetableEntry;
use App\Services\BadgeService;

class StudentPortalController extends Controller
{
    private function student()
    {
        $student = auth()->user()->student;
        abort_unless($student, 403, 'No learner profile is linked to this account.');

        return $student;
    }

    public function dashboard(BadgeService $badges)
    {
        $student = $this->student();
        $classId = $student->current_class_id;

        $timetable = $classId
            ? TimetableEntry::with('subject')
                ->where('class_id', $classId)
                ->orderBy('day_of_week')->orderBy('start_time')
                ->get()->groupBy('day_of_week')
            : collect();

        $homework = $classId
            ? Homework::with('subject')->where('class_id', $classId)
                ->latest('due_date')->limit(8)->get()
            : collect();

        $reportCard = ReportCard::with('subjects')->where('student_id', $student->id)->latest('id')->first();

        // Progress chart: latest report-card subject percentages (own data only).
        $progress = $reportCard?->subjects->map(fn ($s) => [
            'name' => $s->subject_name,
            'score' => (float) $s->score,
            'level' => $s->level,
        ]) ?? collect();

        if ($progress->isEmpty()) {
            $progress = AssessmentScore::with('assessment.subject')
                ->where('student_id', $student->id)->get()
                ->groupBy(fn ($sc) => $sc->assessment?->subject?->name ?? 'Learning area')
                ->map(fn ($rows, $name) => [
                    'name' => $name,
                    'score' => round($rows->avg('score'), 1),
                    'level' => null,
                ])->values();
        }

        $attTotal = AttendanceRecord::where('student_id', $student->id)->count();
        $attPresent = AttendanceRecord::where('student_id', $student->id)->whereIn('status', ['present', 'late'])->count();
        $attPct = $attTotal ? (int) round($attPresent / $attTotal * 100) : 100;

        $earnedBadges = $badges->for($student);

        // Privacy: no rank, position, class average or peer scores are queried or shown.
        return view('student.dashboard', compact(
            'student', 'timetable', 'homework', 'reportCard', 'progress',
            'attPct', 'attTotal', 'earnedBadges'
        ));
    }

    /**
     * Student-accessible printable report card, restricted to the student's own card.
     */
    public function reportCard(ReportCard $reportCard)
    {
        $student = $this->student();
        abort_unless($reportCard->student_id === $student->id, 403);

        $reportCard->load(['subjects', 'student.guardians', 'term', 'school']);

        return view('teacher.report-cards.show', compact('reportCard'));
    }
}
