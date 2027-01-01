<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentScore;
use App\Models\AuditLog;
use App\Models\SchoolClass;
use App\Models\Strand;
use App\Models\Subject;
use App\Models\Term;
use App\Services\CbcService;
use App\Support\SchoolContext;
use App\Support\TeacherContext;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::with('gradeLevel')->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $terms = Term::with('academicYear')->orderByDesc('id')->get();

        $classId = $request->integer('class_id') ?: null;
        $subjectId = $request->integer('subject_id') ?: null;
        $termId = $request->integer('term_id') ?: null;

        $class = $classId ? SchoolClass::with('gradeLevel')->find($classId) : null;

        $strands = $subjectId
            ? Strand::with('subStrands')->where('subject_id', $subjectId)->orderBy('sequence')->get()
            : collect();

        $students = ($class)
            ? $class->students()->where('status', 'active')->orderBy('last_name')->orderBy('first_name')->get()
            : collect();

        $assessments = ($classId && $subjectId)
            ? Assessment::with(['strand', 'subStrand'])
                ->where('class_id', $classId)->where('subject_id', $subjectId)
                ->latest('assessment_date')->get()
            : collect();

        return view('teacher.assessments', compact(
            'classes', 'subjects', 'terms', 'classId', 'subjectId', 'termId',
            'class', 'strands', 'students', 'assessments'
        ));
    }

    public function store(Request $request, CbcService $cbc, TeacherContext $teacher)
    {
        $data = $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
            'subject_id' => 'required|integer|exists:subjects,id',
            'term_id' => 'nullable|integer|exists:terms,id',
            'title' => 'required|string|max:160',
            'type' => 'required|string|max:24',
            'assessment_date' => 'required|date',
            'max_score' => 'nullable|numeric|min:1|max:1000',
            'strand_id' => 'nullable|integer|exists:strands,id',
            'sub_strand_id' => 'nullable|integer|exists:sub_strands,id',
            'scores' => 'nullable|array',
            'scores.*' => 'nullable|numeric',
            'comments' => 'nullable|array',
            'comments.*' => 'nullable|string|max:255',
        ]);

        $maxScore = (float) ($data['max_score'] ?? 100);

        $assessment = Assessment::create([
            'school_id' => app(SchoolContext::class)->id(),
            'class_id' => $data['class_id'],
            'subject_id' => $data['subject_id'],
            'teacher_id' => $teacher->id(),
            'term_id' => $data['term_id'] ?? null,
            'strand_id' => $data['strand_id'] ?? null,
            'sub_strand_id' => $data['sub_strand_id'] ?? null,
            'title' => $data['title'],
            'type' => $data['type'],
            'assessment_date' => $data['assessment_date'],
            'max_score' => $maxScore,
            'status' => 'published',
        ]);

        $count = 0;
        foreach (($data['scores'] ?? []) as $studentId => $rawScore) {
            if ($rawScore === null || $rawScore === '') {
                continue;
            }
            $score = (float) $rawScore;
            $level = $cbc->levelFor($score, $maxScore);

            AssessmentScore::create([
                'school_id' => $assessment->school_id,
                'assessment_id' => $assessment->id,
                'student_id' => (int) $studentId,
                'score' => $score,
                'level' => $level,
                'comment' => $data['comments'][$studentId] ?? null,
                'assessed_by' => $teacher->id(),
            ]);
            $count++;
        }

        AuditLog::record('assessment.created', $assessment, [
            'title' => $assessment->title,
            'class_id' => $assessment->class_id,
            'scores' => $count,
        ]);

        return redirect()
            ->route('teacher.assessments', [
                'class_id' => $data['class_id'],
                'subject_id' => $data['subject_id'],
                'term_id' => $data['term_id'] ?? null,
            ])
            ->with('success', "Assessment saved with {$count} learner scores (CBC levels auto-assigned).");
    }

    public function destroy(Assessment $assessment)
    {
        $assessment->delete();

        return back()->with('success', 'Assessment removed.');
    }
}
