<x-layouts.portal role="student">
    @php
        $periods = [
            ['time' => '08:00', 'end' => '08:40', 'subject' => 'Mathematics', 'room' => 'Room 7A', 'status' => 'done'],
            ['time' => '08:40', 'end' => '09:20', 'subject' => 'Integrated Science', 'room' => 'Lab 2', 'status' => 'done'],
            ['time' => '09:20', 'end' => '09:40', 'subject' => 'Break', 'room' => '', 'status' => 'break'],
            ['time' => '09:40', 'end' => '10:20', 'subject' => 'English', 'room' => 'Room 7A', 'status' => 'now'],
            ['time' => '10:20', 'end' => '11:00', 'subject' => 'Kiswahili', 'room' => 'Room 7A', 'status' => 'next'],
            ['time' => '11:00', 'end' => '11:40', 'subject' => 'Lunch', 'room' => '', 'status' => 'break'],
            ['time' => '11:40', 'end' => '12:20', 'subject' => 'Creative Arts', 'room' => 'Art Room', 'status' => 'next'],
            ['time' => '12:20', 'end' => '01:00', 'subject' => 'Games & Clubs', 'room' => 'Field', 'status' => 'next'],
        ];
        $results = [
            ['subject' => 'Mathematics', 'task' => 'Fractions assessment', 'score' => '18/20', 'level' => 'EE', 'tone' => 'success'],
            ['subject' => 'Integrated Science', 'task' => 'Living things CAT', 'score' => '32/40', 'level' => 'ME', 'tone' => 'info'],
            ['subject' => 'English', 'task' => 'Composition', 'score' => '24/30', 'level' => 'ME', 'tone' => 'info'],
            ['subject' => 'Social Studies', 'task' => 'Resources test', 'score' => '38/40', 'level' => 'EE', 'tone' => 'success'],
            ['subject' => 'Kiswahili', 'task' => 'Insha', 'score' => '15/25', 'level' => 'AE', 'tone' => 'warning'],
        ];
        $week = [
            ['label' => 'Mon', 'value' => 100], ['label' => 'Tue', 'value' => 100],
            ['label' => 'Wed', 'value' => 96], ['label' => 'Thu', 'value' => 92],
            ['label' => 'Fri', 'value' => 100, 'highlight' => true],
        ];
        $assignments = [
            ['title' => 'Fractions worksheet', 'subject' => 'Mathematics', 'due' => 'Tomorrow', 'done' => 60, 'tone' => 'warning'],
            ['title' => 'Science project: soil types', 'subject' => 'Integrated Science', 'due' => '20 Mar', 'done' => 20, 'tone' => 'brand'],
            ['title' => 'Insha: Mazingira', 'subject' => 'Kiswahili', 'due' => 'Friday', 'done' => 0, 'tone' => 'danger'],
        ];
        $clubs = ['Robotics', 'Football', 'Music', 'Journalism', 'Chess', 'Drama'];
        $notices = [
            ['title' => 'Science fair projects due 20 March.', 'meta' => 'Science Department'],
            ['title' => 'Football practice Friday, 4 PM at the field.', 'meta' => 'Games Master'],
            ['title' => 'Return library books before mid-term break.', 'meta' => 'Library'],
        ];
    @endphp

    {{-- Heading --}}
    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Grade 7A · CBC Junior Secondary</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[32px]">Hi Brian, let’s learn today</h1>
            <p class="mt-1 flex items-center gap-2 text-sm text-muted">
                Thursday, 12 March 2026 · Term 1, Week 6
                <x-ui.badge tone="neutral">Sample data</x-ui.badge>
            </p>
        </div>
        <x-ui.button variant="primary" icon="calendar" data-soon="Full timetable">My timetable</x-ui.button>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-ui.stat label="Attendance" :count-to="96" suffix="%" icon="clipboard-check" tone="success" hint="this term" :delay="0" />
        <x-ui.stat label="Mean grade" value="B+" icon="academic-cap" tone="brand" hint="Term 1" :delay="70" />
        <x-ui.stat label="Class rank" value="4<span class='text-base text-faint'>/42</span>" icon="chart-bar" tone="info" hint="top 10%" :delay="140" />
        <x-ui.stat label="Tasks due" :count-to="3" icon="book-open" tone="warning" delta="1" hint="due tomorrow" :delay="210" />
    </div>

    {{-- Next up hero --}}
    <div class="rise mt-4 overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 via-brand-700 to-brand-900 p-5 text-white shadow-pop sm:p-6" style="--d:120ms">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            <div class="flex min-w-0 flex-1 items-center gap-4">
                <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-white/15"><x-icon name="book-open" class="h-7 w-7" /></span>
                <div class="min-w-0">
                    <p class="text-[10.5px] font-black uppercase tracking-[0.18em] text-white/70 sm:text-[11px]">Next lesson · 11:40 AM</p>
                    <h2 class="mt-1 text-xl font-black leading-tight sm:text-2xl">Integrated Science · Lab 2</h2>
                    <p class="mt-0.5 text-[13px] font-semibold text-white/80 sm:text-sm">Soil types experiment — bring your worksheet.</p>
                </div>
            </div>
            <x-ui.button variant="white" size="lg" icon-right="arrow-right" data-soon="Lesson details" class="w-full shrink-0 sm:w-auto">View lesson</x-ui.button>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <div class="space-y-4 xl:col-span-2">

            {{-- Timetable --}}
            <x-ui.card class="rise cv-auto" style="--d:160ms">
                <x-ui.section-title title="Today’s lessons" subtitle="Thursday timetable" />
                <ol class="space-y-1.5">
                    @foreach ($periods as $row)
                        @php $isBreak = $row['status'] === 'break'; $isNow = $row['status'] === 'now'; @endphp
                        <li class="flex items-center gap-3 rounded-2xl border px-3 py-2.5 transition {{ $isNow ? 'border-brand-400 bg-brand-50/70 dark:border-brand-500/40 dark:bg-brand-500/10' : 'border-line bg-surface2/40' }} {{ $row['status'] === 'done' ? 'opacity-60' : '' }}">
                            <div class="w-12 shrink-0 text-center">
                                <p class="text-[13px] font-black tnum text-ink">{{ $row['time'] }}</p>
                                <p class="text-[10px] font-bold text-faint">{{ $row['end'] }}</p>
                            </div>
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl {{ $isBreak ? 'bg-surface2 text-faint' : ($isNow ? 'bg-brand-700 text-white' : 'bg-brand-500/10 text-brand-700 dark:text-brand-300') }}">
                                <x-icon :name="$isBreak ? 'heart' : 'book-open'" class="h-[18px] w-[18px]" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $row['subject'] }}</p>
                                @if ($row['room'])<p class="truncate text-[11.5px] font-semibold text-muted">{{ $row['room'] }}</p>@endif
                            </div>
                            @if ($isNow)<x-ui.badge tone="brand" dot>Now</x-ui.badge>
                            @elseif ($row['status'] === 'done')<x-icon name="check-circle" class="h-5 w-5 shrink-0 text-emerald-500" />@endif
                        </li>
                    @endforeach
                </ol>
            </x-ui.card>

            {{-- Results --}}
            <x-ui.card class="rise" style="--d:220ms">
                <x-ui.section-title title="Recent results" subtitle="Latest assessments & CBC levels">
                    <x-ui.button variant="ghost" size="sm" icon-right="chart-bar" data-soon="All results">All</x-ui.button>
                </x-ui.section-title>
                <ul class="divide-y divide-line">
                    @foreach ($results as $r)
                        <li class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-500/10 text-brand-700 dark:text-brand-300"><x-icon name="document-text" class="h-5 w-5" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $r['subject'] }}</p>
                                <p class="truncate text-[11.5px] font-semibold text-muted">{{ $r['task'] }} · <span class="tnum">{{ $r['score'] }}</span></p>
                            </div>
                            <x-ui.badge :tone="$r['tone']">{{ $r['level'] }}</x-ui.badge>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>

            {{-- Attendance --}}
            <x-ui.card class="rise" style="--d:280ms">
                <x-ui.section-title title="My attendance" subtitle="This week · 96% term presence" />
                <x-ui.chart.bars :data="$week" tone="success" height="h-40" unit="%" />
            </x-ui.card>
        </div>

        <div class="space-y-4">
            {{-- Assignments --}}
            <x-ui.card class="rise" style="--d:180ms">
                <x-ui.section-title title="Assignments" subtitle="Upcoming & in progress">
                    <x-ui.badge tone="warning">3 due</x-ui.badge>
                </x-ui.section-title>
                <ul class="space-y-3">
                    @foreach ($assignments as $a)
                        <li class="rounded-2xl border border-line p-3.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $a['title'] }}</p>
                                    <p class="truncate text-[11.5px] font-semibold text-muted">{{ $a['subject'] }} · due {{ $a['due'] }}</p>
                                </div>
                            </div>
                            <div class="mt-2.5 flex items-center gap-3">
                                <x-ui.progress :value="$a['done']" :tone="$a['tone'] === 'danger' ? 'danger' : ($a['tone'] === 'warning' ? 'warning' : 'brand')" size="sm" class="flex-1" />
                                <span class="text-[11px] font-black tnum text-muted">{{ $a['done'] }}%</span>
                            </div>
                            <x-ui.button size="xs" variant="outline" block class="mt-2.5" icon="book-open" data-soon="Open assignment">Continue work</x-ui.button>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>

            {{-- Clubs --}}
            <x-ui.card class="rise" style="--d:240ms">
                <x-ui.section-title title="Clubs & activities" />
                <div class="flex flex-wrap gap-2">
                    @foreach ($clubs as $club)
                        <button type="button" data-soon="{{ $club }} club" class="rounded-full border border-line bg-surface2/60 px-3.5 py-2 text-xs font-extrabold text-ink transition press hover:border-brand-400 hover:bg-brand-50 hover:text-brand-700 dark:hover:bg-brand-500/10 dark:hover:text-brand-300">{{ $club }}</button>
                    @endforeach
                </div>
            </x-ui.card>

            {{-- Notices --}}
            <x-ui.card class="rise" style="--d:300ms">
                <x-ui.section-title title="Notice board" />
                <ul class="space-y-3">
                    @foreach ($notices as $n)
                        <li class="flex gap-3">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-amber-500 ring-4 ring-amber-500/15"></span>
                            <div>
                                <p class="text-[13px] font-bold leading-snug text-ink">{{ $n['title'] }}</p>
                                <p class="mt-0.5 text-[11px] font-semibold text-faint">{{ $n['meta'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
