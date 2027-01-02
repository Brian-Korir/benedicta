<x-layouts.portal role="admin">
    @php
        $money = fn ($v) => 'KSh ' . number_format((float) $v, 2);
        $attentionTone = [
            'danger' => 'bg-rose-500/10 text-rose-600 dark:text-rose-400',
            'warning' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400',
            'info' => 'bg-sky-500/10 text-sky-600 dark:text-sky-400',
            'brand' => 'bg-brand-500/10 text-brand-600 dark:text-brand-400',
        ];
    @endphp

    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Administration · Overview</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[32px]">School overview</h1>
            <p class="mt-1 text-sm text-muted">Live figures for your school — learners, attendance, fees and activity.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-ui.button href="{{ route('data.export') }}" variant="outline" icon="download">Export KEMIS</x-ui.button>
            <x-ui.button href="{{ route('students.create') }}" variant="primary" icon="plus">Admit learner</x-ui.button>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-ui.stat label="Learners" :value="(string) $m['studentCount']" icon="users" tone="brand" hint="on roll" :delay="0" />
        <x-ui.stat label="Teachers" :value="(string) $m['teacherCount']" icon="academic-cap" tone="info" hint="active staff" :delay="70" />
        <x-ui.stat label="Attendance" :value="$m['attendanceRate'].'%'" icon="clipboard-check" tone="success" hint="all records" :delay="140" />
        <x-ui.stat label="Fees outstanding" :value="$money($m['feesOutstanding'])" icon="banknotes" tone="danger" hint="open invoices" :delay="210" />
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <div class="space-y-4 xl:col-span-2">
            {{-- Enrollment --}}
            <x-ui.card class="rise" style="--d:120ms">
                <x-ui.section-title title="Enrollment by grade" subtitle="Active learners per grade level" />
                @if (count($m['enrollment']))
                    <x-ui.chart.bars :data="$m['enrollment']" tone="brand" height="h-44" />
                @else
                    <x-ui.empty-state icon="users" title="No learners yet" message="Admit your first learner to see enrollment." />
                @endif
            </x-ui.card>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                {{-- Attendance by grade --}}
                <x-ui.card class="rise" style="--d:180ms">
                    <x-ui.section-title title="Attendance by grade" subtitle="Present / late rate" />
                    @if (count($m['gradeAttendance']))
                        <div class="space-y-3">
                            @foreach ($m['gradeAttendance'] as $g)
                                <div>
                                    <div class="mb-1 flex items-center justify-between text-xs">
                                        <span class="font-extrabold text-ink">{{ $g['grade'] }}</span>
                                        <span class="font-black tnum text-muted">{{ $g['pct'] }}%</span>
                                    </div>
                                    <x-ui.progress :value="$g['pct']" :tone="$g['pct'] >= 85 ? 'success' : ($g['pct'] >= 70 ? 'warning' : 'danger')" size="sm" />
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-ui.empty-state icon="clipboard-check" title="No attendance yet" message="Take a register to see grade attendance." />
                    @endif
                </x-ui.card>

                {{-- CBC distribution --}}
                <x-ui.card class="rise" style="--d:240ms">
                    <x-ui.section-title title="CBC performance" subtitle="Published report levels" />
                    @if (count($m['cbc']))
                        <div class="flex items-center gap-5">
                            <x-ui.chart.donut :segments="$m['cbc']" center-value="{{ array_sum(array_column($m['cbc'], 'value')) }}" center-label="Cards" />
                            <ul class="flex-1 space-y-2">
                                @foreach ($m['cbc'] as $s)
                                    <li class="flex items-center gap-2 text-xs">
                                        <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $s['color'] }}"></span>
                                        <span class="flex-1 font-bold text-ink">{{ $s['label'] }}</span>
                                        <span class="font-black tnum text-muted">{{ $s['value'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <x-ui.empty-state icon="chart-bar" title="No report levels" message="Generate report cards to see the CBC distribution." />
                    @endif
                </x-ui.card>
            </div>

            {{-- Recent admissions --}}
            <x-ui.card :pad="false" class="rise" style="--d:300ms">
                <div class="flex items-center justify-between p-4 pb-2 sm:p-5 sm:pb-3">
                    <h3 class="text-[15px] font-black text-ink sm:text-lg">Recent admissions</h3>
                    <x-ui.button href="{{ route('students.index') }}" variant="ghost" size="sm" icon-right="arrow-right">View all</x-ui.button>
                </div>
                @if ($m['recentAdmissions']->count())
                    <ul class="divide-y divide-line">
                        @foreach ($m['recentAdmissions'] as $s)
                            <li>
                                <a href="{{ route('students.show', $s) }}" class="flex items-center gap-3 px-4 py-3 transition hover:bg-surface2/50 sm:px-5">
                                    <x-ui.avatar :name="$s->full_name" size="md" :tone="['info','success','warning','brand','purple'][$s->id % 5]" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $s->full_name }}</p>
                                        <p class="truncate text-[11.5px] font-semibold text-muted">{{ $s->admission_no }} · {{ $s->currentClass?->name ?? 'Unassigned' }}</p>
                                    </div>
                                    <x-ui.badge tone="success">Active</x-ui.badge>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="px-5 pb-5"><x-ui.empty-state icon="users" title="No learners yet" message="Admit your first learner." /></div>
                @endif
            </x-ui.card>
        </div>

        <div class="space-y-4">
            {{-- Needs attention --}}
            <x-ui.card class="rise" style="--d:160ms">
                <x-ui.section-title title="Needs attention" subtitle="Live flags across the school" />
                @if (count($m['attention']))
                    <ul class="space-y-2">
                        @foreach ($m['attention'] as $a)
                            <li>
                                <a href="{{ $a['url'] }}" class="flex items-center gap-3 rounded-2xl border border-line p-3 transition press hover:border-brand-400">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl {{ $attentionTone[$a['tone']] ?? $attentionTone['brand'] }}">
                                        <x-icon :name="$a['icon']" class="h-[18px] w-[18px]" />
                                    </span>
                                    <span class="flex-1 text-[12.5px] font-extrabold leading-5 text-ink">{{ $a['label'] }}</span>
                                    <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-faint" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-ui.empty-state icon="check-circle" title="All caught up" message="No unmatched payments, overdue invoices or absences today." />
                @endif
            </x-ui.card>

            {{-- Fees snapshot --}}
            <x-ui.card class="rise" style="--d:220ms">
                <x-ui.section-title title="Fees snapshot" subtitle="Live invoice totals" />
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between rounded-2xl bg-rose-500/10 px-4 py-3">
                        <span class="text-[12px] font-black uppercase tracking-wide text-rose-700 dark:text-rose-300">Outstanding</span>
                        <span class="text-[15px] font-black tnum text-rose-700 dark:text-rose-300">{{ $money($m['feesOutstanding']) }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-emerald-500/10 px-4 py-3">
                        <span class="text-[12px] font-black uppercase tracking-wide text-emerald-700 dark:text-emerald-300">Collected</span>
                        <span class="text-[15px] font-black tnum text-emerald-700 dark:text-emerald-300">{{ $money($m['feesCollected']) }}</span>
                    </div>
                </div>
                <x-ui.button href="{{ route('finance.index') }}" variant="outline" block class="mt-3" icon="banknotes">Open finance</x-ui.button>
            </x-ui.card>

            {{-- Activity --}}
            <x-ui.card class="rise" style="--d:280ms">
                <x-ui.section-title title="Recent activity" subtitle="Latest audited actions" />
                @if ($m['activity']->count())
                    <ul class="space-y-3">
                        @foreach ($m['activity'] as $log)
                            <li class="flex gap-3">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-500 ring-4 ring-brand-500/15"></span>
                                <div class="min-w-0">
                                    <p class="text-[12.5px] font-extrabold leading-5 text-ink">{{ $log->action }}</p>
                                    <p class="truncate text-[11px] font-semibold text-faint">{{ $log->actor_name }} · {{ $log->created_at?->diffForHumans() }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-ui.empty-state icon="shield-check" title="No activity yet" message="Actions across finance and alerts are audited here." />
                @endif
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
