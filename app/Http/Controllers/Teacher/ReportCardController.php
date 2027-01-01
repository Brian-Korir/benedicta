<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Term;
use App\Services\ReportCardService;
use App\Support\TeacherContext;
use Illuminate\Http\Request;

class ReportCardController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::with('gradeLevel')->orderBy('name')->get();
        $terms = Term::with('academicYear')->orderByDesc('id')->get();

        $defaultClassId = SchoolClass::withCount('students')->orderByDesc('students_count')->value('id');
        $classId = $request->integer('class_id') ?: $defaultClassId;
        $termId = $request->integer('term_id') ?: Term::query()->where('is_current', true)->value('id');

        $class = $classId ? SchoolClass::find($classId) : null;
        $term = $termId ? Term::find($termId) : null;

        $cards = ReportCard::with('student')
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->when($termId, fn ($q) => $q->where('term_id', $termId))
            ->latest('id')
            ->get();

        return view('teacher.report-cards.index', compact('classes', 'terms', 'classId', 'termId', 'class', 'term', 'cards'));
    }

    public function generate(Request $request, ReportCardService $service, TeacherContext $teacher)
    {
        $data = $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
            'term_id' => 'required|integer|exists:terms,id',
        ]);

        $class = SchoolClass::findOrFail($data['class_id']);
        $term = Term::findOrFail($data['term_id']);

        $cards = $service->generateForClass(
            $class,
            $term,
            $term->academic_year_id,
            $teacher->id()
        );

        return redirect()
            ->route('teacher.report-cards', ['class_id' => $class->id, 'term_id' => $term->id])
            ->with('success', "Generated {$cards->count()} report cards for {$class->name} · {$term->name}.");
    }

    public function show(ReportCard $reportCard)
    {
        $reportCard->load(['subjects', 'student.guardians', 'term', 'school']);

        return view('teacher.report-cards.show', compact('reportCard'));
    }
}
