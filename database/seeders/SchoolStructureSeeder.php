<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\GradeLevel;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Stream;
use App\Support\SchoolContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SchoolStructureSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::firstOrCreate(['code' => 'BEN'], [
            'uuid' => (string) Str::uuid(),
            'name' => 'Benedicta Academy',
            'motto' => 'Knowledge · Character · Service',
            'primary_color' => '#0f766e',
            'email' => 'info@benedicta.sc.ke',
            'phone' => '+254 712 000 000',
            'county' => 'Nakuru',
            'sub_county' => 'Nakuru East',
            'curriculum' => 'CBC',
            'school_type' => 'day',
            'gender_policy' => 'mixed',
            'principal_name' => 'Mrs. Wanjiku Kamau',
            'principal_phone' => '+254 722 000 000',
            'status' => 'active',
            'timezone' => 'Africa/Nairobi',
            'currency' => 'KES',
        ]);

        app(SchoolContext::class)->setSchool($school);

        $grades = [
            ['PP1', 'PP1', 'pre_primary', 1, 4, 5],
            ['PP2', 'PP2', 'pre_primary', 2, 5, 6],
            ['G1', 'Grade 1', 'lower_primary', 3, 6, 7],
            ['G2', 'Grade 2', 'lower_primary', 4, 7, 8],
            ['G3', 'Grade 3', 'lower_primary', 5, 8, 9],
            ['G4', 'Grade 4', 'upper_primary', 6, 9, 10],
            ['G5', 'Grade 5', 'upper_primary', 7, 10, 11],
            ['G6', 'Grade 6', 'upper_primary', 8, 11, 12],
            ['G7', 'Grade 7', 'junior_secondary', 9, 12, 13],
            ['G8', 'Grade 8', 'junior_secondary', 10, 13, 14],
            ['G9', 'Grade 9', 'junior_secondary', 11, 14, 15],
            ['G10', 'Grade 10', 'senior_secondary', 12, 15, 16],
            ['G11', 'Grade 11', 'senior_secondary', 13, 16, 17],
            ['G12', 'Grade 12', 'senior_secondary', 14, 17, 18],
        ];

        foreach ($grades as [$code, $name, $stage, $seq, $min, $max]) {
            GradeLevel::updateOrCreate(['code' => $code], [
                'name' => $name, 'stage' => $stage, 'sequence' => $seq,
                'min_age' => $min, 'max_age' => $max, 'curriculum' => 'CBC', 'is_active' => true,
            ]);
        }

        $year = AcademicYear::updateOrCreate(
            ['school_id' => $school->id, 'name' => '2026'],
            ['start_date' => '2026-01-05', 'end_date' => '2026-11-27', 'is_current' => true, 'status' => 'active']
        );
        AcademicYear::where('school_id', $school->id)->where('id', '!=', $year->id)->update(['is_current' => false]);

        $streams = [];
        foreach (['A', 'B', 'C'] as $i => $code) {
            $streams[$code] = Stream::updateOrCreate(
                ['school_id' => $school->id, 'name' => $code],
                ['code' => $code, 'sort_order' => $i]
            );
        }

        foreach (GradeLevel::orderBy('sequence')->get() as $grade) {
            $className = $grade->name . (str_starts_with($grade->code, 'PP') ? ' A' : 'A');
            $this->makeClass($school->id, $year->id, $grade->id, $streams['A']->id, $className, $grade->sequence);
        }

        $g7 = GradeLevel::where('code', 'G7')->first();
        $this->makeClass($school->id, $year->id, $g7->id, $streams['B']->id, 'Grade 7B', 9);

        SchoolClass::where('name', 'Grade 7A')->update(['class_teacher_name' => 'Mr. Brian Kiprop', 'room' => 'Block B-7', 'capacity' => 45]);
        SchoolClass::where('name', 'Grade 7B')->update(['class_teacher_name' => 'Ms. Achieng Odhiambo', 'room' => 'Block B-8', 'capacity' => 45]);
        SchoolClass::where('name', 'PP2 A')->update(['class_teacher_name' => 'Mrs. Mercy Wanjiru', 'room' => 'PP Block', 'capacity' => 30]);
    }

    private function makeClass(int $schoolId, int $yearId, int $gradeId, int $streamId, string $name, int $sort): void
    {
        SchoolClass::updateOrCreate(
            ['school_id' => $schoolId, 'academic_year_id' => $yearId, 'name' => $name],
            ['grade_level_id' => $gradeId, 'stream_id' => $streamId, 'status' => 'active', 'capacity' => 40, 'sort_order' => $sort]
        );
    }
}
