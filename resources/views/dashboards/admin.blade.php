<x-layouts.portal role="admin">
    @php
        $yearEnroll = [
            ['label' => 'Jan', 'value' => 1180], ['label' => 'Feb', 'value' => 1196],
            ['label' => 'Mar', 'value' => 1210], ['label' => 'Apr', 'value' => 1224],
            ['label' => 'May', 'value' => 1231], ['label' => 'Jun', 'value' => 1238],
            ['label' => 'Jul', 'value' => 1247], ['label' => 'Aug', 'value' => 1259],
            ['label' => 'Sep', 'value' => 1268], ['label' => 'Oct', 'value' => 1276],
            ['label' => 'Nov', 'value' => 1284, 'highlight' => true],
        ];
        $termEnroll = [
            ['label' => 'W1', 'value' => 1240], ['label' => 'W2', 'value' => 1248],
            ['label' => 'W3', 'value' => 1255], ['label' => 'W4', 'value' => 1261],
            ['label' => 'W5', 'value' => 1269], ['label' => 'W6', 'value' => 1274],
            ['label' => 'W7', 'value' => 1279], ['label' => 'W8', 'value' => 1281],
            ['label' => 'W9', 'value' => 1283], ['label' => 'W10', 'value' => 1284, 'highlight' => true],
        ];
        $gradeAtt = [
            ['grade' => 'PP1', 'pct' => 97, 'tone' => 'success'],
            ['grade' => 'Grade 3', 'pct' => 95, 'tone' => 'success'],
            ['grade' => 'Grade 5', 'pct' => 94, 'tone' => 'brand'],
            ['grade' => 'Grade 7', 'pct' => 93, 'tone' => 'brand'],
            ['grade' => 'Grade 9', 'pct' => 91, 'tone' => 'warning'],
            ['grade' => 'Grade 11', 'pct' => 88, 'tone' => 'warning'],
        ];
        $cbc = [
            ['label' => 'Exceeding (EE)', 'value' => 28, 'color' => '#10b981'],
            ['label' => 'Meeting (ME)', 'value' => 46, 'color' => '#0ea5e9'],
            ['label' => 'Approaching (AE)', 'value' => 19, 'color' => '#f59e0b'],
            ['label' => 'Below (BE)', 'value' => 7, 'color' => '#f43f5e'],
        ];
        $admissions = [
            ['name' => 'Brian Mwangi', 'initial' => 'BM', 'tone' => 'info', 'grade' => 'Grade 7A', 'when' => 'Today, 8:12 AM', 'status' => 'New', 'st' => 'brand'],
            ['name' => 'Aisha Noor', 'initial' => 'AN', 'tone' => 'success', 'grade' => 'PP2 (East)', 'when' => 'Today, 9:04 AM', 'status' => 'New', 'st' => 'brand'],
            ['name' => 'Kevin Omondi', 'initial' => 'KO', 'tone' => 'warning', 'grade' => 'Grade 4B', 'when' => 'Yesterday', 'status' => 'Enrolled', 'st' => 'success'],
            ['name' => 'Grace Wanjiru', 'initial' => 'GW', 'tone' => 'brand', 'grade' => 'Grade 10 · STEM', 'when' => '2 days ago', 'status' => 'Docs pending', 'st' => 'warning'],
            ['name' => 'Samuel Kibet', 'initial' => 'SK', 'tone' => 'purple', 'grade' => 'Grade 8C', 'when' => '3 days ago', 'status' => 'Enrolled', 'st' => 'success'],
            ['name' => 'Faith Achieng', 'initial' => 'FA', 'tone' => 'danger', 'grade' => 'Grade 3A', 'when' => '4 days ago', 'status' => 'Docs pending', 'st' => 'warning'],
        ];
        $approvals = [
            ['title' => 'Fee waiver · KSh 12,000', 'meta' => 'Brian Mwangi · Grade 7A · via Bursar', 'icon' => 'banknotes', 'iconClass' => 'bg-amber-500/15 text-amber-700 dark:text-amber-300'],
            ['title' => '12 report cards to publish', 'meta' => 'Term 1 · class teachers submitted', 'icon' => 'document-text', 'iconClass' => 'bg-sky-500/10 text-sky-700 dark:text-sky-300'],
            ['title' => 'Staff leave · Mr. Kiprop (2 days)', 'meta' => '3–4 Apr · cover teacher needed', 'icon' => 'calendar', 'iconClass' => 'bg-violet-500/10 text-violet-700 dark:text-violet-300'],
        ];
        $announcements = [
            ['title' => 'Term 1 mid-term break starts Friday 3 Apr.', 'meta' => 'Today · Staff & Parents'],
            ['title' => 'Grade 6 KPSEA rehearsal on Tuesday morning.', 'meta' => 'Academics · Grades 5–6'],
            ['title' => 'M-Pesa reconciliation completed for Week 10.', 'meta' => 'Finance · Bursar'],
            ['title' => 'Parents’ consultation day set for 28 March.', 'meta' => 'Communications'],
        ];
        $quick = [
            ['label' => 'Admit learner', 'icon' => 'user-plus'],
            ['label' => 'Take attendance', 'icon' => 'clipboard-check'],
            ['label' => 'Send alert', 'icon' => 'chat'],
            ['label' => 'Bulk billing', 'icon' => 'banknotes'],
            ['label' => 'Report cards', 'icon' => 'document-text'],
            ['label' => 'Timetable', 'icon' => 'calendar'],
        ];
    @endphp

    {{-- Heading --}}
    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Term 1 · 2026 · Week 6</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[32px]">Karibu, Mrs. Wanjiku</h1>
            <p class="mt-1 flex flex-wrap items-center gap-2 text-sm text-muted">
                <span>Whole-school overview for Thu, 12 Mar 2026</span>
                <x-ui.badge tone="neutral">Sample data</x-ui.badge>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <x-ui.button variant="outline" icon="download" data-soon="Export school report">Export</x-ui.button>
            <x-ui.button href="{{ route('students.create') }}" variant="primary" icon="plus">Admit learner</x-ui.button>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-ui.stat label="Learners" :count-to="1284" icon="users" tone="brand" delta="+3.2%" hint="vs term start" :spark="[1180,1196,1210,1224,1238,1247,1259,1268,1284]" :delay="0" />
        <x-ui.stat label="Staff" :count-to="86" icon="academic-cap" tone="info" delta="+2" hint="new this term" :delay="70" />
        <x-ui.stat label="Attendance" :count-to="94.2" :decimals="1" suffix="%" icon="clipboard-check" tone="success" delta="+1.4%" hint="this week" :spark="[91,92,93,92,94,95,94]" :delay="140" />
        <x-ui.stat label="Fees collected" :count-to="48.6" :decimals="1" prefix="KSh " suffix="M" icon="banknotes" tone="warning" delta="72%" hint="of Term 1 target" :spark="[12,18,24,30,36,41,48]" :delay="210" />
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
        {{-- Left / main column --}}
        <div class="space-y-4 xl:col-span-2">

            {{-- Enrollment --}}
            <x-ui.card class="rise" style="--d:120ms">
                <div x-data="{ range: 'year' }">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-[15px] font-extrabold text-ink sm:text-lg">Enrollment trend</h3>
                            <p class="text-xs font-medium text-muted">Learners on roll across the year</p>
                        </div>
                        <div class="flex rounded-xl bg-surface2 p-1" role="tablist" aria-label="Range">
                            <button type="button" @click="range = 'term'"
                                    :class="range === 'term' ? 'bg-surface text-brand-700 shadow-soft dark:bg-elevated dark:text-brand-300' : 'text-muted hover:text-ink'"
                                    class="h-9 rounded-lg px-3.5 text-xs font-extrabold transition press">Term</button>
                            <button type="button" @click="range = 'year'"
                                    :class="range === 'year' ? 'bg-surface text-brand-700 shadow-soft dark:bg-elevated dark:text-brand-300' : 'text-muted hover:text-ink'"
                                    class="h-9 rounded-lg px-3.5 text-xs font-extrabold transition press">Year</button>
                        </div>
                    </div>
                    <div x-show="range === 'term'"><x-ui.chart.bars :data="$termEnroll" tone="brand" height="h-44" /></div>
                    <div x-show="range === 'year'" x-cloak><x-ui.chart.bars :data="$yearEnroll" tone="brand" height="h-44" /></div>
                </div>
            </x-ui.card>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                {{-- Attendance by grade --}}
                <x-ui.card class="rise" style="--d:180ms">
                    <x-ui.section-title title="Attendance by grade" subtitle="Today’s presence rate" />
                    <div class="space-y-3.5">
                        @foreach ($gradeAtt as $g)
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

                {{-- CBC distribution --}}
                <x-ui.card class="rise" style="--d:240ms">
                    <x-ui.section-title title="CBC performance" subtitle="Term mean levels">
                        <x-ui.badge tone="brand">CBE</x-ui.badge>
                    </x-ui.section-title>
                    <div class="flex flex-col items-center gap-5 sm:flex-row">
                        <x-ui.chart.donut :segments="$cbc" center-value="ME" center-label="Mean level" />
                        <ul class="w-full flex-1 space-y-2.5">
                            @foreach ($cbc as $c)
                                <li class="flex items-center gap-2.5 text-xs">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: {{ $c['color'] }}"></span>
                                    <span class="flex-1 font-bold text-ink">{{ $c['label'] }}</span>
                                    <span class="font-black tnum text-muted">{{ $c['value'] }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </x-ui.card>
            </div>

            {{-- Recent admissions --}}
            <x-ui.card :pad="false" class="rise cv-auto" style="--d:300ms">
                <div class="flex items-center justify-between gap-3 p-4 pb-2 sm:p-5 sm:pb-3">
                    <div>
                        <h3 class="text-[15px] font-extrabold text-ink sm:text-lg">Recent admissions</h3>
                        <p class="text-xs font-medium text-muted">Latest learners joined this term</p>
                    </div>
                    <x-ui.button href="{{ route('students.index') }}" variant="ghost" size="sm" icon-right="arrow-right">View all</x-ui.button>
                </div>
                <ul class="divide-y divide-line">
                    @foreach ($admissions as $a)
                        <li class="flex items-center gap-3 px-4 py-3 transition hover:bg-surface2/50 sm:px-5">
                            <x-ui.avatar :initial="$a['initial']" :tone="$a['tone']" size="md" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $a['name'] }}</p>
                                <p class="truncate text-[11.5px] font-semibold text-muted">{{ $a['grade'] }} · {{ $a['when'] }}</p>
                            </div>
                            <x-ui.badge :tone="$a['st']">{{ $a['status'] }}</x-ui.badge>
                            <x-icon name="chevron-right" class="hidden h-4 w-4 shrink-0 text-faint sm:block" />
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        </div>

        {{-- Right column --}}
        <div class="space-y-4">
            {{-- Quick actions --}}
            <x-ui.card class="rise" style="--d:160ms">
                <x-ui.section-title title="Quick actions" subtitle="Common tasks" />
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($quick as $q)
                        <button type="button" data-soon="{{ $q['label'] }}"
                                class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface2/50 p-3 text-center transition press hover:-translate-y-0.5 hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-500/10 text-brand-700 dark:text-brand-300">
                                <x-icon :name="$q['icon']" class="h-5 w-5" />
                            </span>
                            <span class="text-[10.5px] font-extrabold leading-tight text-ink">{{ $q['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </x-ui.card>

            {{-- Approvals --}}
            <x-ui.card class="rise" style="--d:220ms">
                <x-ui.section-title title="Approvals" subtitle="Waiting on you">
                    <x-ui.badge tone="danger">{{ count($approvals) }}</x-ui.badge>
                </x-ui.section-title>
                <ul class="space-y-2.5">
                    @foreach ($approvals as $ap)
                        <li class="rounded-2xl border border-line p-3 transition hover:border-brand-300">
                            <div class="flex items-start gap-2.5">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl {{ $ap['iconClass'] }}">
                                    <x-icon :name="$ap['icon']" class="h-[18px] w-[18px]" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[13px] font-extrabold leading-snug text-ink">{{ $ap['title'] }}</p>
                                    <p class="mt-0.5 text-[11px] font-semibold leading-snug text-muted">{{ $ap['meta'] }}</p>
                                </div>
                            </div>
                            <div class="mt-2.5 flex gap-2">
                                <x-ui.button variant="primary" size="xs" class="flex-1" data-soon="Approve request">Approve</x-ui.button>
                                <x-ui.button variant="outline" size="xs" class="flex-1" data-soon="Review request">Review</x-ui.button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>

            {{-- Announcements --}}
            <x-ui.card class="rise" style="--d:280ms">
                <x-ui.section-title title="Announcements" subtitle="Latest school updates">
                    <button type="button" data-soon="New announcement" class="grid h-9 w-9 place-items-center rounded-xl bg-brand-700 text-white press" aria-label="New announcement">
                        <x-icon name="plus" class="h-5 w-5" />
                    </button>
                </x-ui.section-title>
                <ul class="space-y-3.5">
                    @foreach ($announcements as $an)
                        <li class="flex gap-3">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-500 ring-4 ring-brand-500/15"></span>
                            <div class="min-w-0">
                                <p class="text-[13px] font-bold leading-snug text-ink">{{ $an['title'] }}</p>
                                <p class="mt-0.5 text-[11px] font-semibold text-faint">{{ $an['meta'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <x-ui.button variant="ghost" size="sm" block class="mt-3" icon-right="arrow-right" data-soon="All announcements">Open communications</x-ui.button>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
