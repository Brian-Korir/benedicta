<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request, FinanceService $finance)
    {
        $data = $request->validate([
            'invoice_id' => ['nullable', 'integer', 'exists:invoices,id'],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['required', 'in:cash,mpesa,bank,cheque'],
            'payment_date' => ['nullable', 'date'],
            'reference' => ['nullable', 'string', 'max:80'],
            'cheque_no' => ['nullable', 'string', 'max:60'],
            'payer_name' => ['nullable', 'string', 'max:160'],
            'payer_phone' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payment = $finance->recordPayment($data);

        return redirect()->route('finance.receipt', $payment)
            ->with('success', "Receipt {$payment->receipt_no} recorded.");
    }

    public function receipt(Payment $payment)
    {
        $payment->load(['student', 'allocations.invoice', 'school']);

        return view('finance.receipt', compact('payment'));
    }
}
