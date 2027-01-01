<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Invoice;
use App\Models\MpesaStkRequest;
use App\Models\MpesaTransaction;
use App\Models\Student;
use App\Support\SchoolContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class MpesaService
{
    public function __construct(public FinanceService $finance)
    {
    }

    public function sandbox(): bool
    {
        return config('mpesa.env', 'sandbox') !== 'production';
    }

    public function baseUrl(): string
    {
        return $this->sandbox()
            ? 'https://sandbox.safaricom.co.ke'
            : 'https://api.safaricom.co.ke';
    }

    public function configured(): bool
    {
        return filled(config('mpesa.consumer_key')) && filled(config('mpesa.consumer_secret'));
    }

    public function token(): string
    {
        return Cache::remember('mpesa_token_' . config('mpesa.env'), now()->addMinutes(50), function () {
            if (! $this->configured()) {
                throw new \RuntimeException('Daraja credentials missing. Set MPESA_CONSUMER_KEY and MPESA_CONSUMER_SECRET in .env (sandbox).');
            }

            $res = Http::withBasicAuth(config('mpesa.consumer_key'), config('mpesa.consumer_secret'))
                ->timeout(20)
                ->get($this->baseUrl() . '/oauth/v1/generate?grant_type=client_credentials');

            if (! $res->successful()) {
                throw new \RuntimeException('Daraja auth failed: ' . $res->body());
            }

            return (string) $res->json('access_token');
        });
    }

    private function timestamp(): string
    {
        return now()->format('YmdHis');
    }

    private function password(string $timestamp): string
    {
        return base64_encode(config('mpesa.shortcode') . config('mpesa.passkey') . $timestamp);
    }

    public function normalizePhone(?string $phone): ?string
    {
        $p = preg_replace('/\D/', '', (string) $phone);
        if (! $p) {
            return null;
        }
        if (str_starts_with($p, '0')) {
            $p = '254' . substr($p, 1);
        } elseif (str_starts_with($p, '7') || str_starts_with($p, '1')) {
            $p = '254' . $p;
        }

        return $p;
    }

    /**
     * Initiate an STK Push and persist the request (pending until callback/simulation).
     *
     * @param  array<string, mixed>  $data
     */
    public function stkPush(array $data): MpesaStkRequest
    {
        $schoolId = (int) ($data['school_id'] ?? app(SchoolContext::class)->id());
        $phone = $this->normalizePhone($data['phone'] ?? '');
        $amount = (int) round((float) ($data['amount'] ?? 0));
        $accountRef = $data['account_ref'] ?? 'FEES';
        $timestamp = $this->timestamp();
        $callback = rtrim((string) (config('mpesa.callback_base') ?: config('app.url')), '/') . '/mpesa/stk/callback';

        $stk = MpesaStkRequest::create([
            'school_id' => $schoolId,
            'phone' => $phone,
            'amount' => $amount,
            'account_ref' => $accountRef,
            'student_id' => $data['student_id'] ?? null,
            'invoice_id' => $data['invoice_id'] ?? null,
            'status' => 'pending',
        ]);

        try {
            $response = Http::withToken($this->token())->timeout(30)
                ->post($this->baseUrl() . '/mpesa/stkpush/v1/processrequest', [
                    'BusinessShortCode' => config('mpesa.shortcode'),
                    'Password' => $this->password($timestamp),
                    'Timestamp' => $timestamp,
                    'TransactionType' => 'CustomerPayBillOnline',
                    'Amount' => $amount,
                    'PartyA' => $phone,
                    'PartyB' => config('mpesa.shortcode'),
                    'PhoneNumber' => $phone,
                    'CallBackURL' => $callback,
                    'AccountReference' => $accountRef,
                    'TransactionDesc' => 'School fees',
                ]);

            $json = $response->json() ?? [];

            if ($response->successful() && (string) ($json['ResponseCode'] ?? '') === '0') {
                $stk->update([
                    'merchant_request_id' => $json['MerchantRequestID'] ?? null,
                    'checkout_request_id' => $json['CheckoutRequestID'] ?? null,
                    'raw' => $json,
                ]);
                AuditLog::record('mpesa.stk_push', $stk, ['phone' => $phone, 'amount' => $amount, 'ref' => $accountRef]);
            } else {
                $stk->update([
                    'status' => 'failed',
                    'result_code' => (string) ($json['ResponseCode'] ?? $response->status()),
                    'result_desc' => $json['errorMessage'] ?? $json['ResponseDescription'] ?? $response->body(),
                    'raw' => $json,
                ]);
                AuditLog::record('mpesa.stk_push_failed', $stk, ['error' => $stk->result_desc]);
            }
        } catch (\Throwable $e) {
            $stk->update(['status' => 'failed', 'result_desc' => $e->getMessage()]);
            AuditLog::record('mpesa.stk_push_error', $stk, ['error' => $e->getMessage()]);
        }

        return $stk->fresh();
    }

    /**
     * Register Paybill C2B validation/confirmation URLs with Daraja.
     *
     * @return array<string, mixed>
     */
    public function registerC2B(): array
    {
        $base = rtrim((string) (config('mpesa.callback_base') ?: config('app.url')), '/');

        $response = Http::withToken($this->token())->timeout(30)
            ->post($this->baseUrl() . '/mpesa/c2b/v2/registerurl', [
                'ShortCode' => config('mpesa.c2b_shortcode') ?: config('mpesa.shortcode'),
                'ResponseType' => 'Completed',
                'ConfirmationURL' => $base . '/mpesa/c2b/confirmation',
                'ValidationURL' => $base . '/mpesa/c2b/validation',
            ]);

        $json = $response->json() ?? [];
        AuditLog::record('mpesa.c2b_register', null, ['response' => $json]);

        return $json;
    }

    /**
     * Process a C2B confirmation (real Daraja payload or a local sandbox simulation).
     * Idempotent on TransID.
     *
     * @param  array<string, mixed>  $payload
     */
    public function handleC2B(array $payload, ?int $schoolId = null): MpesaTransaction
    {
        $schoolId = $schoolId ?? app(SchoolContext::class)->id();
        $transId = (string) ($payload['TransID'] ?? $payload['trans_id'] ?? '');
        $idempotencyKey = $transId ?: hash('sha256', json_encode($payload));

        if ($existing = MpesaTransaction::withoutGlobalScopes()->where('trans_id', $transId)->first()) {
            AuditLog::record('mpesa.duplicate_blocked', $existing, ['source' => 'c2b', 'trans_id' => $transId]);

            return $existing;
        }

        $tx = MpesaTransaction::create([
            'school_id' => $schoolId,
            'trans_id' => $transId,
            'idempotency_key' => $idempotencyKey,
            'trans_time' => $this->parseDarajaTime($payload['TransTime'] ?? null),
            'amount' => (float) ($payload['TransAmount'] ?? $payload['Amount'] ?? 0),
            'msisdn' => $payload['MSISDN'] ?? $payload['SenderPhone'] ?? null,
            'bill_ref' => $payload['BillRefNumber'] ?? $payload['BillRef'] ?? $payload['AccountReference'] ?? '',
            'first_name' => $payload['FirstName'] ?? null,
            'middle_name' => $payload['MiddleName'] ?? null,
            'last_name' => $payload['LastName'] ?? null,
            'org_balance' => isset($payload['OrgAccountBalance']) ? (float) $payload['OrgAccountBalance'] : null,
            'status' => MpesaTransaction::STATUS_RECEIVED,
            'raw' => $payload,
        ]);

        return $this->reconcileTransaction($tx);
    }

    /**
     * Process an STK Push async callback body.
     *
     * @param  array<string, mixed>  $body
     */
    public function handleStkCallback(array $body): ?MpesaStkRequest
    {
        $callback = $body['Body']['stkCallback'] ?? $body;
        $checkoutId = $callback['CheckoutRequestID'] ?? null;
        if (! $checkoutId) {
            return null;
        }

        $stk = MpesaStkRequest::withoutGlobalScopes()->where('checkout_request_id', $checkoutId)->first();
        if (! $stk) {
            AuditLog::record('mpesa.stk_callback_unknown', null, ['checkout' => $checkoutId]);

            return null;
        }

        if ($stk->payment_id) {
            AuditLog::record('mpesa.stk_duplicate_blocked', $stk, ['checkout' => $checkoutId]);

            return $stk;
        }

        $code = (string) ($callback['ResultCode'] ?? '');
        $desc = (string) ($callback['ResultDesc'] ?? '');

        if ($code !== '0') {
            $stk->update(['status' => 'failed', 'result_code' => $code, 'result_desc' => $desc, 'raw' => $body]);
            AuditLog::record('mpesa.stk_failed', $stk, ['code' => $code, 'desc' => $desc]);

            return $stk;
        }

        $meta = collect($callback['CallbackMetadata']['Item'] ?? [])
            ->mapWithKeys(fn ($item) => [$item['Name'] => $item['Value'] ?? null]);

        $receipt = $meta['MpesaReceiptNumber'] ?? null;
        $amount = (float) ($meta['Amount'] ?? $stk->amount);
        $phone = (string) ($meta['PhoneNumber'] ?? $stk->phone);

        if ($receipt && MpesaTransaction::withoutGlobalScopes()->where('trans_id', $receipt)->exists()) {
            $stk->update(['status' => 'success', 'mpesa_receipt' => $receipt, 'result_code' => '0', 'result_desc' => $desc, 'raw' => $body]);
            AuditLog::record('mpesa.stk_duplicate_receipt', $stk, ['receipt' => $receipt]);

            return $stk;
        }

        $tx = MpesaTransaction::create([
            'school_id' => $stk->school_id,
            'trans_id' => $receipt ?: ('STK-' . $checkoutId),
            'idempotency_key' => 'stk-' . $checkoutId,
            'trans_time' => $this->parseDarajaTime($meta['TransactionDate'] ?? null),
            'amount' => $amount,
            'msisdn' => $phone,
            'bill_ref' => $stk->account_ref,
            'status' => MpesaTransaction::STATUS_RECEIVED,
            'raw' => $body,
        ]);

        $tx = $this->reconcileTransaction($tx, $stk->invoice_id, $stk->student_id);

        $stk->update([
            'status' => 'success',
            'result_code' => '0',
            'result_desc' => $desc,
            'mpesa_receipt' => $receipt,
            'payment_id' => $tx->payment_id,
            'raw' => $body,
        ]);

        AuditLog::record('mpesa.stk_success', $stk, ['receipt' => $receipt, 'payment_id' => $tx->payment_id]);

        return $stk;
    }

    /**
     * Match a transaction to an invoice/admission and post a payment.
     * Safe to call repeatedly — exits once payment_id is set.
     */
    public function reconcileTransaction(MpesaTransaction $tx, ?int $forceInvoiceId = null, ?int $forceStudentId = null): MpesaTransaction
    {
        if ($tx->payment_id) {
            return $tx;
        }

        $billRef = trim((string) $tx->bill_ref);
        $invoice = $forceInvoiceId ? Invoice::query()->find($forceInvoiceId) : $this->findInvoiceByRef($billRef);

        $student = $invoice?->student
            ?? ($forceStudentId ? Student::query()->find($forceStudentId) : $this->findStudentByRef($billRef));

        if (! $student) {
            $tx->update(['status' => MpesaTransaction::STATUS_UNMATCHED]);
            AuditLog::record('mpesa.unmatched', $tx, ['bill_ref' => $billRef, 'amount' => (float) $tx->amount]);

            return $tx;
        }

        if (\App\Models\Payment::withoutGlobalScopes()->where('mpesa_transaction_id', $tx->id)->exists()) {
            $tx->update(['status' => MpesaTransaction::STATUS_MATCHED]);

            return $tx;
        }

        $payment = $this->finance->recordPayment([
            'school_id' => $tx->school_id,
            'student_id' => $student->id,
            'invoice_id' => $invoice?->id,
            'amount' => (float) $tx->amount,
            'method' => 'mpesa',
            'reference' => $tx->trans_id,
            'mpesa_transaction_id' => $tx->id,
            'payer_name' => $tx->payer_name,
            'payer_phone' => $tx->msisdn,
            'payment_date' => $tx->trans_time?->toDateString() ?? now()->toDateString(),
            'notes' => 'M-Pesa ' . ($invoice ? 'auto-allocated to ' . $invoice->invoice_no : 'FIFO allocation'),
        ]);

        $tx->update([
            'status' => MpesaTransaction::STATUS_MATCHED,
            'matched_invoice_id' => $invoice?->id,
            'payment_id' => $payment->id,
            'invoice_no' => $invoice?->invoice_no,
        ]);

        AuditLog::record('mpesa.reconciled', $tx, [
            'trans_id' => $tx->trans_id,
            'amount' => (float) $tx->amount,
            'student_id' => $student->id,
            'invoice' => $invoice?->invoice_no,
            'receipt' => $payment->receipt_no,
        ]);

        return $tx->fresh();
    }

    /**
     * Retry reconciliation for all unmatched transactions.
     *
     * @return array{matched:int, unmatched:int, total:int}
     */
    public function reconcileUnmatched(): array
    {
        $items = MpesaTransaction::query()
            ->where('status', MpesaTransaction::STATUS_UNMATCHED)
            ->get();

        $matched = $still = 0;
        foreach ($items as $tx) {
            $this->reconcileTransaction($tx);
            $tx->refresh();
            $tx->status === MpesaTransaction::STATUS_MATCHED ? $matched++ : $still++;
        }

        AuditLog::record('mpesa.reconcile_run', null, ['matched' => $matched, 'unmatched' => $still]);

        return ['matched' => $matched, 'unmatched' => $still, 'total' => $items->count()];
    }

    private function findInvoiceByRef(string $ref): ?Invoice
    {
        if ($ref === '') {
            return null;
        }
        $normalized = strtoupper(str_replace(' ', '', $ref));

        return Invoice::query()
            ->whereRaw("UPPER(REPLACE(invoice_no, ' ', '')) = ?", [$normalized])
            ->orWhere('invoice_no', $ref)
            ->first();
    }

    private function findStudentByRef(string $ref): ?Student
    {
        if ($ref === '') {
            return null;
        }

        return Student::query()
            ->where('admission_no', $ref)
            ->orWhere('upi_no', $ref)
            ->first();
    }

    private function parseDarajaTime(mixed $value): Carbon
    {
        if (! $value) {
            return now();
        }
        if ($value instanceof \DateTimeInterface) {
            return Carbon::instance($value);
        }
        $string = (string) $value;
        if (preg_match('/^\d{14}$/', $string)) {
            return Carbon::createFromFormat('YmdHis', $string) ?: now();
        }

        try {
            return Carbon::parse($string);
        } catch (\Throwable) {
            return now();
        }
    }
}
