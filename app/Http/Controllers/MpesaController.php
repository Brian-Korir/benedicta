<?php

namespace App\Http\Controllers;

use App\Models\MpesaStkRequest;
use App\Models\MpesaTransaction;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MpesaController extends Controller
{
    public function index()
    {
        $transactions = MpesaTransaction::with(['payment', 'matchedInvoice'])
            ->latest('id')->paginate(15);

        $stkRequests = MpesaStkRequest::latest('id')->limit(8)->get();
        $unmatched = MpesaTransaction::where('status', 'unmatched')->count();
        $configured = app(MpesaService::class)->configured();
        $sandbox = app(MpesaService::class)->sandbox();

        return view('finance.mpesa', compact('transactions', 'stkRequests', 'unmatched', 'configured', 'sandbox'));
    }

    /**
     * Initiate a real STK Push (outbound to Daraja sandbox).
     */
    public function stkPush(Request $request, MpesaService $mpesa)
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'amount' => ['required', 'numeric', 'min:1'],
            'account_ref' => ['required', 'string', 'max:40'],
            'invoice_id' => ['nullable', 'integer'],
            'student_id' => ['nullable', 'integer'],
        ]);

        try {
            $stk = $mpesa->stkPush($data);
            if ($stk->status === 'failed') {
                return back()->with('error', 'STK request failed: ' . $stk->result_desc);
            }

            return back()->with('success', 'STK Push accepted by Daraja (CheckoutRequestID: ' . $stk->checkout_request_id . '). On a local URL the async callback cannot arrive — use “Simulate C2B callback” to post the result.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Local sandbox: build a realistic Paybill C2B confirmation and run the
     * exact same idempotent reconciliation pipeline as a real Daraja callback.
     */
    public function simulateC2b(Request $request, MpesaService $mpesa)
    {
        $data = $request->validate([
            'bill_ref' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:1'],
            'phone' => ['nullable', 'string', 'max:20'],
            'trans_id' => ['nullable', 'string', 'max:40'],
        ]);

        $payload = [
            'TransID' => $data['trans_id'] ?: ('SIM' . strtoupper(Str::random(10))),
            'TransTime' => now()->format('YmdHis'),
            'TransAmount' => $data['amount'],
            'BillRefNumber' => $data['bill_ref'],
            'MSISDN' => $mpesa->normalizePhone($data['phone'] ?? '0712345678'),
            'FirstName' => 'Sandbox',
            'MiddleName' => 'C2B',
            'LastName' => 'Payer',
            'OrgAccountBalance' => 0,
        ];

        $tx = $mpesa->handleC2B($payload);

        $message = "Simulated {$payload['TransID']} → status “{$tx->status}”.";
        if ($tx->payment_id) {
            $receipt = \App\Models\Payment::find($tx->payment_id)?->receipt_no;
            $message .= " Receipt {$receipt} created and invoice(s) updated.";
        }
        if ($tx->status === 'unmatched') {
            $message .= ' Bill reference did not match an invoice number or admission number.';
        }

        return back()->with($tx->status === 'unmatched' ? 'error' : 'success', $message);
    }

    public function reconcile(MpesaService $mpesa)
    {
        $result = $mpesa->reconcileUnmatched();

        return back()->with('success', "Reconciliation run: {$result['matched']} matched, {$result['unmatched']} still unmatched (of {$result['total']}).");
    }

    public function registerUrl(MpesaService $mpesa)
    {
        try {
            $response = $mpesa->registerC2B();

            return back()->with('success', 'C2B URL registration response: ' . json_encode($response));
        } catch (\Throwable $e) {
            return back()->with('error', 'C2B registration failed: ' . $e->getMessage());
        }
    }

    /* ---------------- Daraja async callbacks (CSRF-exempt) ---------------- */

    public function validation(Request $request)
    {
        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    public function confirmation(Request $request, MpesaService $mpesa)
    {
        try {
            $mpesa->handleC2B($request->all());
        } catch (\Throwable $e) {
            Log::error('M-Pesa C2B confirmation error: ' . $e->getMessage(), ['payload' => $request->all()]);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    public function stkCallback(Request $request, MpesaService $mpesa)
    {
        try {
            $mpesa->handleStkCallback($request->all());
        } catch (\Throwable $e) {
            Log::error('M-Pesa STK callback error: ' . $e->getMessage(), ['payload' => $request->all()]);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}
