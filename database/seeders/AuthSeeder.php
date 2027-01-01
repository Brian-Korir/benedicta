<?php

namespace Database\Seeders;

use App\Models\Guardian;
use App\Models\Message;
use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;

class AuthSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::where('code', 'BEN')->first();
        if (! $school) {
            return;
        }

        $teacher = Teacher::where('staff_no', 'TCH001')->first();
        $guardian = Guardian::where('phone', '0712345678')->first();
        $student = Student::where('first_name', 'Brian')->where('last_name', 'Mwangi')->first();

        $accounts = [
            ['email' => 'admin@benedicta.sc.ke', 'name' => 'Wanjiku Kamau', 'role' => 'admin', 'teacher_id' => null, 'guardian_id' => null, 'student_id' => null],
            ['email' => 'bursar@benedicta.sc.ke', 'name' => 'John Ochieng', 'role' => 'bursar', 'teacher_id' => null, 'guardian_id' => null, 'student_id' => null],
            ['email' => 'teacher@benedicta.sc.ke', 'name' => 'Brian Kiprop', 'role' => 'teacher', 'teacher_id' => $teacher?->id, 'guardian_id' => null, 'student_id' => null],
            ['email' => 'parent@benedicta.sc.ke', 'name' => 'David Mwangi', 'role' => 'parent', 'teacher_id' => null, 'guardian_id' => $guardian?->id, 'student_id' => null],
            ['email' => 'student@benedicta.sc.ke', 'name' => 'Brian Mwangi', 'role' => 'student', 'teacher_id' => null, 'guardian_id' => null, 'student_id' => $student?->id],
        ];

        foreach ($accounts as $a) {
            User::updateOrCreate(
                ['email' => $a['email']],
                [
                    'name' => $a['name'],
                    'password' => 'password',
                    'role' => $a['role'],
                    'school_id' => $school->id,
                    'teacher_id' => $a['teacher_id'],
                    'guardian_id' => $a['guardian_id'],
                    'student_id' => $a['student_id'],
                    'status' => 'active',
                ]
            );
        }

        // A welcome teacher -> parent message so the parent inbox is not empty.
        if ($guardian && $student && $teacher) {
            Message::firstOrCreate(
                ['guardian_id' => $guardian->id, 'subject' => 'Welcome to the parent portal'],
                [
                    'school_id' => $school->id,
                    'student_id' => $student->id,
                    'teacher_id' => $teacher->id,
                    'sender_role' => 'teacher',
                    'recipient_role' => 'parent',
                    'body' => 'Habari David! You can now follow Brian’s attendance, CBC results and fee balance here. Fee payments via M-Pesa are confirmed instantly. — Mr. Kiprop',
                ]
            );
        }
    }
}
