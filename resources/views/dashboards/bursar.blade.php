<x-layouts.portal role="bursar">
    @php
        $weekly = [
            ['label' => 'W1', 'value' => 2.8, 'display' => '2.8'], ['label' => 'W2', 'value' => 3.6, 'display' => '3.6'],
            ['label' => 'W3', 'value' => 4.1, 'display' => '4.1'], ['label' => 'W4', 'value' => 3.4, 'display' => '3.4'],
            ['label' => 'W5', 'value' => 4.8, 'display' => '4.8'], ['label' => 'W6', 'value' => 5.2, 'display' => '5.2'],
            ['label' => 'W7', 'value' => 4.6, 'display' => '4.6'], ['label' => 'W8', 'value' => 5.9, 'display' => '5.9'],
            ['label' => 'W9', 'value' => 6.4, 'display' => '6.4'], ['label' => 'W10', 'value' => 7.8, 'display' => '7.8', 'highlight' => true],
        ];
        $monthly = [
            ['label' => 'Nov', 'value' => 31, 'display' => '31M'], ['label' => 'Jan', 'value' => 42, 'display' => '42M'],
            ['label' => 'Feb', 'value' => 39, 'display' => '39M'], ['label' => 'Mar', 'value' => 48.6, 'display' => '48.6M', 'highlight' => true],
        ];
        $methods = [
            ['label' => 'M-Pesa', 'value' => 62, 'color' => '#16a34a'],
            ['label' => 'Bank', 'value' => 18, 'color' => '#6366f1'],
            ['label' => 'Cash', 'value' => 14, 'color' => '#0ea5e9'],
            ['label' => 'Cheque', 'value' => 6, 'color' => '#f59e0b'],
        ];
        $gradeColl = [
            ['grade' => 'PP1 – Grade 6', 'pct' => 84, 'tone' => 'success'],
            ['grade' => 'Grade 7–9', 'pct' => 78, 'tone' => 'brand'],
            ['grade' => 'Grade 10 STEM', 'pct' => 71, 'tone' => 'brand'],
            ['grade' => 'Grade 10 Social', 'pct' => 66, 'tone' => 'warning'],
            ['grade' => 'Grade 11', 'pct' => 63, 'tone' => 'warning'],
            ['grade' => 'Grade 12', 'pct' => 58, 'tone' => 'danger'],
        ];
        $payments = [
            ['rcpt' => 'RCP-1042', 'name' => 'Brian Mwangi', 'initial' => 'BM', 'tone' => 'info', 'method' => 'M-Pesa', 'mtone' => 'success', 'amount' => 'KSh 12,400', 'when' => '2 min ago', 'status' => 'Completed', 'st' => 'success'],
            ['rcpt' => 'RCP-1041', 'name' => 'Aisha Noor', 'initial' => 'AN', 'tone' => 'success', 'method' => 'M-Pesa', 'mtone' => 'success', 'amount' => 'KSh 8,000', 'when' => '18 min ago', 'status' => 'Completed', 'st' => 'success'],
            ['rcpt' => 'RCP-1040', 'name' => 'Kevin Omondi', 'initial' => 'KO', 'tone' => 'warning', 'method' => 'Bank', 'mtone' => 'purple', 'amount' => 'KSh 45,000', 'when' => '1 hr ago', 'status' => 'Cleared', 'st' => 'info'],
            ['rcpt' => 'RCP-1039', 'name' => 'Grace Wanjiru', 'initial' => 'GW', 'tone' => 'brand', 'method' => 'Cash', 'mtone' => 'info', 'amount' => 'KSh 6,500', 'when' => '2 hrs ago', 'status' => 'Receipted', 'st' => 'success'],
            ['rcpt' => 'RCP-1038', 'name' => 'Samuel Kibet', 'initial' => 'SK', 'tone' => 'purple', 'method' => 'Cheque', 'mtone' => 'warning', 'amount' => 'KSh 22,000', 'when' => 'Today', 'status' => 'Pending', 'st' => 'warning'],
            ['rcpt' => 'RCP-1037', 'name' => 'Faith Achieng', 'initial' => 'FA', 'tone' => 'danger', 'method' => 'M-Pesa', 'mtone' => 'success', 'amount' => 'KSh 15,750', 'when' => 'Yesterday', 'status' => 'Completed', 'st' => 'success'],
        ];
        $arrears = [
            ['name' => 'Daniel Njoroge', 'initial' => 'DN', 'tone' => 'info', 'cls' => 'Grade 8C', 'amount' => 'KSh 64,200', 'days' => '46 days'],
            ['name' => 'Esther Wambui', 'initial' => 'EW', 'tone' => 'success', 'cls' => 'Grade 5A', 'amount' => 'KSh 52,800', 'days' => '38 days'],
            ['name' => 'Peter Kamau', 'initial' => 'PK', 'tone' => 'warning', 'cls' => 'Grade 11 Arts', 'amount' => 'KSh 41,500', 'days' => '29 days'],
            ['name' => 'Mary Atieno', 'initial' => 'MA', 'tone' => 'danger', 'cls' => 'PP2 East', 'amount' => 'KSh 18,900', 'days' => '21 days'],
            ['name' => 'Joseph Mutua', 'initial' => 'JM', 'tone' => 'purple', 'cls' => 'Grade 9B', 'amount' => 'KSh 27,300', 'days' => '17 days'],
        ];
        $approvals = [
            ['title' => 'Refund · KSh 4,500', 'meta' => 'Overpayment · Faith Achieng', 'icon' => 'logout', 'iconClass' => 'bg-rose-500/10 text-rose-600 dark:text-rose-400'],
            ['title' => 'Credit note · KSh 12,000', 'meta' => 'Sibling discount · Mwangi family', 'icon' => 'receipt', 'iconClass' => 'bg-amber-500/15 text-amber-700 dark:text-amber-300'],
            ['title' => 'Expense · KSh 86,000', 'meta' => 'Lab supplies · requested by HOD', 'icon' => 'credit-card', 'iconClass' => 'bg-violet-500/10 text-violet-700 dark:text-violet-300'],
        ];
        $quick = [
            ['label' => 'Record payment', 'icon' => 'banknotes'],
            ['label' => 'Bulk invoice', 'icon' => 'document-text'],
            ['label' => 'Send reminders', 'icon' => 'send'],
            ['label' => 'Add expense', 'icon' => 'credit-card'],
            ['label' => 'Bank deposit', 'icon' => 'building'],
            ['label' => 'Receipts', 'icon' => 'printer'],
        ];
    @endphp

    {{-- Heading --}}
    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Finance · Term 1 2026</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[32px]">Habari, John</h1>
            <p class="mt-1 flex items-center gap-2 text-sm text-muted">
                Fees, receipts and reconciliation at a glance.
                <x-ui.badge tone="neutral">Sample data</x-ui.badge>
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <x-ui.button variant="outline" icon="mobile" data-soon="M-Pesa STK push">STK push</x-ui.button>
            <x-ui.button variant="outline" icon="document-text" data-soon="New invoice">Invoice</x-ui.button>
            <x-ui.button variant="primary" icon="plus" data-soon="Record a payment">Record payment</x-ui.button>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-ui.stat label="Collected" :count-to="48.6" :decimals="1" prefix="KSh " suffix="M" icon="banknotes" tone="success" delta="+12%" hint="vs last term" :spark="[20,26,30,34,38,41,44,48]" :delay="0" />
        <x-ui.stat label="Outstanding" :count-to="18.9" :decimals="1" prefix="KSh " suffix="M" icon="alert" tone="danger" delta="214" hint="overdue invoices" :delay="70" />
        <x-ui.stat label="Collection rate" :count-to="72" suffix="%" icon="chart-bar" tone="brand" delta="+4%" hint="of Term target" :spark="[58,61,63,66,68,70,72]" :delay="140" />
        <x-ui.stat label="Expenses" :count-to="12.4" :decimals="1" prefix="KSh " suffix="M" icon="credit-card" tone="purple" delta="38" hint="vouchers this term" :delay="210" />
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <div class="space-y-4 xl:col-span-2">

            {{-- Collections chart --}}
            <x-ui.card class="rise" style="--d:120ms">
                <div x-data="{ range: 'weekly' }">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-[15px] font-extrabold text-ink sm:text-lg">Collections</h3>
                            <p class="text-xs font-medium text-muted">Cash, bank and M-Pesa receipts (KSh millions)</p>
                        </div>
                        <div class="flex rounded-xl bg-surface2 p-1">
                            <button type="button" @click="range='weekly'" :class="range==='weekly' ? 'bg-surface text-brand-700 shadow-soft dark:bg-elevated dark:text-brand-300' : 'text-muted hover:text-ink'" class="h-9 rounded-lg px-3.5 text-xs font-extrabold transition press">Weekly</button>
                            <button type="button" @click="range='monthly'" :class="range==='monthly' ? 'bg-surface text-brand-700 shadow-soft dark:bg-elevated dark:text-brand-300' : 'text-muted hover:text-ink'" class="h-9 rounded-lg px-3.5 text-xs font-extrabold transition press">Monthly</button>
                        </div>
                    </div>
                    <div x-show="range==='weekly'"><x-ui.chart.bars :data="$weekly" tone="success" height="h-48" unit="M" /></div>
                    <div x-show="range==='monthly'" x-cloak><x-ui.chart.bars :data="$monthly" tone="success" height="h-48" unit="M" /></div>
                </div>
            </x-ui.card>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                {{-- Channels donut --}}
                <x-ui.card class="rise" style="--d:180ms">
                    <x-ui.section-title title="Payment channels" subtitle="Term 1 share" />
                    <div class="flex items-center gap-5">
                        <x-ui.chart.donut :segments="$methods" :size="140" center-value="62%" center-label="M-Pesa" />
                        <ul class="flex-1 space-y-2.5">
                            @foreach ($methods as $m)
                                <li class="flex items-center gap-2.5 text-xs">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $m['color'] }}"></span>
                                    <span class="flex-1 font-bold text-ink">{{ $m['label'] }}</span>
                                    <span class="font-black tnum text-muted">{{ $m['value'] }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </x-ui.card>

                {{-- Collection by grade --}}
                <x-ui.card class="rise" style="--d:240ms">
                    <x-ui.section-title title="Collection by grade" subtitle="% of term fees billed" />
                    <div class="space-y-3">
                        @foreach ($gradeColl as $g)
                            <div>
                                <div class="mb-1.5 flex items-center justify-between text-xs">
                                    <span class="font-extrabold text-ink">{{ $g['grade'] }}</span>
                                    <span class="font-black tnum text-muted">{{ $g['pct'] }}%</span>
                                </div>
                                <x-ui.progress :value="$g['pct']" :tone="$g['tone']" size="sm" />
                            </div>
                        @endforeach
                    </div>
                </x-ui.card>
            </div>

            {{-- Recent payments --}}
            <x-ui.card :pad="false" class="rise cv-auto" style="--d:300ms">
                <div class="flex items-center justify-between gap-3 p-4 pb-2 sm:p-5 sm:pb-3">
                    <div>
                        <h3 class="text-[15px] font-extrabold text-ink sm:text-lg">Recent payments</h3>
                        <p class="text-xs font-medium text-muted">Latest receipts across all channels</p>
                    </div>
                    <x-ui.button variant="ghost" size="sm" icon-right="arrow-right" data-soon="All receipts">Receipts</x-ui.button>
                </div>
                <ul class="divide-y divide-line">
                    @foreach ($payments as $p)
                        <li class="flex items-center gap-3 px-4 py-3 transition hover:bg-surface2/50 sm:px-5">
                            <x-ui.avatar :initial="$p['initial']" :tone="$p['tone']" size="md" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $p['name'] }}</p>
                                <p class="flex items-center gap-1.5 truncate text-[11px] font-semibold text-muted">
                                    <span class="tnum">{{ $p['rcpt'] }}</span> · {{ $p['when'] }}
                                </p>
                            </div>
                            <div class="hidden sm:block"><x-ui.badge :tone="$p['mtone']">{{ $p['method'] }}</x-ui.badge></div>
                            <div class="text-right">
                                <p class="text-[13.5px] font-black tnum text-ink">{{ $p['amount'] }}</p>
                                <p class="text-[10.5px] font-bold text-emerald-600 dark:text-emerald-400">{{ $p['status'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        </div>

        {{-- Right column --}}
        <div class="space-y-4">
            {{-- M-Pesa reconciliation --}}
            <x-ui.card class="rise overflow-hidden border-transparent bg-gradient-to-br from-brand-700 to-brand-900 text-white shadow-pop" style="--d:140ms">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white/15"><x-icon name="mobile" class="h-6 w-6" /></span>
                        <div>
                            <p class="text-[15px] font-black leading-tight">M-Pesa Live</p>
                            <p class="text-[11px] font-semibold text-white/70">Paybill 522522 · Week 10</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-wide"><span class="pulse-dot h-1.5 w-1.5 rounded-full bg-emerald-300"></span>Connected</span>
                </div>
                <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                    <div class="rounded-2xl bg-white/10 p-2.5">
                        <p class="text-lg font-black tnum">312</p>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-white/70">Txns</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-2.5">
                        <p class="text-lg font-black tnum">12</p>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-white/70">Unmatched</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-2.5">
                        <p class="text-lg font-black tnum">1.2M</p>
                        <p class="text-[10px] font-bold uppercase tracking-wide text-white/70">Today</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="mb-1.5 flex justify-between text-[11px] font-bold text-white/80"><span>Auto-reconciled</span><span class="tnum">96%</span></div>
                    <div class="h-2 overflow-hidden rounded-full bg-white/20"><div class="bar-grow h-full rounded-full bg-white" style="width:96%"></div></div>
                </div>
                <div class="mt-4 flex gap-2">
                    <button type="button" data-soon="Reconcile M-Pesa" class="h-11 flex-1 rounded-xl bg-white text-sm font-black text-brand-800 press transition hover:bg-brand-50">Reconcile now</button>
                    <button type="button" data-soon="STK push" class="h-11 rounded-xl border border-white/30 px-4 text-sm font-black text-white press transition hover:bg-white/10">STK</button>
                </div>
            </x-ui.card>

            {{-- Top arrears --}}
            <x-ui.card class="rise" style="--d:200ms">
                <x-ui.section-title title="Top arrears" subtitle="Oldest outstanding balances">
                    <x-ui.badge tone="danger">5</x-ui.badge>
                </x-ui.section-title>
                <ul class="space-y-2.5">
                    @foreach ($arrears as $a)
                        <li class="flex items-center gap-3 rounded-2xl border border-line p-2.5 transition hover:border-brand-300">
                            <x-ui.avatar :initial="$a['initial']" :tone="$a['tone']" size="sm" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13px] font-extrabold text-ink">{{ $a['name'] }}</p>
                                <p class="truncate text-[11px] font-semibold text-muted">{{ $a['cls'] }} · {{ $a['days'] }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[12.5px] font-black tnum text-rose-600 dark:text-rose-400">{{ $a['amount'] }}</p>
                                <button type="button" data-soon="Send fee reminder" class="text-[10.5px] font-black text-brand-700 underline-offset-2 hover:underline dark:text-brand-300">Remind</button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>

            {{-- Approvals --}}
            <x-ui.card class="rise" style="--d:260ms">
                <x-ui.section-title title="Finance approvals" />
                <ul class="space-y-2.5">
                    @foreach ($approvals as $ap)
                        <li class="flex items-center gap-2.5 rounded-2xl border border-line p-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl {{ $ap['iconClass'] }}"><x-icon :name="$ap['icon']" class="h-[18px] w-[18px]" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13px] font-extrabold text-ink">{{ $ap['title'] }}</p>
                                <p class="truncate text-[11px] font-semibold text-muted">{{ $ap['meta'] }}</p>
                            </div>
                            <button type="button" data-soon="Review finance approval" class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-700 text-white press" aria-label="Review"><x-icon name="chevron-right" class="h-4 w-4" /></button>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>

            {{-- Quick actions --}}
            <x-ui.card class="rise" style="--d:320ms">
                <x-ui.section-title title="Quick actions" />
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($quick as $q)
                        <button type="button" data-soon="{{ $q['label'] }}" class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface2/50 p-3 text-center press transition hover:-translate-y-0.5 hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                            <x-icon :name="$q['icon']" class="h-5 w-5 text-brand-700 dark:text-brand-300" />
                            <span class="text-[10.5px] font-extrabold leading-tight text-ink">{{ $q['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
