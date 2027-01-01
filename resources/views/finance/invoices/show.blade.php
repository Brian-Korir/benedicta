<x-layouts.portal role="bursar">
    @php
        $money = fn ($v) => 'KSh ' . number_format((float) $v, 2);
        $tone = ['paid' => 'success', 'partial' => 'warning', 'issued' => 'info', 'overdue' => 'danger', 'void' => 'neutral'];
        $balance = (float) $invoice->balance;
    @endphp

    <div class="rise mb-5">
        <a href="{{ route('finance.invoices') }}" class="mb-1 inline-flex items-center gap-1 text-[12px] font-extrabold text-brand-700 dark:text-brand-300">
            <x-icon name="chevron-right" class="h-3.5 w-3.5 rotate-180" /> Back to invoices
        </a>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-black tracking-tight sm:text-[28px]">{{ $invoice->invoice_no }}</h1>
                <p class="mt-0.5 text-sm font-semibold text-muted">{{ $invoice->student?->full_name }} · {{ $invoice->term?->name ?? 'Full year' }} · Issued {{ $invoice->issue_date?->format('d M Y') }}</p>
            </div>
            <x-ui.badge :tone="$tone[$invoice->status] ?? 'neutral'" class="!px-3 !py-1.5 !text-[12px]">{{ strtoupper($invoice->status) }}</x-ui.badge>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            {{-- Bill --}}
            <x-ui.card :pad="false" class="overflow-hidden">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line p-5">
                    <div>
                        <p class="text-[10.5px] font-black uppercase tracking-widest text-faint">Bill to</p>
                        <p class="mt-1 text-[15px] font-black text-ink">{{ $invoice->student?->full_name }}</p>
                        <p class="text-[12px] font-semibold text-muted tnum">{{ $invoice->student?->admission_no }} · {{ $invoice->student?->currentClass?->name ?? 'Unassigned' }}</p>
                        <p class="text-[12px] font-semibold text-muted">{{ $invoice->student?->guardians->first()?->phone ?? '' }}</p>
                    </div>
                    <div class="text-right text-[12px] font-semibold text-muted">
                        <p>Due date</p>
                        <p class="text-[14px] font-black text-ink">{{ $invoice->due_date?->format('d M Y') ?? '—' }}</p>
                    </div>
                </div>

                <div class="thin-scroll overflow-x-auto">
                    <table class="w-full min-w-[520px] text-left text-[13px]">
                        <thead>
                            <tr class="border-b border-line text-[10.5px] font-black uppercase tracking-wider text-faint">
                                <th class="px-5 py-3">Description</th>
                                <th class="px-3 py-3 text-center">Qty</th>
                                <th class="px-3 py-3 text-right">Unit</th>
                                <th class="px-5 py-3 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($invoice->items as $item)
                                <tr>
                                    <td class="px-5 py-3 font-bold text-ink">{{ $item->description }}</td>
                                    <td class="px-3 py-3 text-center tnum text-muted">{{ rtrim(rtrim(number_format((float)$item->quantity,2), '0'), '.') }}</td>
                                    <td class="px-3 py-3 text-right tnum text-muted">{{ number_format((float)$item->unit_amount, 2) }}</td>
                                    <td class="px-5 py-3 text-right font-black tnum text-ink">{{ number_format((float)$item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="ml-auto w-full max-w-xs space-y-1.5 p-5 text-[13px]">
                    <div class="flex justify-between font-semibold text-muted"><span>Subtotal</span><span class="tnum">{{ number_format((float)$invoice->subtotal, 2) }}</span></div>
                    @if ((float)$invoice->discount_total > 0)
                        <div class="flex justify-between font-semibold text-muted"><span>Discount</span><span class="tnum">-{{ number_format((float)$invoice->discount_total, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between font-black text-ink"><span>Total</span><span class="tnum">{{ $money($invoice->total) }}</span></div>
                    <div class="flex justify-between font-bold text-emerald-600 dark:text-emerald-400"><span>Paid</span><span class="tnum">-{{ number_format((float)$invoice->amount_paid, 2) }}</span></div>
                    <div class="flex justify-between font-bold text-violet-600 dark:text-violet-400"><span>Bursary / credit</span><span class="tnum">-{{ number_format((float)$invoice->credit_amount, 2) }}</span></div>
                    <div class="flex justify-between border-t border-line pt-2 text-[15px] font-black">
                        <span>Balance</span>
                        <span class="tnum {{ $balance > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">{{ $money($balance) }}</span>
                    </div>
                </div>
            </x-ui.card>

            {{-- Payments --}}
            <x-ui.card>
                <h2 class="mb-3 text-[15px] font-black text-ink">Payments &amp; receipts</h2>
                <div class="space-y-2">
                    @forelse ($invoice->payments as $p)
                        <div class="flex items-center gap-3 rounded-2xl border border-line p-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400"><x-icon name="receipt" class="h-5 w-5" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $p->receipt_no }} · {{ strtoupper($p->method) }}</p>
                                <p class="truncate text-[11px] font-semibold text-faint tnum">{{ $p->payment_date?->format('d M Y') }} · {{ $p->reference ?: '—' }}</p>
                            </div>
                            <p class="shrink-0 text-[14px] font-black tnum text-emerald-600 dark:text-emerald-400">{{ $money($p->amount) }}</p>
                            <a href="{{ route('finance.receipt', $p) }}" target="_blank" class="grid h-9 w-9 shrink-0 place-items-center rounded-xl border border-line text-muted press hover:border-brand-400 hover:text-brand-700" aria-label="Print receipt"><x-icon name="printer" class="h-4 w-4" /></a>
                        </div>
                    @empty
                        <p class="py-4 text-center text-[13px] font-bold text-muted">No payments recorded against this invoice yet.</p>
                    @endforelse
                </div>

                @if ($invoice->creditNotes->count())
                    <h3 class="mb-2 mt-5 text-[13px] font-black uppercase tracking-wide text-faint">Bursaries / credits applied</h3>
                    <div class="space-y-1.5">
                        @foreach ($invoice->creditNotes as $cn)
                            <div class="flex items-center justify-between rounded-xl bg-violet-500/10 px-3 py-2 text-[12.5px] font-bold">
                                <span class="text-violet-700 dark:text-violet-300">{{ $cn->credit_no }} · {{ ucfirst($cn->type) }} · {{ $cn->reason }}</span>
                                <span class="tnum text-violet-700 dark:text-violet-300">-{{ number_format((float)$cn->amount, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>
        </div>

        {{-- Record payment --}}
        <div class="space-y-4">
            <x-ui.card class="rise" style="--d:80ms">
                <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="banknotes" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> Record payment</h2>
                <form method="POST" action="{{ route('finance.payments.store') }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                    <input type="hidden" name="student_id" value="{{ $invoice->student_id }}">

                    <div>
                        <label class="field-label" for="amount">Amount (KES) *</label>
                        <input id="amount" name="amount" type="number" step="0.01" min="0.01" required value="{{ $balance > 0 ? $balance : '' }}" class="field tnum">
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="field-label" for="method">Method *</label>
                            <select id="method" name="method" class="field">
                                <option value="cash">Cash</option>
                                <option value="mpesa">M-Pesa</option>
                                <option value="bank">Bank</option>
                                <option value="cheque">Cheque</option>
                            </select>
                        </div>
                        <div>
                            <label class="field-label" for="payment_date">Date</label>
                            <input id="payment_date" name="payment_date" type="date" value="{{ now()->toDateString() }}" class="field">
                        </div>
                    </div>
                    <div>
                        <label class="field-label" for="reference">Reference / M-Pesa code / cheque no.</label>
                        <input id="reference" name="reference" class="field tnum" placeholder="e.g. QRT8X2K9L">
                    </div>
                    <div>
                        <label class="field-label" for="payer_phone">Payer phone</label>
                        <input id="payer_phone" name="payer_phone" class="field tnum" value="{{ $invoice->student?->guardians->first()?->phone }}">
                    </div>
                    <x-ui.button type="submit" variant="success" block size="lg" icon="check">Save &amp; open receipt</x-ui.button>
                </form>
            </x-ui.card>

            <x-ui.card class="rise" style="--d:140ms">
                <h2 class="mb-2 text-[15px] font-black text-ink">Bursary</h2>
                <p class="mb-3 text-[12.5px] font-semibold leading-5 text-muted">Award NG-CDF, sponsor or school bursary. It is distributed across the learner’s open invoices automatically.</p>
                <x-ui.button href="{{ route('finance.bursaries') }}?student={{ $invoice->student_id }}" variant="outline" block icon="sparkles">Award bursary</x-ui.button>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
