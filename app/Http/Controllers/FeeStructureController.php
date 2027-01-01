<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\FeeItem;
use App\Models\FeeStructure;
use App\Models\GradeLevel;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Services\FinanceService;
use App\Support\SchoolContext;
use Illuminate\Http\Request;

class FeeStructureController extends Controller
{
    public function index(Request $request)
    {
        $structures = FeeStructure::query()
            ->with(['items', 'gradeLevel', 'term', 'academicYear'])
            ->orderByDesc('academic_year_id')
            ->orderBy('grade_level_id')
            ->get();

        $grades = GradeLevel::orderBy('sequence')->get();
        $terms = Term::with('academicYear')->orderByDesc('id')->get();
        $years = AcademicYear::orderByDesc('id')->get();

        $editing = $request->integer('edit')
            ? FeeStructure::with('items')->find($request->integer('edit'))
            : null;

        return view('finance.structures', compact('structures', 'grades', 'terms', 'years', 'editing'));
    }

    public function store(Request $request, FinanceService $finance)
    {
        $data = $this->validateStructure($request);
        $schoolId = app(SchoolContext::class)->id();

        $structure = FeeStructure::create([
            'school_id' => $schoolId,
            'academic_year_id' => $data['academic_year_id'],
            'term_id' => $data['term_id'] ?? null,
            'grade_level_id' => $data['grade_level_id'] ?? null,
            'name' => $data['name'],
            'code' => $data['code'] ?? null,
            'currency' => 'KES',
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->syncItems($structure, $data['items'] ?? []);
        $finance->syncStructureTotal($structure);

        AuditLog::record('fee_structure.created', $structure, ['name' => $structure->name, 'total' => $structure->total_amount]);

        return redirect()->route('finance.structures')->with('success', "Fee structure “{$structure->name}” created.");
    }

    public function update(Request $request, FeeStructure $structure, FinanceService $finance)
    {
        $data = $this->validateStructure($request);

        $structure->update([
            'academic_year_id' => $data['academic_year_id'],
            'term_id' => $data['term_id'] ?? null,
            'grade_level_id' => $data['grade_level_id'] ?? null,
            'name' => $data['name'],
            'code' => $data['code'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $structure->items()->delete();
        $this->syncItems($structure, $data['items'] ?? []);
        $finance->syncStructureTotal($structure);

        AuditLog::record('fee_structure.updated', $structure, ['name' => $structure->name]);

        return redirect()->route('finance.structures')->with('success', 'Fee structure updated.');
    }

    public function destroy(FeeStructure $structure)
    {
        $name = $structure->name;
        $structure->items()->delete();
        $structure->delete();

        AuditLog::record('fee_structure.deleted', null, ['name' => $name]);

        return redirect()->route('finance.structures')->with('success', 'Fee structure deleted. Existing invoices keep their copied items.');
    }

    private function syncItems(FeeStructure $structure, array $items): void
    {
        $order = 0;
        foreach ($items as $item) {
            $name = trim((string) ($item['name'] ?? ''));
            $amount = (float) ($item['amount'] ?? 0);
            if ($name === '' || $amount <= 0) {
                continue;
            }

            FeeItem::create([
                'school_id' => $structure->school_id,
                'fee_structure_id' => $structure->id,
                'name' => $name,
                'code' => $item['code'] ?? null,
                'amount' => $amount,
                'frequency' => $item['frequency'] ?? 'per_term',
                'is_optional' => ! empty($item['is_optional']),
                'sort_order' => $order++,
            ]);
        }
    }

    private function validateStructure(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'code' => ['nullable', 'string', 'max:40'],
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'term_id' => ['nullable', 'integer', 'exists:terms,id'],
            'grade_level_id' => ['nullable', 'integer', 'exists:grade_levels,id'],
            'is_active' => ['nullable', 'boolean'],
            'items' => ['nullable', 'array'],
            'items.*.name' => ['nullable', 'string', 'max:120'],
            'items.*.amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.frequency' => ['nullable', 'string', 'max:16'],
        ]);
    }
}
