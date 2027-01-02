<x-layouts.portal role="teacher">
    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Teacher · Workspace</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[32px]">
                {{ $m['teacher']?->first_name ? 'Habari, ' . explode(' ', trim($m['teacher']->first_name))[0] : 'Teacher workspace' }}
            </h1>
            <p class="mt-1 text-sm text-muted">Your classes, today’s lessons, grading and homework — live.</p>
        </div>
        <div class="flex gap-2">
            <x-ui.button href="{{ route('teacher.assessments') }}" variant="outline" icon="chart-bar">Gradebook</x-ui.button>
            <x-ui.button href="{{ route('teacher.attendance') }}" variant="primary" icon="clipboard-check">Take attendance</x-ui.button>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-ui.stat label="Lessons today" :value="(string) $m['todayEntries']->count()" icon="calendar" tone="brand" hint="on your timetable" :delay="0" />
        <x-ui.stat label="My learners" :value="(string) $m['studentCount']" icon="users" tone="info" hint="across classes" :delay="70" />
        <x-ui.stat label="Registers today" :value="(string) $m['registersDone']" icon="clipboard-check" tone="success" hint="submitted" :delay="140" />
        <x-ui.stat label="Assessments" :value="(string) count($m['pendingAssessments'])" icon="document-text" tone="warning" hint="recent / pending" :delay="210" />
    </div>

    {{-- Next lesson hero --}}
    @if ($m['nextEntry'])
        @php $next = $m['nextEntry']; @endphp
        <div class="rise mt-4 overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 via-brand-700 to-brand-900 p-5 text-white shadow-pop sm:p-6" style="--d:120ms">
            <div class="flex flex-wrap items-center gap-4">
                <div class="min-w-0 flex-1">
                    <p class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-[11px] font-black uppercase tracking-wider">
                        <span class="pulse-dot h-2 w-2 rounded-full bg-emerald-300"></span> Next lesson · {{ $next->start_time }}–{{ $next->end_time }}
                    </p>
                    <h2 class="mt-2.5 text-xl font-black sm:text-2xl">{{ $next->subject?->name ?? 'Lesson' }}</h2>
                    <p class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-[13px] font-semibold text-white/80">
                        <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="h-4 w-4" /> {{ $next->start_time }} – {{ $next->end_time }}</span>
                        @if ($next->room)<span class="inline-flex items-center gap-1.5"><x-icon name="map-pin" class="h-4 w-4" /> {{ $next->room }}</span>@endif
                    </p>
                </div>
                <x-ui.button href="{{ route('teacher.attendance') }}" variant="white" size="lg" icon="clipboard-check">Take register</x-ui.button>
            </div>
        </div>
    @else
        <div class="rise mt-4"><x-ui.empty-state icon="calendar" title="No lessons on today’s timetable" message="Enjoy the break — or review upcoming homework and assessments." /></div>
    @endif

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <div class="space-y-4 xl:col-span-2">
            {{-- Today's timetable --}}
            <x-ui.card class="rise" style="--d:160ms">
                <x-ui.section-title title="Today’s timetable" subtitle="Live entries for your classes">
                    <x-ui.button href="{{ route('teacher.homework') }}" variant="ghost" size="sm">Homework</x-ui.button>
                </x-ui.section-title>
                @if ($m['todayEntries']->count())
                    <ol class="space-y-1.5">
                        @foreach ($m['todayEntries'] as $e)
                            <li class="flex items-center gap-3 rounded-2xl border border-line bg-surface2/40 px-3 py-2.5">
                                <div class="w-20 shrink-0 text-center">
                                    <p class="text-[13px] font-black tnum text-ink">{{ $e->start_time }}</p>
                                    <p class="text-[10px] font-bold text-faint">{{ $e->end_time }}</p>
                                </div>
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-500/10 text-brand-700 dark:text-brand-300"><x-icon name="book-open" class="h-[18px] w-[18px]" /></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $e->subject?->name ?? ucfirst($e->type) }}</p>
                                    <p class="truncate text-[11.5px] font-semibold text-muted">{{ $e->room ?? '—' }}</p>
                                </div>
                                <x-ui.badge tone="brand">{{ ucfirst($e->type) }}</x-ui.badge>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <x-ui.empty-state icon="calendar" title="Nothing scheduled today" message="Timetable entries appear here once published." />
                @endif
            </x-ui.card>

            {{-- Grading progress --}}
            <x-ui.card class="rise" style="--d:220ms">
                <x-ui.section-title title="Assessment grading" subtitle="Recent strand assessments">
                    <x-ui.button href="{{ route('teacher.assessments') }}" variant="ghost" size="sm" icon-right="arrow-right">Open gradebook</x-ui.button>
                </x-ui.section-title>
                @if (count($m['pendingAssessments']))
                    <ul class="space-y-3">
                        @foreach ($m['pendingAssessments'] as $a)
                            @php $pct = $a['total'] ? (int) round($a['scores'] / $a['total'] * 100) : 0; @endphp
                            <li class="rounded-2xl border border-line p-3.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $a['title'] }}</p>
                                        <p class="truncate text-[11.5px] font-semibold text-muted">{{ $a['subject'] }} · {{ $a['class'] }}</p>
                                    </div>
                                    <x-ui.badge :tone="$pct >= 100 ? 'success' : 'warning'">{{ $a['scores'] }}/{{ $a['total'] }} scored</x-ui.badge>
                                </div>
                                <x-ui.progress :value="$pct" :tone="$pct >= 100 ? 'success' : 'warning'" size="sm" class="mt-2.5" />
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-ui.empty-state icon="document-text" title="No assessments yet" message="Create a strand-based assessment to start grading." />
                @endif
            </x-ui.card>

            {{-- Homework --}}
            <x-ui.card class="rise" style="--d:280ms">
                <x-ui.section-title title="Homework" subtitle="Latest assignments">
                    <x-ui.button href="{{ route('teacher.homework') }}" variant="ghost" size="sm" icon-right="arrow-right">Manage</x-ui.button>
                </x-ui.section-title>
                @if ($m['homework']->count())
                    <ul class="space-y-2">
                        @foreach ($m['homework'] as $hw)
                            <li class="flex items-center gap-3 rounded-2xl border border-line p-3">
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-amber-500/15 text-amber-600 dark:text-amber-400"><x-icon name="book-open" class="h-5 w-5" /></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[13px] font-extrabold text-ink">{{ $hw->title }}</p>
                                    <p class="truncate text-[11px] font-semibold text-muted">{{ $hw->subject?->name }} · {{ $hw->schoolClass?->name }}</p>
                                </div>
                                @if ($hw->due_date)
                                    <span class="shrink-0 rounded-full bg-amber-500/15 px-2.5 py-1 text-[10.5px] font-black text-amber-700 dark:text-amber-300">Due {{ $hw->due_date->format('d M') }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-ui.empty-state icon="book-open" title="No homework set" message="Assign practice from the Homework page." />
                @endif
            </x-ui.card>
        </div>

        <div class="space-y-4">
            {{-- My classes --}}
            <x-ui.card class="rise" style="--d:180ms">
                <x-ui.section-title title="My classes" subtitle="Subject assignments" />
                @if (count($m['myClasses']))
                    <div class="space-y-2.5">
                        @foreach ($m['myClasses'] as $c)
                            <div class="flex items-center gap-3 rounded-2xl border border-line p-3">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-500/10 text-[13px] font-black text-brand-700 dark:text-brand-300">{{ \Illuminate\Support\Str::of($c['name'] ?? '?')->replace('Grade ', 'G') }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $c['name'] }} · {{ $c['subject'] }}</p>
                                    <p class="text-[11px] font-semibold text-faint">{{ $c['grade'] }} · {{ $c['students'] }} learners</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-ui.empty-state icon="academic-cap" title="No classes assigned" message="Subject/class assignments will appear here." />
                @endif
            </x-ui.card>

            {{-- Quick actions --}}
            <x-ui.card class="rise" style="--d:240ms">
                <x-ui.section-title title="Quick actions" />
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('teacher.attendance') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface2/50 p-3 text-center press hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                        <x-icon name="clipboard-check" class="h-5 w-5 text-brand-700 dark:text-brand-300" /><span class="text-[10.5px] font-extrabold leading-tight text-ink">Attendance</span>
                    </a>
                    <a href="{{ route('teacher.assessments') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface2/50 p-3 text-center press hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                        <x-icon name="chart-bar" class="h-5 w-5 text-brand-700 dark:text-brand-300" /><span class="text-[10.5px] font-extrabold leading-tight text-ink">Assessments</span>
                    </a>
                    <a href="{{ route('teacher.homework') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface2/50 p-3 text-center press hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                        <x-icon name="book-open" class="h-5 w-5 text-brand-700 dark:text-brand-300" /><span class="text-[10.5px] font-extrabold leading-tight text-ink">Homework</span>
                    </a>
                    <a href="{{ route('teacher.report-cards') }}" class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface2/50 p-3 text-center press hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                        <x-icon name="document-text" class="h-5 w-5 text-brand-700 dark:text-brand-300" /><span class="text-[10.5px] font-extrabold leading-tight text-ink">Report cards</span>
                    </a>
                </div>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
