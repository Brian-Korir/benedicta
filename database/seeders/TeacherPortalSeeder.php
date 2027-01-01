<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\AssessmentScore;
use App\Models\AttendanceSession;
use App\Models\ClassSubject;
use App\Models\Homework;
use App\Models\SchoolClass;
use App\Models\Strand;
use App\Models\Subject;
use App\Models\SubStrand;
use App\Models\Teacher;
use App\Models\Term;
use App\Models\Student;
use App\Services\AttendanceService;
use App\Services\CbcService;
use App\Services\FinanceService;
use App\Services\ReportCardService;
use App\Support\SchoolContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TeacherPortalSeeder extends Seeder
{
    public function run(
        AttendanceService $attendance,
        ReportCardService $reports,
        FinanceService $finance,
        CbcService $cbc
    ): void {
        $school = \App\Models\School::where('code', 'BEN')->first();
        if (! $school) {
            return;
        }
        app(SchoolContext::class)->setSchool($school);

        $term = Term::whereHas('academicYear', fn ($q) => $q->where('name', '2026'))
            ->where('sequence', 1)->first() ?? Term::first();

        $class = SchoolClass::where('name', 'Grade 7A')->first();
        if (! $class) {
            return;
        }

        // ---- Teachers ----
        $brian = Teacher::updateOrCreate(
            ['school_id' => $school->id, 'staff_no' => 'TCH001'],
            ['first_name' => 'Brian', 'middle_name' => 'Kiprop', 'last_name' => 'Rono', 'gender' => 'Male',
             'phone' => '0712000111', 'tsc_number' => 'TSC/88421', 'designation' => 'Mathematics & Integrated Science', 'status' => 'active']
        );
        $mercy = Teacher::updateOrCreate(
            ['school_id' => $school->id, 'staff_no' => 'TCH002'],
            ['first_name' => 'Mercy', 'middle_name' => 'Wanjiku', 'last_name' => 'Achieng', 'gender' => 'Female',
             'phone' => '0722000222', 'tsc_number' => 'TSC/77103', 'designation' => 'English & Kiswahili', 'status' => 'active']
        );

        // ---- CBC learning areas (Junior Secondary) ----
        $subjects = [
            ['MATH', 'Mathematics', 'Math'],
            ['ENG', 'English', 'English'],
            ['KISW', 'Kiswahili', 'Kisw'],
            ['INT-SCI', 'Integrated Science', 'Int. Sci'],
            ['SOC', 'Social Studies', 'Social'],
            ['CRE', 'Religious Education', 'CRE'],
            ['CA', 'Creative Arts & Sports', 'Creative'],
            ['PRE-TECH', 'Pre-Technical Studies', 'Pre-Tech'],
        ];
        $subjectModels = [];
        foreach ($subjects as [$code, $name, $short]) {
            $subjectModels[$code] = Subject::updateOrCreate(
                ['school_id' => $school->id, 'code' => $code],
                ['name' => $name, 'short_name' => $short, 'is_learning_area' => true, 'category' => 'compulsory', 'is_active' => true]
            );
        }

        ClassSubject::updateOrCreate(['class_id' => $class->id, 'subject_id' => $subjectModels['MATH']->id],
            ['school_id' => $school->id, 'teacher_id' => $brian->id, 'lessons_per_week' => 5]);
        ClassSubject::updateOrCreate(['class_id' => $class->id, 'subject_id' => $subjectModels['INT-SCI']->id],
            ['school_id' => $school->id, 'teacher_id' => $brian->id, 'lessons_per_week' => 4]);
        ClassSubject::updateOrCreate(['class_id' => $class->id, 'subject_id' => $subjectModels['ENG']->id],
            ['school_id' => $school->id, 'teacher_id' => $mercy->id, 'lessons_per_week' => 5]);

        // ---- Ensure a healthy Grade 7A roster for the teacher demo ----
        $this->topUpRoster($school->id, $class->id, 8);

        // ---- CBC strands & sub-strands ----
        $this->seedMathStrands($school->id, $subjectModels['MATH']->id);
        $this->seedScienceStrands($school->id, $subjectModels['INT-SCI']->id);

        $mathStrand = Strand::where('subject_id', $subjectModels['MATH']->id)->where('name', 'Numbers')->first();
        $mathSub = $mathStrand?->subStrands()->where('name', 'Whole numbers')->first();
        $sciStrand = Strand::where('subject_id', $subjectModels['INT-SCI']->id)->where('name', 'Scientific Investigation')->first();

        $students = $class->students()->where('status', 'active')->orderBy('id')->get();

        // ---- A week of one-tap attendance (idempotent via service) ----
        $days = ['2026-01-12', '2026-01-13', '2026-01-14', '2026-01-15', '2026-01-16'];
        foreach ($days as $di => $date) {
            $records = $students->values()->map(function ($s, $i) use ($di) {
                $status = 'present';
                if ($di === 1 && $i === 2) {
                    $status = 'late';
                }
                if ($di === 2 && $i === 4) {
                    $status = 'absent';
                }
                if ($di === 3 && $i === 5) {
                    $status = 'sick';
                }

                return ['student_id' => $s->id, 'status' => $status];
            })->all();

            $attendance->save([
                'school_id' => $school->id,
                'class_id' => $class->id,
                'term_id' => $term?->id,
                'academic_year_id' => $term?->academic_year_id,
                'date' => $date,
                'session_type' => 'full',
                'teacher_id' => $brian->id,
                'records' => $records,
            ]);
        }

        // ---- Assessments with CBC levels ----
        $this->seedAssessment($school->id, $class->id, $subjectModels['MATH']->id, $brian->id, $term?->id,
            'Numbers · Whole numbers & factors', 'formative', '2026-01-23', $mathStrand?->id, $mathSub?->id, $students, 62, 96, $cbc);

        $this->seedAssessment($school->id, $class->id, $subjectModels['INT-SCI']->id, $brian->id, $term?->id,
            'Scientific Investigation · Laboratory safety', 'formative', '2026-01-27', $sciStrand?->id, null, $students, 55, 92, $cbc);

        // ---- Homework ----
        Homework::updateOrCreate(
            ['school_id' => $school->id, 'class_id' => $class->id, 'title' => 'Fractions worksheet 3'],
            ['subject_id' => $subjectModels['MATH']->id, 'teacher_id' => $brian->id,
             'instructions' => 'Complete questions 1–20 in the exercise book. Show all working.',
             'assigned_date' => '2026-01-26', 'due_date' => '2026-01-30']
        );
        Homework::updateOrCreate(
            ['school_id' => $school->id, 'class_id' => $class->id, 'title' => 'Safety poster'],
            ['subject_id' => $subjectModels['INT-SCI']->id, 'teacher_id' => $brian->id,
             'instructions' => 'Design an A4 poster on laboratory safety rules.',
             'assigned_date' => '2026-01-27', 'due_date' => '2026-02-03']
        );

        // ---- Weekly timetable (Grade 7A) ----
        if (! \App\Models\TimetableEntry::where('class_id', $class->id)->exists()) {
            $week = [
                1 => [['08:00', '08:40', 'MATH'], ['08:40', '09:20', 'ENG'], ['09:40', '10:20', 'INT-SCI'], ['10:20', '11:00', 'SOC'], ['11:40', '12:20', 'CA']],
                2 => [['08:00', '08:40', 'ENG'], ['08:40', '09:20', 'MATH'], ['09:40', '10:20', 'KISW'], ['10:20', '11:00', 'PRE-TECH'], ['11:40', '12:20', 'CRE']],
                3 => [['08:00', '08:40', 'MATH'], ['08:40', '09:20', 'INT-SCI'], ['09:40', '10:20', 'ENG'], ['10:20', '11:00', 'CA'], ['11:40', '12:20', 'SOC']],
                4 => [['08:00', '08:40', 'KISW'], ['08:40', '09:20', 'MATH'], ['09:40', '10:20', 'PRE-TECH'], ['10:20', '11:00', 'INT-SCI'], ['11:40', '12:20', 'CRE']],
                5 => [['08:00', '08:40', 'ENG'], ['08:40', '09:20', 'SOC'], ['09:40', '10:20', 'MATH'], ['10:20', '11:00', 'CA'], ['11:40', '12:20', 'CA']],
            ];
            foreach ($week as $day => $slots) {
                foreach ($slots as [$start, $end, $code]) {
                    \App\Models\TimetableEntry::create([
                        'school_id' => $school->id,
                        'class_id' => $class->id,
                        'subject_id' => $subjectModels[$code]->id ?? null,
                        'teacher_id' => $brian->id,
                        'day_of_week' => $day,
                        'start_time' => $start,
                        'end_time' => $end,
                        'room' => 'Room 7A',
                        'type' => 'lesson',
                    ]);
                }
            }
        }

        // ---- Keep finance consistent for the topped-up learners ----
        try {
            $finance->generateInvoices([
                'school_id' => $school->id,
                'academic_year_id' => $term?->academic_year_id,
                'term_id' => $term?->id,
                'class_id' => $class->id,
                'due_date' => '2026-01-30',
            ]);
        } catch (\Throwable $e) {
            // Finance consistency is best-effort for the teacher demo.
        }

        // ---- Printable report cards ----
        if ($term) {
            $reports->generateForClass($class, $term, $term->academic_year_id, $brian->id);
        }
    }

    private function topUpRoster(int $schoolId, int $classId, int $target): void
    {
        $count = Student::where('current_class_id', $classId)->where('status', 'active')->count();
        $extra = max(0, $target - $count);
        $names = [
            ['Kevin', 'Mutiso'], ['Winnie', 'Auma'], ['Brian', 'Kiptoo'], ['Sharon', 'Nyambura'],
            ['Dennis', 'Ochieng'], ['Lilian', 'Chebet'], ['Victor', 'Mwenda'], ['Faith', 'Wanjiru'],
        ];

        for ($i = 0; $i < $extra; $i++) {
            [$first, $last] = $names[$i % count($names)];
            Student::create([
                'school_id' => $schoolId,
                'admission_no' => Student::nextAdmissionNo($schoolId),
                'first_name' => $first,
                'last_name' => $last,
                'gender' => $i % 2 ? 'Female' : 'Male',
                'date_of_birth' => Carbon::create(2013, 1 + ($i % 12), 10 + ($i % 15))->toDateString(),
                'admission_date' => '2026-01-12',
                'current_class_id' => $classId,
                'status' => 'active',
                'nationality' => 'Kenyan',
            ]);
        }
    }

    private function seedMathStrands(int $schoolId, int $subjectId): void
    {
        $data = [
            ['Numbers', [['Whole numbers', 1], ['Factors & multiples', 2], ['Fractions', 3], ['Decimals & percentages', 4]]],
            ['Algebra', [['Algebraic expressions', 1], ['Linear equations', 2]]],
            ['Measurements', [['Length & area', 1], ['Capacity & mass', 2], ['Time', 3]]],
            ['Geometry', [['Angles', 1], ['Polygons', 2]]],
        ];
        $seq = 0;
        foreach ($data as [$name, $subs]) {
            $strand = Strand::firstOrCreate(
                ['school_id' => $schoolId, 'subject_id' => $subjectId, 'name' => $name],
                ['sequence' => $seq++]
            );
            foreach ($subs as [$subName, $s]) {
                SubStrand::firstOrCreate(
                    ['school_id' => $schoolId, 'strand_id' => $strand->id, 'name' => $subName],
                    ['sequence' => $s]
                );
            }
        }
    }

    private function seedScienceStrands(int $schoolId, int $subjectId): void
    {
        $data = [
            ['Scientific Investigation', [['Introduction to Integrated Science', 1], ['Laboratory safety', 2], ['Apparatus', 3]]],
            ['Matter', [['Mixtures', 1], ['States of matter', 2]]],
            ['Living Things & Environment', [['Classification', 1], ['The cell', 2]]],
        ];
        $seq = 0;
        foreach ($data as [$name, $subs]) {
            $strand = Strand::firstOrCreate(
                ['school_id' => $schoolId, 'subject_id' => $subjectId, 'name' => $name],
                ['sequence' => $seq++]
            );
            foreach ($subs as [$subName, $s]) {
                SubStrand::firstOrCreate(
                    ['school_id' => $schoolId, 'strand_id' => $strand->id, 'name' => $subName],
                    ['sequence' => $s]
                );
            }
        }
    }

    private function seedAssessment(
        int $schoolId, int $classId, int $subjectId, int $teacherId, ?int $termId,
        string $title, string $type, string $date, ?int $strandId, ?int $subStrandId,
        $students, float $min, float $max, CbcService $cbc
    ): void {
        if (Assessment::where('title', $title)->where('class_id', $classId)->exists()) {
            return;
        }

        $assessment = Assessment::create([
            'school_id' => $schoolId,
            'class_id' => $classId,
            'subject_id' => $subjectId,
            'teacher_id' => $teacherId,
            'term_id' => $termId,
            'strand_id' => $strandId,
            'sub_strand_id' => $subStrandId,
            'title' => $title,
            'type' => $type,
            'assessment_date' => $date,
            'max_score' => 100,
            'status' => 'published',
        ]);

        foreach ($students as $i => $student) {
            $score = round($min + fmod(($student->id * 13 + $i * 7), ($max - $min)), 1);
            AssessmentScore::create([
                'school_id' => $schoolId,
                'assessment_id' => $assessment->id,
                'student_id' => $student->id,
                'score' => $score,
                'level' => $cbc->levelFor($score, 100),
            ]);
        }
    }
}
