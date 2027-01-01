<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Services\AttendanceService;
use App\Support\TeacherContext;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::with('gradeLevel')->withCount('students')->orderBy('name')->get();
        // Land on the teacher's fullest class for a useful first view.
        $defaultClassId = $classes->sortByDesc('students_count')->first()?->id ?? $classes->first()?->id;

        return view('teacher.attendance', compact('classes', 'defaultClassId'));
    }

    /**
     * JSON roster for the one-tap screen (also cached by the service worker).
     */
    public function roster(Request $request, AttendanceService $attendance)
    {
        $data = $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
            'date' => 'nullable|date',
            'session_type' => 'nullable|string|in:full,morning,afternoon',
        ]);

        $roster = $attendance->roster(
            (int) $data['class_id'],
            $data['date'] ?? null,
            $data['session_type'] ?? 'full'
        );

        return response()->json([
            'students' => $roster['students']->map(fn ($s) => [
                'id' => $s->id,
                'name' => $s->full_name,
                'gender' => $s->gender,
            ]),
            'statuses' => $roster['statuses'],
            'session_id' => $roster['session']?->id,
            'date' => $data['date'] ?? now()->toDateString(),
        ]);
    }

    /**
     * Save a single register (online path). The same payload shape is queued offline.
     */
    public function save(Request $request, AttendanceService $attendance, TeacherContext $teacher, \App\Services\NotificationService $notifications)
    {
        $payload = $this->validatedPayload($request);
        $payload['teacher_id'] = $teacher->id();

        $session = $attendance->save($payload);
        $this->notifyAbsences($session, $notifications);

        return response()->json([
            'ok' => true,
            'session_id' => $session->id,
            'saved' => $session->records->count(),
        ]);
    }

    /**
     * Flush the offline outbox: an array of register payloads.
     */
    public function sync(Request $request, AttendanceService $attendance, TeacherContext $teacher, \App\Services\NotificationService $notifications)
    {
        $sessions = $request->input('sessions', []);
        $synced = 0;
        $ids = [];

        foreach ($sessions as $data) {
            if (! is_array($data) || empty($data['class_id']) || empty($data['date']) || empty($data['records'])) {
                continue;
            }
            $data['teacher_id'] = $teacher->id();
            $session = $attendance->save($data);
            $this->notifyAbsences($session, $notifications);
            $synced++;
            $ids[] = $session->id;
        }

        return response()->json(['ok' => true, 'synced' => $synced, 'session_ids' => $ids]);
    }

    /**
     * Send absence alerts for any absent record in a saved session.
     * The notification service de-duplicates by attendance record id,
     * so offline replays / repeated saves never send twice.
     */
    private function notifyAbsences(\App\Models\AttendanceSession $session, \App\Services\NotificationService $notifications): void
    {
        $session->loadMissing('records');
        foreach ($session->records->where('status', 'absent') as $record) {
            try {
                $notifications->notifyAbsence($record);
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }

    private function validatedPayload(Request $request): array
    {
        return $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
            'date' => 'required|date',
            'session_type' => 'nullable|string|in:full,morning,afternoon',
            'term_id' => 'nullable|integer',
            'academic_year_id' => 'nullable|integer',
            'records' => 'required|array',
            'records.*.student_id' => 'required|integer',
            'records.*.status' => 'required|string|in:present,absent,late,excused,sick',
            'records.*.note' => 'nullable|string|max:160',
        ]);
    }
}
