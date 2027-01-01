<x-layouts.portal role="bursar">
    @php
        $money = fn ($v) => 'KSh ' . number_format((float) $v, 2);
        $txTone = ['matched' => 'success', 'unmatched' => 'danger', 'received' => 'info', 'duplicate' => 'neutral', 'ignored' => 'neutral'];
        $stkTone = ['success' => 'success', 'pending' => 'warning', 'failed' => 'danger', 'expired' => 'neutral'];
    @endphp

    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Finance · M-Pesa Daraja</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">M-Pesa reconciliation</h1>
            <p class="mt-1 text-sm text-muted">STK Push and Paybill C2B with automatic invoice allocation, duplicate protection and audit.</p>
        </div>
        <form method="POST" action="{{ route('finance.mpesa.reconcile') }}">
            @csrf
            <x-ui.button type="submit" variant="outline" icon="refresh">Reconcile unmatched ({{ $unmatched }})</x-ui.button>
        </form>
    </div>

    {{-- Environment banner --}}
    <x-ui.card class="rise mb-4 !p-4" style="--d:40ms">
        <div class="flex flex-wrap items-center gap-3">
            <span class="inline-flex items-center gap-2 rounded-full bg-amber-500/15 px-3 py-1.5 text-[11.5px] font-black uppercase tracking-wide text-amber-700 dark:text-amber-300">
                <span class="h-2 w-2 rounded-full bg-amber-500"></span> {{ $sandbox ? 'Sandbox' : 'Production' }}
            </span>
            <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-[11.5px] font-black uppercase tracking-wide {{ $configured ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-rose-500/15 text-rose-700 dark:text-rose-300' }}">
                {{ $configured ? 'Daraja credentials set' : 'No API key/secret — simulation only' }}
            </span>
            <p class="min-w-[240px] flex-1 text-[12px] font-semibold leading-5 text-muted">
                Real callbacks need a public HTTPS URL — set <code class="rounded bg-surface2 px-1">MPESA_CALLBACK_BASE</code> to an ngrok/cloudflared tunnel and register C2B URLs.
                Locally, use <strong>Simulate C2B</strong> to run the identical reconciliation pipeline.
            </p>
            <form method="POST" action="{{ route('finance.mpesa.register') }}">
                @csrf
                <x-ui.button type="submit" variant="ghost" size="sm" icon="link">Register C2B URLs</x-ui.button>
            </form>
        </div>
    </x-ui.card>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        {{-- STK Push --}}
        <x-ui.card class="rise" style="--d:80ms">
            <h2 class="mb-1 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="mobile" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> STK Push</h2>
            <p class="mb-4 text-[12px] font-semibold text-muted">Sends a Daraja prompt to the payer’s phone. Result arrives via the STK callback (or simulate below).</p>
            <form method="POST" action="{{ route('finance.mpesa.stk') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="field-label" for="stk_phone">Phone *</label>
                    <input id="stk_phone" name="phone" required class="field tnum" placeholder="0712 345 678">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="field-label" for="stk_amount">Amount *</label>
                        <input id="stk_amount" name="amount" type="number" min="1" step="0.01" required class="field tnum" placeholder="100">
                    </div>
                    <div>
                        <label class="field-label" for="stk_ref">Account ref *</label>
                        <input id="stk_ref" name="account_ref" required class="field tnum" placeholder="INV/2026/00001 or ADM no.">
                    </div>
                </div>
                <x-ui.button type="submit" variant="primary" block icon="mobile">Send STK prompt</x-ui.button>
            </form>
        </x-ui.card>

        {{-- Simulate C2B --}}
        <x-ui.card class="rise lg:col-span-2" style="--d:140ms">
            <h2 class="mb-1 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="refresh" class="h-5 w-5 text-emerald-500" /> Simulate Paybill C2B confirmation</h2>
            <p class="mb-4 text-[12px] font-semibold text-muted">Posts a realistic <code class="rounded bg-surface2 px-1">TransID / BillRefNumber / Amount</code> through the same idempotent handler as Safaricom. Use an invoice number or admission number as the bill reference. Repeating the same TransID is blocked as a duplicate.</p>
            <form method="POST" action="{{ route('finance.mpesa.simulate') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @csrf
                <div class="sm:col-span-2 lg:col-span-2">
                    <label class="field-label" for="sim_ref">Bill reference *</label>
                    <input id="sim_ref" name="bill_ref" required class="field tnum" placeholder="e.g. INV/2026/00001 or BEN/2026/0003">
                </div>
                <div>
                    <label class="field-label" for="sim_amount">Amount *</label>
                    <input id="sim_amount" name="amount" type="number" min="1" step="0.01" required class="field tnum" placeholder="5000">
                </div>
                <div>
                    <label class="field-label" for="sim_phone">Phone</label>
                    <input id="sim_phone" name="phone" class="field tnum" placeholder="0712345678">
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="field-label" for="sim_trans">Trans ID (leave blank for unique; reuse to test duplicate)</label>
                    <input id="sim_trans" name="trans_id" class="field tnum" placeholder="SIMXXXXXXXXXX">
                </div>
                <div class="flex items-end">
                    <x-ui.button type="submit" variant="success" block icon="check">Post confirmation</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>

    {{-- Transactions ledger --}}
    <x-ui.card :pad="false" class="rise mt-4 overflow-hidden" style="--d:200ms">
        <div class="flex items-center justify-between p-4 pb-3 sm:p-5 sm:pb-3">
            <h2 class="text-[15px] font-black text-ink">M-Pesa transactions</h2>
            <span class="text-[11.5px] font-bold text-faint">{{ $transactions->total() }} records</span>
        </div>
        <div class="thin-scroll overflow-x-auto">
            <table class="w-full min-w-[860px] text-left text-[12.5px]">
                <thead>
                    <tr class="border-y border-line text-[10.5px] font-black uppercase tracking-wider text-faint">
                        <th class="px-5 py-3">Trans ID / time</th>
                        <th class="px-3 py-3">Payer</th>
                        <th class="px-3 py-3">Bill ref</th>
                        <th class="px-3 py-3 text-right">Amount</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-5 py-3">Receipt</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($transactions as $tx)
                        <tr class="transition hover:bg-surface2/40">
                            <td class="px-5 py-3">
                                <p class="font-black tnum text-ink">{{ $tx->trans_id }}</p>
                                <p class="text-[11px] font-semibold text-faint tnum">{{ $tx->trans_time?->format('d M Y H:i') }}</p>
                            </td>
                            <td class="px-3 py-3">
                                <p class="font-bold text-ink">{{ $tx->payer_name }}</p>
                                <p class="text-[11px] font-semibold text-faint tnum">{{ $tx->msisdn }}</p>
                            </td>
                            <td class="px-3 py-3 font-bold tnum text-muted">{{ $tx->bill_ref ?: '—' }}</td>
                            <td class="px-3 py-3 text-right font-black tnum text-ink">{{ number_format((float) $tx->amount, 2) }}</td>
                            <td class="px-3 py-3"><x-ui.badge :tone="$txTone[$tx->status] ?? 'neutral'">{{ $tx->status }}</x-ui.badge></td>
                            <td class="px-5 py-3">
                                @if ($tx->payment_id)
                                    <a href="{{ route('finance.receipt', $tx->payment_id) }}" target="_blank" class="inline-flex items-center gap-1 font-black text-brand-700 hover:underline dark:text-brand-300">
                                        <x-icon name="receipt" class="h-4 w-4" /> {{ $tx->payment?->receipt_no ?? 'View' }}
                                    </a>
                                @else
                                    <span class="text-[11px] font-bold text-faint">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-14 text-center text-sm font-bold text-muted">No M-Pesa transactions yet. Simulate a C2B confirmation above.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line px-5 py-3">{{ $transactions->links() }}</div>
    </x-ui.card>

    {{-- STK requests --}}
    @if ($stkRequests->count())
        <x-ui.card class="rise mt-4" style="--d:240ms">
            <h2 class="mb-3 text-[15px] font-black text-ink">Recent STK requests</h2>
            <div class="space-y-2">
                @foreach ($stkRequests as $stk)
                    <div class="flex flex-wrap items-center gap-3 rounded-2xl border border-line p-3 text-[12.5px]">
                        <x-ui.badge :tone="$stkTone[$stk->status] ?? 'neutral'">{{ $stk->status }}</x-ui.badge>
                        <span class="font-black tnum text-ink">{{ $stk->phone }} · {{ $money($stk->amount) }}</span>
                        <span class="font-semibold text-muted">{{ $stk->account_ref }}</span>
                        <span class="ml-auto truncate font-bold text-faint tnum">{{ $stk->checkout_request_id ?? $stk->result_desc }}</span>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    @endif
</x-layouts.portal>
