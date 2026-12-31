<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Student;
use App\Services\AdmissionService;
use Illuminate\Http\Request;

class FamilyController extends Controller
{
    public function index(Request $request)
    {
        $guardians = Guardian::query()
            ->with(['students.currentClass.gradeLevel'])
            ->withCount('students')
            ->orderBy('last_name')
            ->paginate(20)
            ->withQueryString();

        $students = Student::query()
            ->orderBy('last_name')->orderBy('first_name')
            ->get(['id', 'first_name', 'middle_name', 'last_name', 'admission_no']);

        return view('families.index', compact('guardians', 'students'));
    }

    /**
     * Link an existing learner (sibling) to an existing guardian/parent.
     */
    public function link(Request $request, AdmissionService $admissions)
    {
        $data = $request->validate([
            'guardian_id' => ['required', 'integer', 'exists:guardians,id'],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'relationship' => ['nullable', 'string', 'max:30'],
        ]);

        $guardian = Guardian::findOrFail($data['guardian_id']);
        $student = Student::findOrFail($data['student_id']);

        $admissions->linkGuardian($student, $guardian, [
            'relationship' => $data['relationship'] ?: ($guardian->relationship ?: 'Parent'),
        ]);

        return back()->with('success', "{$student->full_name} is now linked to {$guardian->full_name}.");
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'relationship' => ['nullable', 'string', 'max:30'],
            'occupation' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:200'],
        ]);

        Guardian::create($data);

        return back()->with('success', 'Guardian/parent added. You can now link learners to them.');
    }
}
