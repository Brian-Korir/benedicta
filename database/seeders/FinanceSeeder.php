<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\FeeStructure;
use App\Models\GradeLevel;
use App\Models\Term;
use App\Services\FinanceService;
use App\Support\SchoolContext;
use Illuminate\Database\Seeder;

class FinanceSeeder extends Seeder
{
    public function run(FinanceService $finance): void
    {
        $school = \App\Models\School::where('code', 'BEN')->first();
        if (! $school) {
            return;
        }
        app(SchoolContext::class)->setSchool($school);

        $year = AcademicYear::where('school_id', $school->id)->where('name', '2026')->first();
        if (! $year) {
            return;
        }

        // Terms
        $terms = [];
        foreach ([1 => 'Term 1', 2 => 'Term 2', 3 => 'Term 3'] as $seq => $name) {
            $terms[$seq] = Term::updateOrCreate(
                ['academic_year_id' => $year->id, 'sequence' => $seq],
                [
                    'school_id' => $school->id,
                    'name' => $name,
                    'start_date' => "2026-" . str_pad((string) (($seq - 1) * 4 + 1), 2, '0', STR_PAD_LEFT) . "-06",
                    'end_date' => "2026-" . str_pad((string) (($seq - 1) * 4 + 3), 2, '0', STR_PAD_LEFT) . "-28",
                    'is_current' => $seq === 1,
                ]
            );
        }

        $g7 = GradeLevel::where('code', 'G7')->first();
        $pp2 = GradeLevel::where('code', 'PP2')->first();

        $this->structure($school->id, $year->id, $terms[1]->id, null,
            'Default Term 1 Fees (All Grades)', 'ALL-T1', [
                ['Tuition', 12000], ['Activity fee', 1500], ['Meals', 4500], ['Maintenance', 1000],
            ]);

        if ($g7) {
            $this->structure($school->id, $year->id, $terms[1]->id, $g7->id,
                'Grade 7 · Term 1 Fees (JSS)', 'G7-T1', [
                    ['Tuition', 18500], ['Activity fee', 2000], ['Meals', 5500],
                    ['Practical / Lab', 2500], ['Maintenance', 1500],
                ]);
        }

        if ($pp2) {
            $this->structure($school->id, $year->id, $terms[1]->id, $pp2->id,
                'PP2 · Term 1 Fees', 'PP2-T1', [
                    ['Tuition', 8000], ['Activity & materials', 1500], ['Meals', 4000],
                ]);
        }

        // Bulk-generate Term 1 invoices for every active learner (idempotent).
        $result = $finance->generateInvoices([
            'school_id' => $school->id,
            'academic_year_id' => $year->id,
            'term_id' => $terms[1]->id,
            'due_date' => '2026-01-30',
        ]);

        $this->command?->info("Finance: structures ready; invoices created={$result['created']} skipped={$result['skipped']} missing={$result['missing']}");
    }

    private function structure(int $schoolId, int $yearId, int $termId, ?int $gradeId, string $name, string $code, array $items): void
    {
        $structure = FeeStructure::updateOrCreate(
            ['school_id' => $schoolId, 'academic_year_id' => $yearId, 'term_id' => $termId, 'grade_level_id' => $gradeId, 'name' => $name],
            ['code' => $code, 'currency' => 'KES', 'is_active' => true]
        );

        // Rebuild items idempotently.
        $structure->items()->delete();
        $order = 0;
        $total = 0;
        foreach ($items as [$itemName, $amount]) {
            $structure->items()->create([
                'school_id' => $schoolId,
                'name' => $itemName,
                'amount' => $amount,
                'frequency' => 'per_term',
                'sort_order' => $order++,
            ]);
            $total += $amount;
        }
        $structure->forceFill(['total_amount' => $total])->save();
    }
}
