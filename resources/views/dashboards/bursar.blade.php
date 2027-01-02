<x-layouts.portal role="bursar">
    @php
        $money = fn ($v) => 'KSh ' . number_format((float) $v, 2);
        $payTone = ['cash' => 'info', 'mpesa' => 'success', 'bank' => 'purple', 'cheque' => 'warning'];
    @endphp

    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Finance · Overview</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[32px]">Finance dashboard</h1>
            <p class="mt-1 text-sm text-muted">Live fees, payments, bursaries and M-Pesa reconciliation.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-ui.button href="{{ route('notifications.index') }}" variant="outline" icon="bell">Alerts</x-ui.button>
            <x-ui.button href="{{ route('finance.mpesa') }}" variant="outline" icon="mobile">M-Pesa</x-ui.button>
            <x-ui.button href="{{ route('finance.invoices') }}" variant="primary" icon="document-text">Invoices</x-ui.button>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-ui.stat label="Collected" :value="$money($m['collected'])" icon="banknotes" tone="success" hint="completed receipts" :delay="0" />
        <x-ui.stat label="Outstanding" :value="$money($m['outstanding'])" icon="alert" tone="danger" hint="open invoices" :delay="70" />
        <x-ui.stat label="Bursaries" :value="$money($m['bursaryTotal'])" icon="sparkles" tone="purple" hint="awarded" :delay="140" />
        <x-ui.stat label="M-Pesa matched" :value="$money($m['mpesaMatched'])" icon="mobile" tone="brand" :delta="$m['unmatched'] ? $m['unmatched'].' unmatched' : 'all matched'" :delta-up="false" :delay="210" />
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <div class="space-y-4 xl:col-span-2">
            {{-- Weekly collections --}}
            <x-ui.card class="rise" style="--d:120ms">
                <x-ui.section-title title="Collections · last 7 days" subtitle="Daily receipts (KSh thousands)" />
                @if (collect($m['weekly'])->sum('value') > 0)
                    <x-ui.chart.bars :data="$m['weekly']" tone="success" height="h-44" />
                @else
                    <x-ui.empty-state icon="chart-bar" title="No collections this week" message="Record a payment or confirm an M-Pesa receipt to see the trend." />
                @endif
            </x-ui.card>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                {{-- Channels --}}
                <x-ui.card class="rise" style="--d:180ms">
                    <x-ui.section-title title="Payment channels" subtitle="Share by amount" />
                    @if (count($m['methods']))
                        <div class="flex items-center gap-4">
                            <x-ui.chart.donut :segments="$m['methods']" :size="132" :thickness="15" center-value="{{ count($m['methods']) }}" center-label="Channels" />
                            <ul class="min-w-0 flex-1 space-y-2">
                                @foreach ($m['methods'] as $method)
                                    <li class="flex items-center gap-2 text-[11.5px]">
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: {{ $method['color'] }}"></span>
                                        <span class="flex-1 truncate font-bold text-ink">{{ $method['label'] }}</span>
                                        <span class="shrink-0 font-black tnum text-muted">{{ number_format((float) $method['value'] / 1000, 1) }}k</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <x-ui.empty-state icon="banknotes" title="No payments yet" message="Recorded receipts will show channel mix." />
                    @endif
                </x-ui.card>

                {{-- Collection by grade --}}
                <x-ui.card class="rise" style="--d:240ms">
                    <x-ui.section-title title="Collection by grade" subtitle="% of invoiced fees collected" />
                    @if (count($m['gradeCollection']))
                        <div class="max-h-[260px] space-y-3 overflow-y-auto pr-1 thin-scroll">
                            @foreach ($m['gradeCollection'] as $g)
                                <div>
                                    <div class="mb-1 flex items-center justify-between text-[11.5px]">
                                        <span class="truncate font-extrabold text-ink">{{ $g['grade'] }}</span>
                                        <span class="font-black tnum text-muted">{{ $g['pct'] }}%</span>
                                    </div>
                                    <x-ui.progress :value="$g['pct']" :tone="$g['pct'] >= 80 ? 'success' : ($g['pct'] >= 50 ? 'warning' : 'danger')" size="sm" />
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-ui.empty-state icon="chart-bar" title="No invoices yet" message="Generate term invoices to track collection." />
                    @endif
                </x-ui.card>
            </div>

            {{-- Recent payments --}}
            <x-ui.card :pad="false" class="rise" style="--d:300ms">
                <div class="flex items-center justify-between p-4 pb-2 sm:p-5 sm:pb-3">
                    <h3 class="text-[15px] font-black text-ink sm:text-lg">Recent receipts</h3>
                    <x-ui.button href="{{ route('finance.invoices') }}" variant="ghost" size="sm" icon-right="arrow-right">Invoices</x-ui.button>
                </div>
                @if ($m['recentPayments']->count())
                    <ul class="divide-y divide-line">
                        @foreach ($m['recentPayments'] as $p)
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
                        @endforeach
                    </ul>
                @else
                    <div class="px-5 pb-5"><x-ui.empty-state icon="receipt" title="No receipts yet" message="Record a payment from an invoice or confirm an M-Pesa C2B." /></div>
                @endif
            </x-ui.card>
        </div>

        <div class="space-y-4">
            {{-- M-Pesa --}}
            <x-ui.card class="rise overflow-hidden border-transparent bg-gradient-to-br from-brand-700 to-brand-900 text-white" style="--d:140ms">
                <div class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white/15"><x-icon name="mobile" class="h-6 w-6" /></span>
                    <div>
                        <p class="text-[15px] font-black leading-tight">M-Pesa Daraja</p>
                        <p class="text-[11px] font-semibold text-white/70">Sandbox · auto reconciliation</p>
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-2 text-center">
                    <div class="rounded-2xl bg-white/10 p-2.5"><p class="text-lg font-black tnum">{{ $m['mpesaCount'] }}</p><p class="text-[9.5px] font-black uppercase text-white/70">Transactions</p></div>
                    <div class="rounded-2xl bg-white/10 p-2.5"><p class="text-lg font-black tnum text-amber-300">{{ $m['unmatched'] }}</p><p class="text-[9.5px] font-black uppercase text-white/70">Unmatched</p></div>
                </div>
                <x-ui.button href="{{ route('finance.mpesa') }}" variant="white" block class="mt-3" icon="mobile">Open M-Pesa console</x-ui.button>
            </x-ui.card>

            {{-- Top arrears --}}
            <x-ui.card class="rise" style="--d:200ms">
                <x-ui.section-title title="Top arrears" subtitle="Highest open balances" />
                @if ($m['topArrears']->count())
                    <ul class="space-y-2.5">
                        @foreach ($m['topArrears'] as $a)
                            <li class="flex items-center gap-3 rounded-2xl border border-line p-2.5">
                                <x-ui.avatar :name="$a->student?->full_name" size="sm" tone="danger" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[13px] font-extrabold text-ink">{{ $a->student?->full_name }}</p>
                                    <p class="truncate text-[11px] font-semibold text-faint">{{ $a->student?->currentClass?->name ?? '—' }}</p>
                                </div>
                                <p class="shrink-0 text-[13px] font-black tnum text-rose-600 dark:text-rose-400">{{ $money($a->balance_total) }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-ui.empty-state icon="check-circle" title="No arrears" message="All invoices are settled." />
                @endif
            </x-ui.card>

            {{-- Bursaries --}}
            <x-ui.card class="rise" style="--d:260ms">
                <x-ui.section-title title="Recent bursaries" subtitle="Awards applied to fees" />
                @if ($m['recentBursaries']->count())
                    <ul class="space-y-2">
                        @foreach ($m['recentBursaries'] as $b)
                            <li class="flex items-center gap-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-violet-500/10 text-violet-600 dark:text-violet-400"><x-icon name="sparkles" class="h-[18px] w-[18px]" /></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[12.5px] font-extrabold text-ink">{{ $b->student?->full_name }} · {{ $b->provider }}</p>
                                    <p class="text-[10.5px] font-bold text-faint">{{ $b->awarded_date?->format('d M Y') }}</p>
                                </div>
                                <p class="shrink-0 text-[12.5px] font-black tnum text-violet-600 dark:text-violet-400">{{ $money($b->amount) }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-ui.empty-state icon="sparkles" title="No bursaries" message="Awards will appear here." />
                @endif
                <x-ui.button href="{{ route('finance.bursaries') }}" variant="ghost" block size="sm" class="mt-3">Manage bursaries</x-ui.button>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
