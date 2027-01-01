<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\AttendanceRecord;
use App\Models\ReportCard;
use App\Models\ReportCardSubject;
use App\Models\SchoolClass;
use App\Models\Term;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportCardService
{
    public function __construct(public CbcService $cbc)
    {
    }

    /**
     * Generate (or refresh) report cards for every learner in a class for a term.
     *
     * @return Collection<int, ReportCard>
     */
    public function generateForClass(SchoolClass $class, Term $term, ?int $academicYearId = null, ?int $teacherId = null): Collection
    {
        $schoolId = $class->school_id;

        $assessments = Assessment::query()
            ->with('scores')
            ->where('class_id', $class->id)
            ->where('term_id', $term->id)
            ->where('status', 'published')
            ->get();

        $students = $class->students()->where('status', 'active')->orderBy('last_name')->get();

        $cards = collect();

        DB::transaction(function () use ($students, $class, $term, $academicYearId, $teacherId, $schoolId, $assessments, &$cards) {
            foreach ($students as $student) {
                // Group percentage scores by subject.
                $bySubject = [];
                foreach ($assessments as $assessment) {
                    $score = $assessment->scores->firstWhere('student_id', $student->id);
                    if (! $score || $score->score === null) {
                        continue;
                    }
                    $percentage = $this->cbc->percentage((float) $score->score, (float) $assessment->max_score);
                    $bySubject[$assessment->subject_id]['name'] = $assessment->subject?->name ?? 'Learning area';
                    $bySubject[$assessment->subject_id]['values'][] = $percentage;
                }

                $subjectRows = [];
                $percentages = [];
                foreach ($bySubject as $subjectId => $data) {
                    $avg = round(array_sum($data['values']) / count($data['values']), 1);
                    $level = $this->cbc->levelFor($avg, 100);
                    $percentages[] = $avg;
                    $subjectRows[] = [
                        'school_id' => $schoolId,
                        'subject_id' => $subjectId,
                        'subject_name' => $data['name'],
                        'score' => $avg,
                        'level' => $level,
                        'comment' => $this->cbc->comment($level),
                    ];
                }

                $mean = $percentages ? round(array_sum($percentages) / count($percentages), 1) : null;
                $overall = $mean !== null ? $this->cbc->levelFor($mean, 100) : null;

                // Attendance for this term's sessions.
                $attendanceTotal = AttendanceRecord::query()
                    ->where('student_id', $student->id)
                    ->whereHas('session', fn ($q) => $q->where('term_id', $term->id))
                    ->count();
                $attendancePresent = AttendanceRecord::query()
                    ->where('student_id', $student->id)
                    ->whereHas('session', fn ($q) => $q->where('term_id', $term->id))
                    ->whereIn('status', ['present', 'late'])
                    ->count();

                $card = ReportCard::query()->updateOrCreate(
                    ['student_id' => $student->id, 'term_id' => $term->id],
                    [
                        'school_id' => $schoolId,
                        'academic_year_id' => $academicYearId ?? $term->academic_year_id,
                        'class_id' => $class->id,
                        'generated_by' => $teacherId,
                        'mean_score' => $mean,
                        'overall_level' => $overall,
                        'attendance_present' => $attendancePresent,
                        'attendance_total' => $attendanceTotal,
                        'teacher_comment' => $this->cbc->comment($overall),
                        'status' => 'published',
                        'published_at' => now(),
                    ]
                );

                ReportCardSubject::query()->where('report_card_id', $card->id)->delete();
                foreach ($subjectRows as $row) {
                    $card->subjects()->create($row);
                }

                $cards->push($card->fresh('subjects'));
            }
        });

        return $cards;
    }
}
