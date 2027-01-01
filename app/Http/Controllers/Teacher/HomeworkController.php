<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Support\TeacherContext;
use Illuminate\Http\Request;

class HomeworkController extends Controller
{
    public function index()
    {
        $homework = Homework::with(['schoolClass.gradeLevel', 'subject'])
            ->latest('due_date')->paginate(12);

        $classes = SchoolClass::with('gradeLevel')->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('teacher.homework', compact('homework', 'classes', 'subjects'));
    }

    public function store(Request $request, TeacherContext $teacher)
    {
        $data = $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
            'subject_id' => 'required|integer|exists:subjects,id',
            'title' => 'required|string|max:160',
            'instructions' => 'nullable|string|max:2000',
            'assigned_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:assigned_date',
        ]);

        $data['teacher_id'] = $teacher->id();
        Homework::create($data);

        return back()->with('success', 'Homework assigned to class.');
    }

    public function destroy(Homework $homework)
    {
        $homework->delete();

        return back()->with('success', 'Homework removed.');
    }
}
