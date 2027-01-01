<?php

namespace App\Http\Controllers;

use App\Models\Bursary;
use App\Models\Student;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class BursaryController extends Controller
{
    public function index()
    {
        $bursaries = Bursary::with('student')->latest('id')->paginate(15);
        $students = Student::orderBy('last_name')->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'admission_no']);

        return view('finance.bursaries', compact('bursaries', 'students'));
    }

    public function store(Request $request, FinanceService $finance)
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'provider' => ['required', 'string', 'max:120'],
            'reference_no' => ['nullable', 'string', 'max:80'],
            'amount' => ['required', 'numeric', 'min:1'],
            'awarded_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $bursary = Bursary::create($data + ['status' => 'awarded']);

        // Auto-apply across the learner's open invoices (FIFO) and write credit notes.
        $credits = $finance->applyBursary($bursary);

        return redirect()->route('finance.bursaries')
            ->with('success', "Bursary KSh " . number_format((float) $bursary->amount, 2) . " awarded and applied to " . count($credits) . " invoice(s).");
    }
}
