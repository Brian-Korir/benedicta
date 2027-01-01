<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\GradeLevel;
use App\Models\Guardian;
use App\Models\InAppNotification;
use App\Models\NotificationLog;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Services\AfricaTalkingService;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private function school(): School
    {
        return School::create(['name' => 'SMS School', 'code' => 'SMS', 'status' => 'active']);
    }

    public function test_sms_segmentation_and_cost_estimate(): void
    {
        $sms = app(AfricaTalkingService::class);

        $this->assertSame(1, $sms->segments('Hello parent'));
        $this->assertGreaterThanOrEqual(2, $sms->segments(str_repeat('a', 200)));

        $estimate = $sms->estimate(10, 'Hello');
        $this->assertSame(10, $estimate['recipients']);
        $this->assertSame(10, $estimate['total_segments']); // 1 segment each
        $this->assertEqualsWithDelta(8.0, $estimate['cost'], 0.01); // 10 × 1 × KSh 0.80
    }

    public function test_notice_dispatch_writes_sms_email_and_in_app(): void
    {
        $school = $this->school();
        $guardian = Guardian::create([
            'school_id' => $school->id, 'first_name' => 'P', 'last_name' => 'G',
            'phone' => '0712345678', 'email' => 'parent@example.ke',
        ]);
        $user = User::create([
            'name' => 'P G', 'email' => 'parent@example.ke', 'password' => 'password',
            'role' => 'parent', 'school_id' => $school->id, 'guardian_id' => $guardian->id,
        ]);

        $service = app(NotificationService::class);
        $counts = $service->dispatch(
            'notice',
            $service->audience('parents'),
            'Term update',
            'School opens on Monday.',
            ['sms', 'email', 'in_app']
        );

        $this->assertSame(1, $counts['sms']);
        $this->assertSame(1, $counts['email']);
        $this->assertSame(1, $counts['in_app']);
        $this->assertDatabaseHas('notification_logs', ['event' => 'notice', 'channel' => 'sms', 'status' => 'sent']);
        $this->assertDatabaseHas('in_app_notifications', ['user_id' => $user->id, 'event' => 'notice']);
    }

    public function test_absence_alert_is_idempotent_per_attendance_record(): void
    {
        $school = $this->school();

        $grade = GradeLevel::create(['code' => 'G7', 'name' => 'Grade 7', 'stage' => 'junior_secondary', 'sequence' => 9]);
        $year = AcademicYear::create(['school_id' => $school->id, 'name' => '2026', 'is_current' => true]);
        $class = SchoolClass::create([
            'school_id' => $school->id, 'academic_year_id' => $year->id,
            'grade_level_id' => $grade->id, 'name' => 'Grade 7A',
        ]);

        $guardian = Guardian::create([
            'school_id' => $school->id, 'first_name' => 'David', 'last_name' => 'Mwangi',
            'phone' => '0712345678', 'email' => 'd@example.ke',
        ]);
        $parentUser = User::create([
            'name' => 'David Mwangi', 'email' => 'd@example.ke', 'password' => 'password',
            'role' => 'parent', 'school_id' => $school->id, 'guardian_id' => $guardian->id,
        ]);
        $student = Student::create([
            'school_id' => $school->id, 'admission_no' => 'ADM-ABS-1',
            'first_name' => 'Brian', 'last_name' => 'Mwangi', 'gender' => 'Male',
            'date_of_birth' => '2013-01-01', 'admission_date' => '2026-01-10',
            'current_class_id' => $class->id, 'status' => 'active',
        ]);
        $guardian->students()->attach($student->id, ['school_id' => $school->id]);

        $session = AttendanceSession::create([
            'school_id' => $school->id, 'class_id' => $class->id,
            'date' => '2026-01-14', 'session_type' => 'full',
        ]);
        $record = AttendanceRecord::create([
            'school_id' => $school->id, 'attendance_session_id' => $session->id,
            'student_id' => $student->id, 'class_id' => $class->id, 'status' => 'absent',
        ]);

        $service = app(NotificationService::class);
        $service->notifyAbsence($record);
        $service->notifyAbsence($record); // offline replay / repeated save

        $this->assertSame(1, NotificationLog::where('event', 'absence')->where('channel', 'sms')->count());
        $this->assertSame(1, NotificationLog::where('event', 'absence')->where('channel', 'email')->count());
        $this->assertSame(1, InAppNotification::where('user_id', $parentUser->id)->where('event', 'absence')->count());
        // One row per channel (3), not doubled by the replay.
        $this->assertSame(3, NotificationLog::where('event', 'absence')->count());
    }

    public function test_parent_can_open_personal_inbox_but_cannot_send_staff_notice(): void
    {
        $school = $this->school();
        $parent = User::create([
            'name' => 'Parent', 'email' => 'p2@test.ke', 'password' => 'password',
            'role' => 'parent', 'school_id' => $school->id,
        ]);
        $admin = User::create([
            'name' => 'Admin', 'email' => 'a2@test.ke', 'password' => 'password',
            'role' => 'admin', 'school_id' => $school->id,
        ]);

        $this->actingAs($parent)->get('/notifications')->assertOk();
        $this->actingAs($parent)->post('/notifications/send', [
            'audience' => 'parents', 'title' => 'x', 'body' => 'y', 'channels' => ['sms'],
        ])->assertForbidden();
        $this->actingAs($parent)->post('/notifications/preview-cost', [
            'audience' => 'parents', 'message' => 'hi',
        ])->assertForbidden();

        // Staff centre + cost preview work for admin.
        $this->actingAs($admin)->get('/notifications')->assertOk();
        $this->actingAs($admin)->postJson('/notifications/preview-cost', [
            'audience' => 'parents', 'message' => 'Hello',
        ])->assertOk()->assertJsonStructure(['total', 'sms', 'sms_estimate']);
    }
}
