<?php

namespace Tests\Feature;

use App\Models\Guardian;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalAccessTest extends TestCase
{
    use RefreshDatabase;

    private function school(string $code = 'TST'): School
    {
        return School::create([
            'name' => 'Test School ' . $code,
            'code' => $code,
            'status' => 'active',
            'curriculum' => 'CBC',
        ]);
    }

    private function student(School $school, array $attributes = []): Student
    {
        return Student::create(array_merge([
            'school_id' => $school->id,
            'admission_no' => 'ADM-' . uniqid(),
            'first_name' => 'Child',
            'last_name' => 'Learner',
            'gender' => 'Female',
            'date_of_birth' => '2014-01-01',
            'admission_date' => '2026-01-10',
            'status' => 'active',
        ], $attributes));
    }

    private function guardian(School $school, array $attributes = []): Guardian
    {
        return Guardian::create(array_merge([
            'school_id' => $school->id,
            'first_name' => 'Parent',
            'last_name' => 'Guardian',
            'phone' => '0700' . random_int(100000, 999999),
        ], $attributes));
    }

    private function user(School $school, string $role, array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => ucfirst($role) . ' User',
            'email' => $role . uniqid() . '@test.ke',
            'password' => 'password',
            'role' => $role,
            'school_id' => $school->id,
            'status' => 'active',
        ], $attributes));
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/parent')->assertRedirect('/login');
        $this->get('/student')->assertRedirect('/login');
        $this->get('/finance')->assertRedirect('/login');
        $this->get('/teacher/attendance')->assertRedirect('/login');
    }

    public function test_parent_only_sees_their_own_child_and_not_other_school_learners(): void
    {
        $schoolA = $this->school('AAA');
        $schoolB = $this->school('BBB');

        $guardianA = $this->guardian($schoolA, ['first_name' => 'David']);
        $childA = $this->student($schoolA, ['first_name' => 'Alice', 'last_name' => 'Mwangi']);
        $guardianA->students()->attach($childA->id, ['school_id' => $schoolA->id]);

        $guardianB = $this->guardian($schoolB);
        $childB = $this->student($schoolB, ['first_name' => 'Bella', 'last_name' => 'Other']);
        $guardianB->students()->attach($childB->id, ['school_id' => $schoolB->id]);

        $parent = $this->user($schoolA, 'parent', ['guardian_id' => $guardianA->id, 'name' => 'David Mwangi']);

        // Own dashboard renders the linked child.
        $response = $this->actingAs($parent)->get('/parent');
        $response->assertOk();
        $response->assertSee('Alice');
        $response->assertDontSee('Bella');

        // Asking for another learner's id is forbidden (ownership, not just hidden UI).
        $this->actingAs($parent)->get('/parent?child=' . $childB->id)->assertForbidden();

        // Pay Now for a non-owned child is also forbidden.
        $this->actingAs($parent)->post('/parent/pay', [
            'child_id' => $childB->id,
            'amount' => 100,
        ])->assertForbidden();
    }

    public function test_student_portal_shows_only_the_logged_in_learner(): void
    {
        $schoolA = $this->school('AAA');
        $schoolB = $this->school('BBB');

        $studentA = $this->student($schoolA, ['first_name' => 'Sam', 'last_name' => 'Own']);
        $studentB = $this->student($schoolB, ['first_name' => 'Bella', 'last_name' => 'Stranger']);

        $studentUser = $this->user($schoolA, 'student', ['student_id' => $studentA->id, 'name' => 'Sam Own']);

        $response = $this->actingAs($studentUser)->get('/student');
        $response->assertOk();
        $response->assertSee('Sam');
        $response->assertDontSee('Bella');
        // No peer / other learner admission numbers leak.
        $response->assertDontSee($studentB->admission_no);
    }

    public function test_role_boundaries_are_enforced(): void
    {
        $school = $this->school('AAA');

        $admin = $this->user($school, 'admin');
        $bursar = $this->user($school, 'bursar');
        $teacher = $this->user($school, 'teacher');
        $parent = $this->user($school, 'parent');
        $student = $this->user($school, 'student', ['student_id' => $this->student($school)->id]);

        // Admin can open admissions and finance.
        $this->actingAs($admin)->get('/students')->assertOk();
        $this->actingAs($admin)->get('/finance')->assertOk();

        // Bursar reaches finance but not the admissions module.
        $this->actingAs($bursar)->get('/finance')->assertOk();
        $this->actingAs($bursar)->get('/students')->assertForbidden();

        // Teacher reaches the teacher portal but not finance/admissions.
        $this->actingAs($teacher)->get('/teacher/attendance')->assertOk();
        $this->actingAs($teacher)->get('/finance')->assertForbidden();
        $this->actingAs($teacher)->get('/students')->assertForbidden();

        // Parent / student cannot enter staff areas.
        $this->actingAs($parent)->get('/finance')->assertForbidden();
        $this->actingAs($parent)->get('/teacher/attendance')->assertForbidden();
        $this->actingAs($parent)->get('/students')->assertForbidden();
        $this->actingAs($student)->get('/parent')->assertForbidden();
        $this->actingAs($student)->get('/finance')->assertForbidden();
    }

    public function test_admin_cannot_open_a_learner_from_another_school(): void
    {
        $schoolA = $this->school('AAA');
        $schoolB = $this->school('BBB');

        $own = $this->student($schoolA, ['first_name' => 'OwnKid']);
        $foreign = $this->student($schoolB, ['first_name' => 'ForeignKid']);
        $admin = $this->user($schoolA, 'admin');

        $this->actingAs($admin)->get('/students/' . $own->id)->assertOk();
        // Tenant global scope makes the foreign learner invisible -> 404, not 200/403.
        $this->actingAs($admin)->get('/students/' . $foreign->id)->assertNotFound();
    }

    public function test_login_page_is_public_and_login_authenticates(): void
    {
        $this->get('/login')->assertOk();

        $school = $this->school('AAA');
        $user = $this->user($school, 'parent', ['email' => 'parent@test.ke', 'password' => 'password']);

        $this->post('/login', ['email' => 'parent@test.ke', 'password' => 'password'])
            ->assertRedirect('/parent');

        $this->assertAuthenticatedAs($user);
    }
}
