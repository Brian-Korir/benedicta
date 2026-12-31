<x-layouts.portal role="parent">
    @php
        $brianWeek = [
            ['label' => 'Mon', 'value' => 100], ['label' => 'Tue', 'value' => 100],
            ['label' => 'Wed', 'value' => 96], ['label' => 'Thu', 'value' => 92],
            ['label' => 'Fri', 'value' => 100, 'highlight' => true],
        ];
        $mercyWeek = [
            ['label' => 'Mon', 'value' => 100], ['label' => 'Tue', 'value' => 100],
            ['label' => 'Wed', 'value' => 100], ['label' => 'Thu', 'value' => 98],
            ['label' => 'Fri', 'value' => 100, 'highlight' => true],
        ];
        $brianGrades = [
            ['subject' => 'Mathematics', 'task' => 'Fractions assessment', 'score' => '18/20', 'level' => 'EE', 'tone' => 'success'],
            ['subject' => 'Integrated Science', 'task' => 'Living things CAT', 'score' => '32/40', 'level' => 'ME', 'tone' => 'info'],
            ['subject' => 'English', 'task' => 'Composition', 'score' => '24/30', 'level' => 'ME', 'tone' => 'info'],
            ['subject' => 'Kiswahili', 'task' => 'Insha', 'score' => '15/25', 'level' => 'AE', 'tone' => 'warning'],
        ];
        $mercyGrades = [
            ['subject' => 'Language', 'task' => 'Phonics & storytelling', 'score' => 'EE', 'level' => 'EE', 'tone' => 'success'],
            ['subject' => 'Numeracy', 'task' => 'Counting & patterns', 'score' => 'EE', 'level' => 'EE', 'tone' => 'success'],
            ['subject' => 'Creative Arts', 'task' => 'Drawing & colour', 'score' => 'ME', 'level' => 'ME', 'tone' => 'info'],
            ['subject' => 'Social Skills', 'task' => 'Sharing & routines', 'score' => 'ME', 'level' => 'ME', 'tone' => 'info'],
        ];
        $schedule = [
            ['time' => '8:00', 'title' => 'Assembly & registration', 'icon' => 'users'],
            ['time' => '8:20', 'title' => 'Learning areas begin', 'icon' => 'book-open'],
            ['time' => '10:00', 'title' => 'Break & snacks', 'icon' => 'heart'],
            ['time' => '10:30', 'title' => 'Lessons resume', 'icon' => 'academic-cap'],
            ['time' => '13:00', 'title' => 'Lunch', 'icon' => 'heart'],
            ['time' => '14:00', 'title' => 'Games / clubs', 'icon' => 'sparkles'],
            ['time' => '15:30', 'title' => 'Pick-up', 'icon' => 'bus'],
        ];
        $txns = [
            ['rcpt' => 'RCP-1042', 'desc' => 'M-Pesa · Term 1 fees', 'when' => '10 Mar 2026', 'amount' => '+ KSh 12,400', 'tone' => 'text-emerald-600 dark:text-emerald-400'],
            ['rcpt' => 'RCP-0988', 'desc' => 'Bank transfer · Fees', 'when' => '12 Feb 2026', 'amount' => '+ KSh 20,000', 'tone' => 'text-emerald-600 dark:text-emerald-400'],
            ['rcpt' => 'RCP-0951', 'desc' => 'Cash · Fees', 'when' => '20 Jan 2026', 'amount' => '+ KSh 11,150', 'tone' => 'text-emerald-600 dark:text-emerald-400'],
            ['rcpt' => 'INV-2201', 'desc' => 'Term 1 invoice', 'when' => '08 Jan 2026', 'amount' => 'KSh 62,000 billed', 'tone' => 'text-rose-600 dark:text-rose-400'],
        ];
        $quick = [
            ['label' => 'Pay fees', 'icon' => 'banknotes'],
            ['label' => 'Report card', 'icon' => 'document-text'],
            ['label' => 'Message teacher', 'icon' => 'chat'],
            ['label' => 'Transport', 'icon' => 'bus'],
            ['label' => 'Attendance', 'icon' => 'clipboard-check'],
            ['label' => 'Calendar', 'icon' => 'calendar'],
        ];
        $events = [
            ['title' => 'Fees balance due', 'meta' => '15 Mar 2026', 'icon' => 'banknotes'],
            ['title' => 'Parents’ consultation day', 'meta' => '28 Mar · 9:00 AM', 'icon' => 'users'],
            ['title' => 'Mid-term break starts', 'meta' => '03 Apr 2026', 'icon' => 'calendar'],
        ];
    @endphp

    <div x-data="{ child: 'brian' }">
        {{-- Heading --}}
        <div class="rise mb-5">
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Parent Portal · Term 1</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[32px]">Good evening, David</h1>
            <p class="mt-1 text-sm text-muted">Track fees, attendance and progress for your children.</p>

            {{-- Child switcher --}}
            <div class="mt-4 grid grid-cols-2 gap-2.5">
                <button type="button" @click="child='brian'"
                        :class="child==='brian' ? 'border-brand-500 bg-brand-50/70 ring-2 ring-brand-500/20 dark:bg-brand-500/10' : 'border-line bg-surface'"
                        class="flex flex-col gap-2.5 rounded-2xl border p-3 text-left transition press">
                    <span class="flex w-full items-center justify-between">
                        <x-ui.avatar initial="BM" tone="info" size="md" />
                        <x-icon name="check-circle" class="h-5 w-5 shrink-0 text-brand-600 dark:text-brand-400" x-show="child==='brian'" x-cloak />
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-[13.5px] font-black text-ink">Brian Mwangi</span>
                        <span class="block truncate text-[11px] font-bold text-muted">Grade 7A · Junior Sec.</span>
                    </span>
                </button>
                <button type="button" @click="child='mercy'"
                        :class="child==='mercy' ? 'border-brand-500 bg-brand-50/70 ring-2 ring-brand-500/20 dark:bg-brand-500/10' : 'border-line bg-surface'"
                        class="flex flex-col gap-2.5 rounded-2xl border p-3 text-left transition press">
                    <span class="flex w-full items-center justify-between">
                        <x-ui.avatar initial="MM" tone="danger" size="md" />
                        <x-icon name="check-circle" class="h-5 w-5 shrink-0 text-brand-600 dark:text-brand-400" x-show="child==='mercy'" x-cloak />
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-[13.5px] font-black text-ink">Mercy Mwangi</span>
                        <span class="block truncate text-[11px] font-bold text-muted">PP2 · Pre-Primary</span>
                    </span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
            <div class="space-y-4 xl:col-span-2">

                {{-- Child summary (switchable) --}}
                <x-ui.card class="rise" style="--d:80ms">
                    {{-- Brian --}}
                    <div x-show="child==='brian'">
                        <div class="flex items-center gap-3.5">
                            <x-ui.avatar initial="BM" tone="info" size="lg" />
                            <div class="min-w-0 flex-1">
                                <h2 class="truncate text-lg font-black text-ink">Brian Mwangi</h2>
                                <p class="truncate text-[12.5px] font-semibold text-muted">Adm 2026/0142 · Grade 7A · Day scholar</p>
                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                    <x-ui.badge tone="brand">CBC Junior Secondary</x-ui.badge>
                                    <x-ui.badge tone="success" dot>Present today</x-ui.badge>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-3 gap-2">
                            <div class="rounded-2xl bg-surface2/70 px-2 py-3 text-center">
                                <p class="text-xl font-black tnum text-emerald-600 dark:text-emerald-400">96%</p>
                                <p class="mt-0.5 text-[9px] font-black uppercase tracking-wide text-faint">Attendance</p>
                            </div>
                            <div class="rounded-2xl bg-surface2/70 px-2 py-3 text-center">
                                <p class="text-xl font-black tnum text-brand-700 dark:text-brand-300">B+</p>
                                <p class="mt-0.5 text-[9px] font-black uppercase tracking-wide text-faint">Mean grade</p>
                            </div>
                            <div class="rounded-2xl bg-surface2/70 px-2 py-3 text-center">
                                <p class="text-xl font-black tnum text-ink">4<span class="text-[13px] text-faint">/42</span></p>
                                <p class="mt-0.5 text-[9px] font-black uppercase tracking-wide text-faint">Rank</p>
                            </div>
                        </div>
                        <div class="mt-4 border-t border-line pt-4">
                            <p class="mb-2 text-xs font-black uppercase tracking-wide text-muted">This week’s attendance</p>
                            <x-ui.chart.bars :data="$brianWeek" tone="success" height="h-24" unit="%" />
                        </div>
                    </div>

                    {{-- Mercy --}}
                    <div x-show="child==='mercy'" x-cloak>
                        <div class="flex items-center gap-3.5">
                            <x-ui.avatar initial="MM" tone="danger" size="lg" />
                            <div class="min-w-0 flex-1">
                                <h2 class="truncate text-lg font-black text-ink">Mercy Mwangi</h2>
                                <p class="truncate text-[12.5px] font-semibold text-muted">Adm 2026/0088 · PP2 East · Day scholar</p>
                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                    <x-ui.badge tone="purple">CBC Pre-Primary</x-ui.badge>
                                    <x-ui.badge tone="success" dot>Present today</x-ui.badge>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-3 gap-2">
                            <div class="rounded-2xl bg-surface2/70 px-2 py-3 text-center">
                                <p class="text-xl font-black tnum text-emerald-600 dark:text-emerald-400">98%</p>
                                <p class="mt-0.5 text-[9px] font-black uppercase tracking-wide text-faint">Attendance</p>
                            </div>
                            <div class="rounded-2xl bg-surface2/70 px-2 py-3 text-center">
                                <p class="text-xl font-black tnum text-brand-700 dark:text-brand-300">EE</p>
                                <p class="mt-0.5 text-[9px] font-black uppercase tracking-wide text-faint">Level</p>
                            </div>
                            <div class="rounded-2xl bg-surface2/70 px-2 py-3 text-center">
                                <p class="text-xl font-black tnum text-ink">PP2</p>
                                <p class="mt-0.5 text-[9px] font-black uppercase tracking-wide text-faint">Stage</p>
                            </div>
                        </div>
                        <div class="mt-4 border-t border-line pt-4">
                            <p class="mb-2 text-xs font-black uppercase tracking-wide text-muted">This week’s attendance</p>
                            <x-ui.chart.bars :data="$mercyWeek" tone="success" height="h-24" unit="%" />
                        </div>
                    </div>
                </x-ui.card>

                {{-- Recent progress (switchable) --}}
                <x-ui.card class="rise" style="--d:140ms">
                    <x-ui.section-title title="Latest progress" subtitle="Most recent assessments & CBC levels">
                        <x-ui.button variant="ghost" size="sm" icon-right="document-text" data-soon="Full report card">Report</x-ui.button>
                    </x-ui.section-title>

                    <div x-show="child==='brian'">
                        <ul class="divide-y divide-line">
                            @foreach ($brianGrades as $g)
                                <li class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-500/10 text-brand-700 dark:text-brand-300"><x-icon name="document-text" class="h-5 w-5" /></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $g['subject'] }}</p>
                                        <p class="truncate text-[11.5px] font-semibold text-muted">{{ $g['task'] }} · {{ $g['score'] }}</p>
                                    </div>
                                    <x-ui.badge :tone="$g['tone']">{{ $g['level'] }}</x-ui.badge>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div x-show="child==='mercy'" x-cloak>
                        <ul class="divide-y divide-line">
                            @foreach ($mercyGrades as $g)
                                <li class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-violet-500/10 text-violet-700 dark:text-violet-300"><x-icon name="sparkles" class="h-5 w-5" /></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $g['subject'] }}</p>
                                        <p class="truncate text-[11.5px] font-semibold text-muted">{{ $g['task'] }}</p>
                                    </div>
                                    <x-ui.badge :tone="$g['tone']">{{ $g['level'] }}</x-ui.badge>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </x-ui.card>

                {{-- Day schedule --}}
                <x-ui.card class="rise cv-auto" style="--d:200ms">
                    <x-ui.section-title title="A day at school" subtitle="Typical routine · Thursday" />
                    <ol class="grid grid-cols-1 gap-1.5 sm:grid-cols-2">
                        @foreach ($schedule as $s)
                            <li class="flex items-center gap-3 rounded-2xl border border-line bg-surface2/40 px-3 py-2.5">
                                <span class="w-11 shrink-0 text-[12px] font-black tnum text-brand-700 dark:text-brand-300">{{ $s['time'] }}</span>
                                <x-icon :name="$s['icon']" class="h-[18px] w-[18px] shrink-0 text-faint" />
                                <span class="truncate text-[13px] font-bold text-ink">{{ $s['title'] }}</span>
                            </li>
                        @endforeach
                    </ol>
                </x-ui.card>

                {{-- Transactions --}}
                <x-ui.card :pad="false" class="rise" style="--d:260ms">
                    <div class="p-4 pb-2 sm:p-5 sm:pb-3">
                        <x-ui.section-title title="Fee activity" subtitle="Invoices & receipts" />
                    </div>
                    <ul class="divide-y divide-line">
                        @foreach ($txns as $t)
                            <li class="flex items-center gap-3 px-4 py-3 sm:px-5">
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-surface2 text-muted"><x-icon name="receipt" class="h-5 w-5" /></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $t['desc'] }}</p>
                                    <p class="truncate text-[11px] font-semibold text-muted"><span class="tnum">{{ $t['rcpt'] }}</span> · {{ $t['when'] }}</p>
                                </div>
                                <p class="shrink-0 text-right text-[12px] font-black tnum {{ $t['tone'] }}">{{ $t['amount'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </x-ui.card>
            </div>

            {{-- Right column --}}
            <div class="space-y-4">
                {{-- Fee balance --}}
                <x-ui.card class="rise overflow-hidden border-transparent bg-gradient-to-br from-brand-700 to-brand-900 text-white shadow-pop" style="--d:120ms">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-black uppercase tracking-[0.16em] text-white/70">Fee balance · Family</p>
                        <x-icon name="banknotes" class="h-5 w-5 text-white/80" />
                    </div>
                    <p class="mt-2 text-[34px] font-black leading-none tnum">KSh 18,450</p>
                    <p class="mt-1.5 text-[12.5px] font-semibold text-white/75">Term 1 · due 15 Mar 2026</p>
                    <div class="mt-4">
                        <div class="mb-1.5 flex justify-between text-[11px] font-bold text-white/80"><span>KSh 43,550 paid of 62,000</span><span class="tnum">70%</span></div>
                        <div class="h-2.5 overflow-hidden rounded-full bg-white/20"><div class="bar-grow h-full rounded-full bg-white" style="width:70%"></div></div>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-2">
                        <button type="button" data-soon="M-Pesa payment" class="h-12 rounded-xl bg-white text-sm font-black text-brand-800 press transition hover:bg-brand-50">Pay with M-Pesa</button>
                        <button type="button" data-soon="Fee statement" class="h-12 rounded-xl border border-white/30 text-sm font-black text-white press transition hover:bg-white/10">Statement</button>
                    </div>
                </x-ui.card>

                {{-- Quick actions --}}
                <x-ui.card class="rise" style="--d:180ms">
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

                {{-- Events --}}
                <x-ui.card class="rise" style="--d:240ms">
                    <x-ui.section-title title="Dates & alerts" />
                    <ul class="space-y-2.5">
                        @foreach ($events as $e)
                            <li class="flex items-center gap-3 rounded-2xl border border-line p-3">
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-500/10 text-brand-700 dark:text-brand-300">
                                    <x-icon :name="$e['icon']" class="h-5 w-5" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[13px] font-extrabold text-ink">{{ $e['title'] }}</p>
                                    <p class="truncate text-[11px] font-semibold text-muted">{{ $e['meta'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </x-ui.card>
            </div>
        </div>
    </div>
</x-layouts.portal>
