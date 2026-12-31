<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\Stream;
use App\Support\SchoolContext;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = app(SchoolContext::class)->id();

        $classes = SchoolClass::query()
            ->with(['gradeLevel', 'stream', 'academicYear'])
            ->withCount('students')
            ->orderBy('academic_year_id', 'desc')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $streams = Stream::query()->orderBy('sort_order')->orderBy('name')->get();
        $grades = GradeLevel::orderBy('sequence')->get();
        $years = AcademicYear::query()->orderByDesc('id')->get();
        $currentYear = AcademicYear::query()->where('is_current', true)->first() ?? $years->first();

        $editing = $request->integer('edit')
            ? SchoolClass::with(['gradeLevel', 'stream'])->find($request->integer('edit'))
            : null;

        return view('classes.index', compact('classes', 'streams', 'grades', 'years', 'currentYear', 'editing'));
    }

    public function store(Request $request)
    {
        $data = $this->validateClass($request);
        $data['school_id'] = app(SchoolContext::class)->id();

        if (empty($data['academic_year_id'])) {
            $data['academic_year_id'] = AcademicYear::query()->where('is_current', true)->value('id')
                ?? AcademicYear::query()->value('id');
        }

        SchoolClass::create($data);

        return redirect()->route('classes.index')->with('success', 'Class created.');
    }

    public function update(Request $request, SchoolClass $class)
    {
        $data = $this->validateClass($request);
        $class->update($data);

        return redirect()->route('classes.index')->with('success', 'Class updated.');
    }

    public function destroy(SchoolClass $class)
    {
        if ($class->students()->exists()) {
            return back()->with('error', 'Cannot delete a class that still has learners. Move or transfer them first.');
        }

        $class->delete();

        return redirect()->route('classes.index')->with('success', 'Class deleted.');
    }

    private function validateClass(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'grade_level_id' => ['required', 'integer', 'exists:grade_levels,id'],
            'stream_id' => ['nullable', 'integer', 'exists:streams,id'],
            'academic_year_id' => ['nullable', 'integer', 'exists:academic_years,id'],
            'class_teacher_name' => ['nullable', 'string', 'max:120'],
            'room' => ['nullable', 'string', 'max:40'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
