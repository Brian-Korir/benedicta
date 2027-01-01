<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Student;
use App\Models\Term;
use App\Support\SchoolContext;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * Build the one-tap roster with any existing attendance for the date.
     *
     * @return array{students:\Illuminate\Support\Collection, session:?AttendanceSession, statuses:array<int,string>}
     */
    public function roster(int $classId, ?string $date = null, string $sessionType = 'full'): array
    {
        $date = $date ?: now()->toDateString();
        $schoolId = app(SchoolContext::class)->id();

        $students = Student::query()
            ->where('current_class_id', $classId)
            ->where('status', 'active')
            ->orderBy('last_name')->orderBy('first_name')
            ->get(['id', 'first_name', 'middle_name', 'last_name', 'gender', 'photo_path']);

        $session = AttendanceSession::query()
            ->with('records')
            ->where('class_id', $classId)
            ->whereDate('date', $date)
            ->where('session_type', $sessionType)
            ->first();

        $statuses = [];
        if ($session) {
            foreach ($session->records as $record) {
                $statuses[$record->student_id] = $record->status;
            }
        }

        return compact('students', 'session', 'statuses');
    }

    /**
     * Idempotently save (or replay from the offline outbox) a full register.
     *
     * @param  array<string, mixed>  $data
     */
    public function save(array $data): AttendanceSession
    {
        return DB::transaction(function () use ($data) {
            $schoolId = (int) ($data['school_id'] ?? app(SchoolContext::class)->id());
            $termId = $data['term_id'] ?? Term::query()->where('is_current', true)->value('id');

            $session = AttendanceSession::query()->updateOrCreate(
                [
                    'class_id' => $data['class_id'],
                    'date' => $data['date'],
                    'session_type' => $data['session_type'] ?? 'full',
                ],
                [
                    'school_id' => $schoolId,
                    'academic_year_id' => $data['academic_year_id'] ?? null,
                    'term_id' => $termId,
                    'taken_by' => $data['teacher_id'] ?? null,
                    'taken_at' => now(),
                    'notes' => $data['notes'] ?? null,
                ]
            );

            foreach (($data['records'] ?? []) as $row) {
                $studentId = (int) ($row['student_id'] ?? 0);
                if (! $studentId) {
                    continue;
                }

                $status = in_array($row['status'] ?? 'present', AttendanceRecord::STATUSES, true)
                    ? $row['status']
                    : 'present';

                AttendanceRecord::query()->updateOrCreate(
                    [
                        'attendance_session_id' => $session->id,
                        'student_id' => $studentId,
                    ],
                    [
                        'school_id' => $schoolId,
                        'class_id' => $data['class_id'],
                        'status' => $status,
                        'note' => $row['note'] ?? null,
                        'recorded_by' => $data['teacher_id'] ?? null,
                    ]
                );
            }

            return $session->fresh('records');
        });
    }
}
