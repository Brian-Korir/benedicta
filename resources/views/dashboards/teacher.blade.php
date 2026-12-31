<x-layouts.portal role="teacher">
    @php
        $periods = [
            ['p' => '1', 'time' => '08:00', 'end' => '08:40', 'subject' => 'Mathematics', 'cls' => 'Grade 7A', 'room' => 'Room 7A', 'status' => 'done'],
            ['p' => '2', 'time' => '08:40', 'end' => '09:20', 'subject' => 'Integrated Science', 'cls' => 'Grade 7A', 'room' => 'Lab 2', 'status' => 'done'],
            ['p' => 'B', 'time' => '09:20', 'end' => '09:40', 'subject' => 'Break', 'cls' => '', 'room' => '', 'status' => 'break'],
            ['p' => '3', 'time' => '09:40', 'end' => '10:20', 'subject' => 'Mathematics', 'cls' => 'Grade 8B', 'room' => 'Room 8B', 'status' => 'now'],
            ['p' => '4', 'time' => '10:20', 'end' => '11:00', 'subject' => 'Mathematics', 'cls' => 'Grade 9C', 'room' => 'Room 9C', 'status' => 'next'],
            ['p' => 'L', 'time' => '11:00', 'end' => '11:40', 'subject' => 'Lunch', 'cls' => '', 'room' => '', 'status' => 'break'],
            ['p' => '5', 'time' => '11:40', 'end' => '12:20', 'subject' => 'Integrated Science', 'cls' => 'Grade 7A', 'room' => 'Lab 2', 'status' => 'next'],
            ['p' => '6', 'time' => '12:20', 'end' => '01:00', 'subject' => 'Clubs & Games', 'cls' => 'All', 'room' => 'Field', 'status' => 'next'],
        ];
        $grading = [
            ['title' => 'Fractions assessment', 'cls' => 'Grade 7A · Mathematics', 'due' => 'Due today', 'done' => 30, 'total' => 42, 'tone' => 'danger'],
            ['title' => 'Integers CAT', 'cls' => 'Grade 8B · Mathematics', 'due' => 'Due tomorrow', 'done' => 12, 'total' => 38, 'tone' => 'warning'],
            ['title' => 'Algebra test', 'cls' => 'Grade 9C · Mathematics', 'due' => 'Due Fri', 'done' => 0, 'total' => 41, 'tone' => 'brand'],
            ['title' => 'Science project rubric', 'cls' => 'Grade 7A · Integrated Sci.', 'due' => 'Completed', 'done' => 42, 'total' => 42, 'tone' => 'success'],
        ];
        $classes = [
            ['name' => 'Grade 7A', 'role' => 'Class teacher · Math & Int. Science', 'learners' => 42, 'att' => 96, 'mean' => 'B+', 'pending' => 1, 'tone' => 'brand'],
            ['name' => 'Grade 8B', 'role' => 'Mathematics', 'learners' => 38, 'att' => 93, 'mean' => 'B', 'pending' => 2, 'tone' => 'info'],
            ['name' => 'Grade 9C', 'role' => 'Mathematics', 'learners' => 41, 'att' => 91, 'mean' => 'B-', 'pending' => 1, 'tone' => 'purple'],
        ];
        $cbc = [
            ['label' => 'EE', 'value' => 12, 'color' => '#10b981'],
            ['label' => 'ME', 'value' => 20, 'color' => '#0ea5e9'],
            ['label' => 'AE', 'value' => 8, 'color' => '#f59e0b'],
            ['label' => 'BE', 'value' => 2, 'color' => '#f43f5e'],
        ];
        $notes = [
            ['title' => 'Submit Term 1 grades by Friday 5 PM.', 'meta' => 'Deputy Academics · Today'],
            ['title' => 'KPSEA rehearsal Tuesday — Grade 6 room change.', 'meta' => 'Exams office'],
            ['title' => 'New CBC strand resources uploaded for Mathematics.', 'meta' => 'Curriculum'],
        ];
    @endphp

    {{-- Heading --}}
    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Thursday · Week 6 · Term 1</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[32px]">Mr. Kiprop, ready to teach?</h1>
            <p class="mt-1 flex items-center gap-2 text-sm text-muted">
                Grade 7A class teacher · Mathematics & Integrated Science
                <x-ui.badge tone="neutral">Sample data</x-ui.badge>
            </p>
        </div>
        <div class="flex gap-2">
            <x-ui.button variant="outline" icon="chart-bar" data-soon="Gradebook">Gradebook</x-ui.button>
            <x-ui.button variant="primary" icon="clipboard-check" href="#attendance">Take attendance</x-ui.button>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-ui.stat label="Classes today" :count-to="5" icon="calendar" tone="brand" hint="2 completed" :delay="0" />
        <x-ui.stat label="Learners" :count-to="142" icon="users" tone="info" hint="across 3 classes" :delay="70" />
        <x-ui.stat label="Pending scores" :count-to="38" icon="document-text" tone="warning" delta="3" hint="assessments" :delay="140" />
        <x-ui.stat label="Registers" :count-to="3" suffix="/5" icon="clipboard-check" tone="success" hint="submitted today" :delay="210" />
    </div>

    {{-- Now teaching hero --}}
    <div class="rise mt-4 overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 via-brand-700 to-brand-900 p-5 text-white shadow-pop sm:p-6" style="--d:120ms">
        <div class="flex flex-wrap items-center gap-4">
            <div class="min-w-0 flex-1">
                <p class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-[11px] font-black uppercase tracking-wider">
                    <span class="pulse-dot h-2 w-2 rounded-full bg-emerald-300"></span> Period 3 · Now
                </p>
                <h2 class="mt-2.5 text-xl font-black sm:text-2xl">Mathematics · Grade 8B</h2>
                <p class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm font-semibold text-white/80">
                    <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="h-4 w-4" /> 09:40 – 10:20</span>
                    <span class="inline-flex items-center gap-1.5"><x-icon name="map-pin" class="h-4 w-4" /> Room 8B</span>
                    <span class="inline-flex items-center gap-1.5"><x-icon name="users" class="h-4 w-4" /> 38 learners</span>
                </p>
            </div>
            <div class="flex w-full flex-col gap-2 sm:w-auto">
                <x-ui.button variant="white" size="lg" icon="clipboard-check" data-soon="Grade 8B attendance">Take register</x-ui.button>
                <x-ui.button variant="dark" size="sm" icon="book-open" data-soon="Lesson notes" class="!bg-white/10 !text-white hover:!bg-white/20">Open lesson notes</x-ui.button>
            </div>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <div class="space-y-4 xl:col-span-2">

            {{-- Live attendance --}}
            <div id="attendance" class="rise scroll-mt-24" style="--d:160ms">
                <livewire:attendance-quick-take />
            </div>

            {{-- Timetable --}}
            <x-ui.card class="rise cv-auto" style="--d:200ms">
                <x-ui.section-title title="Today’s timetable" subtitle="Thursday · 8 periods incl. breaks">
                    <x-ui.button variant="ghost" size="sm" icon-right="calendar" data-soon="Full timetable">Week</x-ui.button>
                </x-ui.section-title>
                <ol class="space-y-1.5">
                    @foreach ($periods as $row)
                        @php
                            $isBreak = $row['status'] === 'break';
                            $isNow = $row['status'] === 'now';
                        @endphp
                        <li class="flex items-center gap-3 rounded-2xl border px-3 py-2.5 transition {{ $isNow ? 'border-brand-400 bg-brand-50/70 dark:border-brand-500/40 dark:bg-brand-500/10' : 'border-line bg-surface2/40' }} {{ $row['status'] === 'done' ? 'opacity-60' : '' }}">
                            <div class="w-12 shrink-0 text-center">
                                <p class="text-[13px] font-black tnum text-ink">{{ $row['time'] }}</p>
                                <p class="text-[10px] font-bold text-faint">{{ $row['end'] }}</p>
                            </div>
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl text-xs font-black {{ $isBreak ? 'bg-surface2 text-faint' : ($isNow ? 'bg-brand-700 text-white' : 'bg-brand-500/10 text-brand-700 dark:text-brand-300') }}">
                                {{ $row['p'] }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $row['subject'] }}</p>
                                @if ($row['cls'])
                                    <p class="truncate text-[11.5px] font-semibold text-muted">{{ $row['cls'] }} · {{ $row['room'] }}</p>
                                @else
                                    <p class="truncate text-[11.5px] font-semibold text-faint">{{ $row['room'] }}</p>
                                @endif
                            </div>
                            @if ($isNow)
                                <x-ui.badge tone="brand" dot>Now</x-ui.badge>
                            @elseif ($row['status'] === 'done')
                                <x-icon name="check-circle" class="h-5 w-5 shrink-0 text-emerald-500" />
                            @endif
                        </li>
                    @endforeach
                </ol>
            </x-ui.card>

            {{-- Gradebook progress --}}
            <x-ui.card class="rise" style="--d:240ms">
                <x-ui.section-title title="Gradebook" subtitle="Assessments awaiting scores">
                    <x-ui.button variant="ghost" size="sm" icon-right="arrow-right" data-soon="Open gradebook">Open</x-ui.button>
                </x-ui.section-title>
                <ul class="space-y-3">
                    @foreach ($grading as $g)
                        <li class="rounded-2xl border border-line p-3.5 transition hover:border-brand-300">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $g['title'] }}</p>
                                    <p class="truncate text-[11.5px] font-semibold text-muted">{{ $g['cls'] }}</p>
                                </div>
                                <x-ui.badge :tone="$g['tone']">{{ $g['due'] }}</x-ui.badge>
                            </div>
                            <div class="mt-2.5 flex items-center gap-3">
                                <x-ui.progress :value="$g['total'] ? ($g['done'] / $g['total']) * 100 : 0" :tone="$g['tone'] === 'danger' ? 'danger' : ($g['tone'] === 'warning' ? 'warning' : ($g['tone'] === 'success' ? 'success' : 'brand'))" size="sm" class="flex-1" />
                                <span class="shrink-0 text-[11px] font-black tnum text-muted">{{ $g['done'] }}/{{ $g['total'] }}</span>
                                <x-ui.button size="xs" variant="outline" data-soon="Enter scores">Scores</x-ui.button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        </div>

        {{-- Right column --}}
        <div class="space-y-4">
            {{-- My classes --}}
            <x-ui.card class="rise" style="--d:180ms">
                <x-ui.section-title title="My classes" subtitle="This academic year" />
                <div class="space-y-2.5">
                    @foreach ($classes as $c)
                        <button type="button" data-soon="{{ $c['name'] }} class book" class="w-full rounded-2xl border border-line p-3.5 text-left transition press hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-soft">
                            <div class="flex items-center gap-3">
                                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-{{ $c['tone'] === 'brand' ? 'brand' : $c['tone'] }}-500/10 text-base font-black text-{{ $c['tone'] === 'brand' ? 'brand' : $c['tone'] }}-700 dark:text-{{ $c['tone'] === 'brand' ? 'brand' : $c['tone'] }}-300">{{ $c['name'] }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[14px] font-black text-ink">{{ $c['name'] }}</p>
                                    <p class="truncate text-[11px] font-semibold text-muted">{{ $c['role'] }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-base font-black tnum text-ink">{{ $c['mean'] }}</p>
                                    <p class="text-[10px] font-bold text-faint">mean</p>
                                </div>
                            </div>
                            <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                                <div class="rounded-xl bg-surface2/70 py-1.5"><p class="text-[13px] font-black tnum text-ink">{{ $c['learners'] }}</p><p class="text-[9.5px] font-bold uppercase text-faint">Learners</p></div>
                                <div class="rounded-xl bg-surface2/70 py-1.5"><p class="text-[13px] font-black tnum text-emerald-600 dark:text-emerald-400">{{ $c['att'] }}%</p><p class="text-[9.5px] font-bold uppercase text-faint">Attend.</p></div>
                                <div class="rounded-xl bg-surface2/70 py-1.5"><p class="text-[13px] font-black tnum text-amber-600 dark:text-amber-400">{{ $c['pending'] }}</p><p class="text-[9.5px] font-bold uppercase text-faint">Pending</p></div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </x-ui.card>

            {{-- CBC performance --}}
            <x-ui.card class="rise" style="--d:240ms">
                <x-ui.section-title title="Grade 7A · CBC levels" subtitle="Current assessment set" />
                <div class="flex items-center gap-4">
                    <x-ui.chart.donut :segments="$cbc" :size="132" center-value="42" center-label="Learners" />
                    <ul class="flex-1 space-y-2">
                        @foreach ($cbc as $c)
                            <li class="flex items-center gap-2 text-xs">
                                <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $c['color'] }}"></span>
                                <span class="flex-1 font-black text-ink">{{ $c['label'] }}</span>
                                <span class="font-black tnum text-muted">{{ $c['value'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </x-ui.card>

            {{-- Notes --}}
            <x-ui.card class="rise" style="--d:300ms">
                <x-ui.section-title title="Staff notices" />
                <ul class="space-y-3">
                    @foreach ($notes as $n)
                        <li class="flex gap-3">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-sky-500 ring-4 ring-sky-500/15"></span>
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
