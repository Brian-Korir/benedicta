<x-layouts.portal role="bursar">
    @php
        $money = fn ($v) => 'KSh ' . number_format((float) $v, 2);
        $payTone = ['cash' => 'info', 'mpesa' => 'success', 'bank' => 'purple', 'cheque' => 'warning'];
        $invTone = ['paid' => 'success', 'partial' => 'warning', 'issued' => 'info', 'overdue' => 'danger', 'void' => 'neutral', 'draft' => 'neutral'];
    @endphp

    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Finance · Term 1 2026</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Finance overview</h1>
            <p class="mt-1 text-sm text-muted">Fee structures, invoicing, receipts, bursaries and M-Pesa reconciliation.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-ui.button href="{{ route('finance.structures') }}" variant="outline" icon="academic-cap">Fee structures</x-ui.button>
            <x-ui.button href="{{ route('finance.invoices') }}" variant="outline" icon="document-text">Invoices</x-ui.button>
            <x-ui.button href="{{ route('finance.mpesa') }}" variant="primary" icon="mobile">M-Pesa</x-ui.button>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-ui.stat label="Outstanding" :value="$money($outstanding)" icon="alert" tone="danger" hint="all open invoices" :delay="0" />
        <x-ui.stat label="Collected" :value="$money($collected)" icon="banknotes" tone="success" hint="completed receipts" :delay="70" />
        <x-ui.stat label="Bursaries" :value="$money($bursaryTotal)" icon="sparkles" tone="purple" hint="awarded this year" :delay="140" />
        <x-ui.stat label="M-Pesa matched" :value="$money($mpesaMatched)" icon="mobile" tone="brand" :delta="$unmatched ? $unmatched.' unmatched' : 'all matched'" :delta-up="false" :delay="210" />
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <div class="space-y-4 xl:col-span-2">
            {{-- Recent payments --}}
            <x-ui.card :pad="false" class="rise" style="--d:120ms">
                <div class="flex items-center justify-between p-4 pb-2 sm:p-5 sm:pb-3">
                    <h2 class="text-[15px] font-black text-ink sm:text-lg">Recent receipts</h2>
                    <a href="{{ route('finance.invoices') }}" class="text-[12px] font-black text-brand-700 dark:text-brand-300">Invoices →</a>
                </div>
                <ul class="divide-y divide-line">
                    @forelse ($recentPayments as $p)
                        <li class="flex items-center gap-3 px-4 py-3 sm:px-5">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-brand-500/10 text-brand-700 dark:text-brand-300"><x-icon name="receipt" class="h-5 w-5" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $p->student?->full_name }}</p>
                                <p class="truncate text-[11px] font-semibold text-muted tnum">{{ $p->receipt_no }} · {{ $p->payment_date?->format('d M Y') }} · {{ $p->reference ?: $p->method }}</p>
                            </div>
                            <x-ui.badge :tone="$payTone[$p->method] ?? 'neutral'">{{ strtoupper($p->method) }}</x-ui.badge>
                            <p class="w-24 shrink-0 text-right text-[13.5px] font-black tnum text-ink">{{ $money($p->amount) }}</p>
                            <a href="{{ route('finance.receipt', $p) }}" class="grid h-9 w-9 shrink-0 place-items-center rounded-xl border border-line text-muted press hover:text-brand-700" aria-label="Receipt"><x-icon name="printer" class="h-4 w-4" /></a>
                        </li>
                    @empty
                        <li class="px-5 py-12"><x-ui.empty-state icon="receipt" title="No payments yet" message="Record a payment from an invoice, or post an M-Pesa transaction." /></li>
                    @endforelse
                </ul>
            </x-ui.card>

            {{-- Recent invoices --}}
            <x-ui.card :pad="false" class="rise" style="--d:180ms">
                <div class="flex items-center justify-between p-4 pb-2 sm:p-5 sm:pb-3">
                    <h2 class="text-[15px] font-black text-ink sm:text-lg">Recent invoices</h2>
                    <a href="{{ route('finance.invoices') }}" class="text-[12px] font-black text-brand-700 dark:text-brand-300">All invoices →</a>
                </div>
                <ul class="divide-y divide-line">
                    @forelse ($recentInvoices as $inv)
                        <li>
                            <a href="{{ route('finance.invoices.show', $inv) }}" class="flex items-center gap-3 px-4 py-3 transition hover:bg-surface2/50 sm:px-5">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $inv->student?->full_name }} <span class="font-bold text-faint">· {{ $inv->invoice_no }}</span></p>
                                    <p class="truncate text-[11px] font-semibold text-muted">Due {{ $inv->due_date?->format('d M Y') ?: '—' }}</p>
                                </div>
                                <x-ui.badge :tone="$invTone[$inv->status] ?? 'neutral'">{{ $inv->status }}</x-ui.badge>
                                <p class="w-24 shrink-0 text-right">
                                    <span class="block text-[13.5px] font-black tnum text-ink">{{ $money($inv->balance) }}</span>
                                    <span class="block text-[10px] font-bold text-faint">balance</span>
                                </p>
                            </a>
                        </li>
                    @empty
                        <li class="px-5 py-12"><x-ui.empty-state icon="document-text" title="No invoices yet" message="Create a fee structure, then bulk-generate term invoices." /></li>
                    @endforelse
                </ul>
            </x-ui.card>
        </div>

        <div class="space-y-4">
            {{-- Top balances --}}
            <x-ui.card class="rise" style="--d:140ms">
                <h2 class="mb-3 text-[15px] font-black text-ink">Highest balances</h2>
                <ul class="space-y-2.5">
                    @forelse ($topBalances as $row)
                        <li class="flex items-center gap-3">
                            <x-ui.avatar :name="$row->student?->full_name" size="sm" tone="danger" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13px] font-extrabold text-ink">{{ $row->student?->full_name }}</p>
                                <p class="truncate text-[11px] font-semibold text-faint">{{ $row->student?->currentClass?->name ?? '—' }}</p>
                            </div>
                            <p class="shrink-0 text-[13px] font-black tnum text-rose-600 dark:text-rose-400">{{ $money($row->balance_total) }}</p>
                        </li>
                    @empty
                        <li><p class="py-4 text-center text-[13px] font-bold text-muted">All balances cleared 🎉</p></li>
                    @endforelse
                </ul>
            </x-ui.card>

            {{-- Quick actions --}}
            <x-ui.card class="rise" style="--d:200ms">
                <h2 class="mb-3 text-[15px] font-black text-ink">Quick actions</h2>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('finance.invoices') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface2/50 p-3 text-center press hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                        <x-icon name="document-text" class="h-5 w-5 text-brand-700 dark:text-brand-300" /><span class="text-[10.5px] font-extrabold text-ink">Generate invoices</span>
                    </a>
                    <a href="{{ route('finance.bursaries') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface2/50 p-3 text-center press hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                        <x-icon name="sparkles" class="h-5 w-5 text-brand-700 dark:text-brand-300" /><span class="text-[10.5px] font-extrabold text-ink">Award bursary</span>
                    </a>
                    <a href="{{ route('finance.mpesa') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface2/50 p-3 text-center press hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                        <x-icon name="mobile" class="h-5 w-5 text-brand-700 dark:text-brand-300" /><span class="text-[10.5px] font-extrabold text-ink">M-Pesa</span>
                    </a>
                    <a href="{{ route('finance.audit') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface2/50 p-3 text-center press hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                        <x-icon name="shield-check" class="h-5 w-5 text-brand-700 dark:text-brand-300" /><span class="text-[10.5px] font-extrabold text-ink">Audit log</span>
                    </a>
                </div>
            </x-ui.card>

            {{-- Audit preview --}}
            <x-ui.card class="rise" style="--d:260ms">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-[15px] font-black text-ink">Recent audit</h2>
                    <a href="{{ route('finance.audit') }}" class="text-[12px] font-black text-brand-700 dark:text-brand-300">All →</a>
                </div>
                <ul class="space-y-2.5">
                    @foreach ($recentAudit as $log)
                        <li class="flex gap-2.5 text-[12px]">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                            <div class="min-w-0">
                                <p class="font-extrabold text-ink">{{ $log->action }}</p>
                                <p class="truncate font-semibold text-faint">{{ $log->actor_name }} · {{ $log->created_at?->diffForHumans() }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
