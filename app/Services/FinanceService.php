<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Bursary;
use App\Models\CreditNote;
use App\Models\FeeStructure;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class FinanceService
{
    /* ---------------- Numbering ---------------- */

    public function nextInvoiceNo(int $schoolId): string
    {
        return $this->sequence($schoolId, 'INV', Invoice::class, 'invoice_no');
    }

    public function nextReceiptNo(int $schoolId): string
    {
        return $this->sequence($schoolId, 'RCT', Payment::class, 'receipt_no');
    }

    public function nextCreditNo(int $schoolId): string
    {
        return $this->sequence($schoolId, 'CRN', CreditNote::class, 'credit_no');
    }

    private function sequence(int $schoolId, string $prefix, string $model, string $column): string
    {
        $year = now()->year;
        $like = "{$prefix}/{$year}/%";

        $last = $model::withoutGlobalScopes()
            ->where('school_id', $schoolId)
            ->where($column, 'like', $like)
            ->orderByDesc($column)
            ->value($column);

        $next = 1;
        if ($last && preg_match('/(\d+)\s*$/', $last, $m)) {
            $next = (int) $m[1] + 1;
        }

        return "{$prefix}/{$year}/" . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }

    /* ---------------- Fee structures ---------------- */

    public function syncStructureTotal(FeeStructure $structure): FeeStructure
    {
        $total = (float) $structure->items()->sum('amount');
        $structure->forceFill(['total_amount' => round($total, 2)])->save();

        return $structure;
    }

    /* ---------------- Bulk invoicing ---------------- */

    /**
     * Generate term invoices for active learners matching the filters.
     * Idempotent: a learner with an invoice for the same year/term is skipped.
     *
     * @param  array<string, mixed>  $opts
     * @return array{created:int, skipped:int, missing_structure:int, invoice_ids:array<int,int>}
     */
    public function generateInvoices(array $opts): array
    {
        $schoolId = (int) $opts['school_id'];
        $yearId = (int) ($opts['academic_year_id'] ?? 0);
        $termId = ! empty($opts['term_id']) ? (int) $opts['term_id'] : null;
        $gradeId = ! empty($opts['grade_level_id']) ? (int) $opts['grade_level_id'] : null;
        $classId = ! empty($opts['class_id']) ? (int) $opts['class_id'] : null;
        $dueDate = $opts['due_date'] ?? now()->addDays(14)->toDateString();
        $issueDate = $opts['issue_date'] ?? now()->toDateString();

        $students = Student::query()
            ->with('currentClass.gradeLevel')
            ->where('status', 'active')
            ->when($classId, fn ($q) => $q->where('current_class_id', $classId))
            ->when($gradeId && ! $classId, function ($q) use ($gradeId) {
                $q->whereHas('currentClass', fn ($c) => $c->where('grade_level_id', $gradeId));
            })
            ->orderBy('last_name')
            ->get();

        $created = $skipped = $missing = 0;
        $invoiceIds = [];

        DB::transaction(function () use (
            $students, $schoolId, $yearId, $termId, $dueDate, $issueDate,
            &$created, &$skipped, &$missing, &$invoiceIds
        ) {
            foreach ($students as $student) {
                $exists = Invoice::query()
                    ->where('student_id', $student->id)
                    ->when($yearId, fn ($q) => $q->where('academic_year_id', $yearId))
                    ->when($termId, fn ($q) => $q->where('term_id', $termId))
                    ->when(! $termId, fn ($q) => $q->whereNull('term_id'))
                    ->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                $gradeIdForStudent = $student->currentClass?->grade_level_id;

                $structure = FeeStructure::query()
                    ->with('items')
                    ->where('school_id', $schoolId)
                    ->where('is_active', true)
                    ->when($yearId, fn ($q) => $q->where('academic_year_id', $yearId))
                    ->when($termId, fn ($q) => $q->where('term_id', $termId))
                    ->where(function ($q) use ($gradeIdForStudent) {
                        $q->where('grade_level_id', $gradeIdForStudent)
                            ->orWhereNull('grade_level_id');
                    })
                    ->orderByRaw('grade_level_id IS NULL') // specific grade first
                    ->first();

                if (! $structure || $structure->items->isEmpty()) {
                    $missing++;
                    continue;
                }

                $invoice = Invoice::create([
                    'school_id' => $schoolId,
                    'invoice_no' => $this->nextInvoiceNo($schoolId),
                    'student_id' => $student->id,
                    'academic_year_id' => $yearId ?: $structure->academic_year_id,
                    'term_id' => $termId ?? $structure->term_id,
                    'class_id' => $student->current_class_id,
                    'issue_date' => $issueDate,
                    'due_date' => $dueDate,
                    'subtotal' => 0,
                    'discount_total' => 0,
                    'tax_total' => 0,
                    'total' => 0,
                    'amount_paid' => 0,
                    'credit_amount' => 0,
                    'balance' => 0,
                    'status' => 'issued',
                ]);

                $subtotal = 0;
                $order = 0;
                foreach ($structure->items as $item) {
                    $lineTotal = round((float) $item->amount, 2);
                    InvoiceItem::create([
                        'school_id' => $schoolId,
                        'invoice_id' => $invoice->id,
                        'fee_item_id' => $item->id,
                        'description' => $item->name,
                        'quantity' => 1,
                        'unit_amount' => $item->amount,
                        'discount_amount' => 0,
                        'tax_amount' => 0,
                        'line_total' => $lineTotal,
                        'sort_order' => $order++,
                    ]);
                    $subtotal += $lineTotal;
                }

                $invoice->forceFill([
                    'subtotal' => round($subtotal, 2),
                    'total' => round($subtotal, 2),
                    'balance' => round($subtotal, 2),
                ])->save();

                $invoiceIds[] = $invoice->id;
                $created++;
            }
        });

        AuditLog::record('invoice.bulk_generated', null, [
            'created' => $created, 'skipped' => $skipped, 'missing_structure' => $missing,
            'term_id' => $termId, 'grade_id' => $gradeId, 'class_id' => $classId,
        ]);

        return compact('created', 'skipped', 'missing') + ['invoice_ids' => $invoiceIds];
    }

    /* ---------------- Payments & allocation ---------------- */

    /**
     * Record a payment and allocate it. If an invoice is supplied the amount is
     * allocated there (capped at its balance); otherwise FIFO across open invoices.
     *
     * @param  array<string, mixed>  $data
     */
    public function recordPayment(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            $schoolId = (int) ($data['school_id'] ?? app(\App\Support\SchoolContext::class)->id());
            $amount = round((float) $data['amount'], 2);

            $payment = Payment::create([
                'school_id' => $schoolId,
                'receipt_no' => $data['receipt_no'] ?? $this->nextReceiptNo($schoolId),
                'invoice_id' => $data['invoice_id'] ?? null,
                'student_id' => $data['student_id'],
                'academic_year_id' => $data['academic_year_id'] ?? null,
                'term_id' => $data['term_id'] ?? null,
                'amount' => $amount,
                'payment_date' => $data['payment_date'] ?? now()->toDateString(),
                'method' => $data['method'] ?? 'cash',
                'reference' => $data['reference'] ?? null,
                'mpesa_transaction_id' => $data['mpesa_transaction_id'] ?? null,
                'cheque_no' => $data['cheque_no'] ?? null,
                'payer_name' => $data['payer_name'] ?? null,
                'payer_phone' => $data['payer_phone'] ?? null,
                'account_id' => $data['account_id'] ?? null,
                'status' => $data['status'] ?? 'completed',
                'notes' => $data['notes'] ?? null,
                'received_by' => $data['received_by'] ?? null,
            ]);

            $remaining = $amount;

            if (! empty($data['invoice_id'])) {
                $invoice = Invoice::query()->lockForUpdate()->find($data['invoice_id']);
                if ($invoice) {
                    $alloc = min($remaining, max(0, (float) $invoice->balance));
                    if ($alloc > 0) {
                        $this->allocate($payment, $invoice, $alloc, $schoolId);
                        $remaining -= $alloc;
                    }
                    $this->recomputeInvoice($invoice->fresh());
                }
            }

            // FIFO allocation for the rest (or when no invoice was given).
            if ($remaining > 0.004) {
                $invoices = Invoice::query()
                    ->where('student_id', $data['student_id'])
                    ->whereIn('status', ['issued', 'partial', 'overdue'])
                    ->where('balance', '>', 0)
                    ->orderBy('due_date')->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                foreach ($invoices as $invoice) {
                    if ($remaining <= 0.004) {
                        break;
                    }
                    $alloc = min($remaining, (float) $invoice->balance);
                    if ($alloc > 0) {
                        $this->allocate($payment, $invoice, $alloc, $schoolId);
                        $remaining -= $alloc;
                        $this->recomputeInvoice($invoice->fresh());
                    }
                }
            }

            AuditLog::record('payment.recorded', $payment, [
                'receipt' => $payment->receipt_no,
                'amount' => $amount,
                'method' => $payment->method,
                'reference' => $payment->reference,
                'student_id' => $payment->student_id,
            ]);

            // Send receipt alerts (SMS/email/in-app) only after the DB commit.
            DB::afterCommit(function () use ($payment) {
                try {
                    app(NotificationService::class)->notifyPayment($payment);
                } catch (\Throwable $e) {
                    report($e);
                }
            });

            return $payment->fresh(['allocations', 'student']);
        });
    }

    private function allocate(Payment $payment, Invoice $invoice, float $amount, int $schoolId): void
    {
        PaymentAllocation::create([
            'school_id' => $schoolId,
            'payment_id' => $payment->id,
            'invoice_id' => $invoice->id,
            'amount' => round($amount, 2),
        ]);
    }

    public function recomputeInvoice(Invoice $invoice): Invoice
    {
        $paid = (float) PaymentAllocation::query()
            ->where('payment_allocations.invoice_id', $invoice->id)
            ->join('payments', 'payments.id', '=', 'payment_allocations.payment_id')
            ->where('payments.status', 'completed')
            ->sum('payment_allocations.amount');

        $credit = (float) CreditNote::query()
            ->where('invoice_id', $invoice->id)
            ->where('status', 'applied')
            ->sum('amount');

        $total = (float) $invoice->total;
        $balance = round($total - $paid - $credit, 2);

        $status = 'issued';
        if ($balance <= 0.004) {
            $status = 'paid';
            $balance = 0;
        } elseif ($paid > 0 || $credit > 0) {
            $status = 'partial';
        }

        $invoice->forceFill([
            'amount_paid' => round($paid, 2),
            'credit_amount' => round($credit, 2),
            'balance' => max(0, $balance),
            'status' => $status,
        ])->save();

        return $invoice;
    }

    /* ---------------- Bursaries / credits ---------------- */

    /**
     * Apply a bursary to a specific invoice or FIFO across open invoices.
     *
     * @return array<int, CreditNote>
     */
    public function applyBursary(Bursary $bursary, ?int $invoiceId = null): array
    {
        return DB::transaction(function () use ($bursary, $invoiceId) {
            $schoolId = $bursary->school_id;
            $amount = (float) $bursary->amount;
            $notes = [];

            $targets = collect();
            if ($invoiceId) {
                $inv = Invoice::query()->where('student_id', $bursary->student_id)->find($invoiceId);
                if ($inv) {
                    $targets->push([$inv, min($amount, (float) $inv->balance)]);
                }
            } else {
                $open = Invoice::query()
                    ->where('student_id', $bursary->student_id)
                    ->whereIn('status', ['issued', 'partial', 'overdue'])
                    ->where('balance', '>', 0)
                    ->orderBy('due_date')->orderBy('id')
                    ->lockForUpdate()->get();

                $remaining = $amount;
                foreach ($open as $inv) {
                    if ($remaining <= 0.004) {
                        break;
                    }
                    $alloc = min($remaining, (float) $inv->balance);
                    if ($alloc > 0) {
                        $targets->push([$inv, $alloc]);
                        $remaining -= $alloc;
                    }
                }
            }

            foreach ($targets as [$invoice, $alloc]) {
                if ($alloc <= 0) {
                    continue;
                }
                $credit = CreditNote::create([
                    'school_id' => $schoolId,
                    'credit_no' => $this->nextCreditNo($schoolId),
                    'student_id' => $bursary->student_id,
                    'invoice_id' => $invoice->id,
                    'bursary_id' => $bursary->id,
                    'type' => 'bursary',
                    'amount' => round($alloc, 2),
                    'reason' => $bursary->provider . ($bursary->reference_no ? " · {$bursary->reference_no}" : ''),
                    'status' => 'applied',
                    'applied_at' => now(),
                ]);
                $this->recomputeInvoice($invoice->fresh());
                $notes[] = $credit;
            }

            $bursary->forceFill(['status' => 'applied', 'applied_at' => now()])->save();

            AuditLog::record('bursary.applied', $bursary, [
                'amount' => $amount,
                'provider' => $bursary->provider,
                'credits' => count($notes),
            ]);

            return $notes;
        });
    }

    public function studentBalance(int $studentId): float
    {
        return (float) Invoice::query()
            ->where('student_id', $studentId)
            ->whereIn('status', ['issued', 'partial', 'overdue'])
            ->sum('balance');
    }
}
