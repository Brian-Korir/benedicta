<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\GradeLevel;
use App\Models\Invoice;
use App\Models\SchoolClass;
use App\Models\Term;
use App\Services\FinanceService;
use App\Support\SchoolContext;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::query()->with(['student', 'term']);

        if ($q = trim((string) $request->input('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('invoice_no', 'like', "%{$q}%")
                    ->orWhereHas('student', fn ($s) => $s->where('first_name', 'like', "%{$q}%")
                        ->orWhere('last_name', 'like', "%{$q}%")
                        ->orWhere('admission_no', 'like', "%{$q}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $invoices = $query->latest('id')->paginate(15)->withQueryString();

        $terms = Term::with('academicYear')->orderByDesc('id')->get();
        $years = AcademicYear::orderByDesc('id')->get();
        $grades = GradeLevel::orderBy('sequence')->get();
        $classes = SchoolClass::with('gradeLevel')->orderBy('name')->get();

        $totals = [
            'outstanding' => (float) Invoice::whereIn('status', ['issued', 'partial', 'overdue'])->sum('balance'),
            'invoiced' => (float) Invoice::sum('total'),
            'paid' => (float) Invoice::sum('amount_paid'),
        ];

        return view('finance.invoices.index', compact(
            'invoices', 'terms', 'years', 'grades', 'classes', 'totals', 'status'
        ));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load([
            'items', 'student.guardians', 'term',
            'payments.allocations', 'creditNotes',
        ]);

        return view('finance.invoices.show', compact('invoice'));
    }

    public function generate(Request $request, FinanceService $finance)
    {
        $data = $request->validate([
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'term_id' => ['nullable', 'integer', 'exists:terms,id'],
            'grade_level_id' => ['nullable', 'integer', 'exists:grade_levels,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'due_date' => ['nullable', 'date'],
        ]);

        $result = $finance->generateInvoices([
            'school_id' => app(SchoolContext::class)->id(),
            'academic_year_id' => $data['academic_year_id'],
            'term_id' => $data['term_id'] ?? null,
            'grade_level_id' => $data['grade_level_id'] ?? null,
            'class_id' => $data['class_id'] ?? null,
            'due_date' => $data['due_date'] ?? now()->addDays(14)->toDateString(),
        ]);

        return redirect()->route('finance.invoices')
            ->with('success', "Billing run: {$result['created']} invoice(s) created, {$result['skipped']} already billed, {$result['missing']} learner(s) had no matching fee structure.");
    }
}
