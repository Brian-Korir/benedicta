<?php

namespace App\Http\Controllers;

use App\Models\GradeLevel;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Stream;
use App\Models\Student;
use App\Services\AdmissionService;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query()
            ->with(['currentClass.gradeLevel', 'currentClass.stream', 'guardians']);

        if ($q = trim((string) $request->input('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('first_name', 'like', "%{$q}%")
                    ->orWhere('middle_name', 'like', "%{$q}%")
                    ->orWhere('last_name', 'like', "%{$q}%")
                    ->orWhere('admission_no', 'like', "%{$q}%")
                    ->orWhere('upi_no', 'like', "%{$q}%");
            });
        }

        if ($classId = (int) $request->input('class')) {
            $query->where('current_class_id', $classId);
        }

        $status = (string) $request->input('status', 'active');
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $students = $query->orderBy('last_name')->orderBy('first_name')
            ->paginate(15)->withQueryString();

        $classes = SchoolClass::with('gradeLevel')->orderBy('name')->get();

        return view('students.index', compact('students', 'classes', 'status'));
    }

    public function create()
    {
        $grades = GradeLevel::orderBy('sequence')->get();
        $streams = Stream::orderBy('sort_order')->orderBy('name')->get();
        $classes = SchoolClass::with(['gradeLevel', 'stream'])->orderBy('name')->get();
        $guardians = Guardian::orderBy('last_name')->limit(100)->get();

        return view('students.create', compact('grades', 'streams', 'classes', 'guardians'));
    }

    public function store(Request $request, AdmissionService $admissions)
    {
        $data = $this->validateStudent($request);

        $guardian = null;
        if (! empty($data['guardian_id'])) {
            $guardian = Guardian::find($data['guardian_id']);
        }

        $student = $admissions->admit($data, $guardian);

        return redirect()->route('students.show', $student)
            ->with('success', "{$student->full_name} admitted — admission no. {$student->admission_no}.");
    }

    public function show(Student $student)
    {
        $student->load([
            'currentClass.gradeLevel', 'currentClass.stream',
            'guardians',
            'transfers.fromClass', 'transfers.toClass',
        ]);
        $guardians = Guardian::orderBy('last_name')->get();

        return view('students.show', compact('student', 'guardians'));
    }

    private function validateStudent(Request $request): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'middle_name' => ['nullable', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'gender' => ['required', 'in:Male,Female'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'upi_no' => ['nullable', 'string', 'max:40'],
            'birth_certificate_no' => ['nullable', 'string', 'max:40'],
            'nationality' => ['nullable', 'string', 'max:60'],
            'county' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:200'],
            'admission_date' => ['nullable', 'date'],
            'current_class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'boarding_status' => ['nullable', 'in:day,boarding'],
            'previous_school' => ['nullable', 'string', 'max:160'],
            'guardian_id' => ['nullable', 'integer', 'exists:guardians,id'],
            'guardian_first_name' => ['nullable', 'string', 'max:80'],
            'guardian_last_name' => ['nullable', 'string', 'max:80'],
            'guardian_phone' => ['nullable', 'string', 'max:30'],
            'guardian_email' => ['nullable', 'email', 'max:120'],
            'guardian_relationship' => ['nullable', 'string', 'max:30'],
        ]);
    }
}
