<x-layouts.app title="Modern School Management for Kenyan CBC/CBE Schools">
    @php
        $roles = [
            ['key' => 'admin', 'title' => 'School Admin', 'icon' => 'shield-check', 'href' => route('admin'), 'iconClass' => 'bg-brand-500/10 text-brand-700 dark:text-brand-300', 'desc' => 'Admissions, academics, staff, communications, reports and the audit trail.', 'points' => ['Whole-school overview', 'Approvals & audit', 'Reports & exports']],
            ['key' => 'bursar', 'title' => 'Bursar', 'icon' => 'banknotes', 'href' => route('bursar'), 'iconClass' => 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300', 'desc' => 'Fee structures, bulk invoices, receipts, expenses and M-Pesa reconciliation.', 'points' => ['M-Pesa STK & C2B', 'Bulk billing', 'Arrears reminders']],
            ['key' => 'teacher', 'title' => 'Teacher', 'icon' => 'academic-cap', 'href' => route('teacher'), 'iconClass' => 'bg-sky-500/10 text-sky-700 dark:text-sky-300', 'desc' => 'Three-tap attendance, CBC gradebook, rubrics, timetable and report cards.', 'points' => ['Quick register', 'CBC levels', 'Report cards']],
            ['key' => 'parent', 'title' => 'Parent', 'icon' => 'users', 'href' => route('parent'), 'iconClass' => 'bg-violet-500/10 text-violet-700 dark:text-violet-300', 'desc' => 'Children’s progress, fee balances, receipts, reports and teacher messaging.', 'points' => ['Pay fees in-app', 'View reports', 'Instant alerts']],
            ['key' => 'student', 'title' => 'Student · G7+', 'icon' => 'sparkles', 'href' => route('student'), 'iconClass' => 'bg-amber-500/15 text-amber-700 dark:text-amber-300', 'desc' => 'A focused space for timetable, results, assignments, clubs and notices.', 'points' => ['My timetable', 'Results & levels', 'Assignments']],
        ];
        $features = [
            ['icon' => 'building', 'title' => 'Multi-school, strictly separated', 'body' => 'Shared cloud with school_id isolation, composite foreign keys, tenant policies and automated cross-school tests.'],
            ['icon' => 'academic-cap', 'title' => 'CBC / CBE from PP1 to Senior', 'body' => 'Grades, streams, pathways, strands and EE/ME/AE/BE rubrics — plus report cards and progression.'],
            ['icon' => 'banknotes', 'title' => 'Fees & M-Pesa built in', 'body' => 'Fee structures, invoices, receipts, credit notes, bursaries, expenses and STK/C2B reconciliation.'],
            ['icon' => 'mobile', 'title' => 'Installable PWA', 'body' => 'Add to home screen, app-shell caching, push alerts and an offline attendance queue (next phase).'],
            ['icon' => 'trending-up', 'title' => 'Fast on cheap Android & 3G', 'body' => 'System fonts, tiny SVG charts, skeleton loaders, large tap targets and motion that respects reduced-motion.'],
            ['icon' => 'lock', 'title' => 'Role-based & audited', 'body' => 'Admin, bursar, teacher, parent and student scopes with a full activity trail and least-privilege policies.'],
        ];
    @endphp

    <div class="relative min-h-dvh overflow-x-clip">
        {{-- Ambient background --}}
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            <div class="absolute -top-32 left-1/2 h-[34rem] w-[34rem] -translate-x-1/2 rounded-full bg-brand-400/20 blur-3xl dark:bg-brand-600/15"></div>
            <div class="absolute right-[-10rem] top-40 h-96 w-96 rounded-full bg-amber-300/20 blur-3xl dark:bg-amber-500/10"></div>
            <div class="absolute left-[-8rem] top-[36rem] h-96 w-96 rounded-full bg-sky-300/20 blur-3xl dark:bg-sky-600/10"></div>
        </div>

        {{-- Nav --}}
        <header class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 press">
                <x-ui.brand-mark size="md" />
                <span class="leading-tight">
                    <span class="block text-[16px] font-black tracking-tight">Benedicta</span>
                    <span class="block text-[9.5px] font-black uppercase tracking-[0.22em] text-brand-700 dark:text-brand-300">School OS · CBC/CBE</span>
                </span>
            </a>
            <nav class="ml-auto hidden items-center gap-1 md:flex">
                <a href="#roles" class="rounded-xl px-3.5 py-2 text-sm font-bold text-muted transition hover:bg-surface2 hover:text-ink">Dashboards</a>
                <a href="#features" class="rounded-xl px-3.5 py-2 text-sm font-bold text-muted transition hover:bg-surface2 hover:text-ink">Features</a>
                <a href="{{ route('design') }}" class="rounded-xl px-3.5 py-2 text-sm font-bold text-muted transition hover:bg-surface2 hover:text-ink">Design system</a>
            </nav>
            <button type="button" data-theme-toggle class="ml-auto grid h-11 w-11 place-items-center rounded-xl border border-line bg-surface text-muted press md:ml-2" aria-label="Toggle dark mode">
                <x-icon name="moon" class="h-5 w-5 dark:hidden" />
                <x-icon name="sun" class="hidden h-5 w-5 dark:block" />
            </button>
            <x-ui.button href="#roles" variant="primary" size="md" class="hidden sm:inline-flex">Explore</x-ui.button>
        </header>

        <main id="main">
            {{-- Hero --}}
            <section class="mx-auto grid max-w-7xl items-center gap-12 px-4 pb-16 pt-8 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:pb-24 lg:pt-14">
                <div class="rise">
                    <span class="inline-flex items-center gap-2 rounded-full border border-line bg-surface/80 px-3.5 py-1.5 text-[11.5px] font-extrabold text-brand-700 shadow-soft dark:text-brand-300">
                        <span class="pulse-dot h-2 w-2 rounded-full bg-brand-500"></span>
                        PP1 → Senior School · Multi-school · PWA
                    </span>
                    <h1 class="mt-5 text-[40px] font-black leading-[1.04] tracking-tight sm:text-6xl">
                        The school OS built for
                        <span class="bg-gradient-to-r from-brand-600 via-brand-500 to-emerald-500 bg-clip-text text-transparent">Kenyan CBC schools</span>
                    </h1>
                    <p class="mt-5 max-w-xl text-[15.5px] leading-7 text-muted sm:text-lg">
                        Benedicta unifies admissions, attendance, CBC grading, fees & M-Pesa, timetables,
                        report cards and parent communication — in one fast, beautiful, offline-friendly app
                        that flies on cheap Android phones and slow data.
                    </p>
                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <x-ui.button href="#roles" variant="primary" size="lg" icon-right="arrow-right">Explore 5 dashboards</x-ui.button>
                        <x-ui.button href="{{ route('design') }}" variant="outline" size="lg" icon="sparkles">View components</x-ui.button>
                    </div>
                    <dl class="mt-10 grid max-w-lg grid-cols-3 gap-4">
                        @foreach ([['1,284', 'Learners'], ['99.9%', 'Target uptime'], ['<1s', 'First paint']] as [$v, $l])
                            <div>
                                <dt class="text-2xl font-black tracking-tight text-ink sm:text-3xl tnum">{{ $v }}</dt>
                                <dd class="mt-0.5 text-[11px] font-bold uppercase tracking-wide text-faint">{{ $l }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                {{-- Product mock --}}
                <div class="rise relative mx-auto w-full max-w-md lg:max-w-none" style="--d:150ms">
                    <div class="relative rounded-[2rem] border border-line bg-surface p-4 shadow-pop sm:p-5">
                        <div class="flex items-center gap-2 border-b border-line pb-3">
                            <span class="h-3 w-3 rounded-full bg-rose-400"></span>
                            <span class="h-3 w-3 rounded-full bg-amber-400"></span>
                            <span class="h-3 w-3 rounded-full bg-emerald-400"></span>
                            <span class="ml-2 rounded-lg bg-surface2 px-2.5 py-1 text-[10px] font-black text-muted">benedicta.sc.ke/admin</span>
                        </div>
                        <div class="space-y-3 pt-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-[11px] font-black uppercase tracking-wider text-faint">Today · Attendance</p>
                                    <p class="text-lg font-black text-ink">Grade 7A</p>
                                </div>
                                <x-ui.chart.donut :segments="[['value'=>40,'color'=>'#10b981'],['value'=>1,'color'=>'#f59e0b'],['value'=>1,'color'=>'#f43f5e']]" :size="72" :thickness="9" center-value="96%" center-label="" />
                            </div>
                            <div class="space-y-2">
                                @foreach ([['Brian M.', 'Present', 'success'], ['Aisha N.', 'Present', 'success'], ['Kevin O.', 'Late', 'warning'], ['Grace W.', 'Present', 'success']] as [$n, $s, $t])
                                    <div class="flex items-center gap-2.5 rounded-xl bg-surface2/70 px-2.5 py-2">
                                        <x-ui.avatar :initial="substr($n,0,1)" size="xs" :tone="$t === 'success' ? 'success' : 'warning'" />
                                        <span class="flex-1 text-[12px] font-bold text-ink">{{ $n }}</span>
                                        <x-ui.badge :tone="$t">{{ $s }}</x-ui.badge>
                                    </div>
                                @endforeach
                            </div>
                            <div class="grid grid-cols-3 gap-2 pt-1">
                                <div class="rounded-xl bg-brand-500/10 p-2.5 text-center"><p class="text-sm font-black text-brand-700 dark:text-brand-300 tnum">1,284</p><p class="text-[9px] font-bold uppercase text-faint">Students</p></div>
                                <div class="rounded-xl bg-emerald-500/10 p-2.5 text-center"><p class="text-sm font-black text-emerald-700 dark:text-emerald-300 tnum">72%</p><p class="text-[9px] font-bold uppercase text-faint">Fees</p></div>
                                <div class="rounded-xl bg-sky-500/10 p-2.5 text-center"><p class="text-sm font-black text-sky-700 dark:text-sky-300 tnum">94%</p><p class="text-[9px] font-bold uppercase text-faint">Attend.</p></div>
                            </div>
                        </div>
                    </div>

                    {{-- Floating receipt --}}
                    <div class="animate-float absolute -left-4 bottom-16 hidden w-44 rounded-2xl border border-line bg-elevated p-3 shadow-pop sm:block">
                        <div class="flex items-center gap-2">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400"><x-icon name="banknotes" class="h-5 w-5" /></span>
                            <div>
                                <p class="text-[11px] font-black text-ink">M-Pesa received</p>
                                <p class="text-[10px] font-bold text-muted tnum">KSh 12,400 · QRT8X</p>
                            </div>
                        </div>
                    </div>
                    {{-- Floating report --}}
                    <div class="animate-float absolute -right-3 -top-5 hidden w-40 rounded-2xl border border-line bg-elevated p-3 shadow-pop sm:block" style="animation-delay:1.4s">
                        <div class="flex items-center gap-2">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-500/10 text-brand-700 dark:text-brand-300"><x-icon name="document-text" class="h-5 w-5" /></span>
                            <div>
                                <p class="text-[11px] font-black text-ink">Report card</p>
                                <p class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400">Published · Grade 7A</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Roles --}}
            <section id="roles" class="mx-auto max-w-7xl scroll-mt-20 px-4 py-14 sm:px-6">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-black tracking-tight sm:text-4xl">Five role-ready dashboards</h2>
                    <p class="mt-3 text-[15px] leading-7 text-muted">Each role gets a focused, mobile-first home with the right data scope. These are live, clickable samples running on demo data.</p>
                </div>
                <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                    @foreach ($roles as $i => $r)
                        <a href="{{ $r['href'] }}" class="rise group flex flex-col rounded-3xl border border-line bg-surface p-5 shadow-soft transition duration-200 hover:-translate-y-1.5 hover:border-brand-300 hover:shadow-pop" style="--d:{{ $i * 70 }}ms">
                            <span class="grid h-12 w-12 place-items-center rounded-2xl {{ $r['iconClass'] }} transition group-hover:scale-110">
                                <x-icon :name="$r['icon']" class="h-6 w-6" />
                            </span>
                            <h3 class="mt-4 text-[16px] font-black text-ink">{{ $r['title'] }}</h3>
                            <p class="mt-1.5 flex-1 text-[12.5px] leading-5 text-muted">{{ $r['desc'] }}</p>
                            <ul class="mt-3 space-y-1.5">
                                @foreach ($r['points'] as $p)
                                    <li class="flex items-center gap-1.5 text-[11.5px] font-bold text-ink/80">
                                        <x-icon name="check" class="h-3.5 w-3.5 text-emerald-500" /> {{ $p }}
                                    </li>
                                @endforeach
                            </ul>
                            <span class="mt-4 inline-flex items-center gap-1.5 text-[13px] font-black text-brand-700 dark:text-brand-300">
                                Open dashboard
                                <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>

            {{-- Features --}}
            <section id="features" class="mx-auto max-w-7xl scroll-mt-20 px-4 py-14 sm:px-6">
                <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
                    <div class="lg:sticky lg:top-24">
                        <p class="text-[11px] font-black uppercase tracking-[0.22em] text-brand-700 dark:text-brand-300">Built for Kenyan schools</p>
                        <h2 class="mt-3 text-3xl font-black tracking-tight sm:text-4xl">Everything a school needs, without the bloat</h2>
                        <p class="mt-4 text-[15px] leading-7 text-muted">The architecture follows the proposed schema and permission model — strict multi-tenant separation, CBC/CBE academics, Kenyan payments and communication — delivered as a fast PWA.</p>
                        <x-ui.button href="{{ route('design') }}" variant="dark" size="lg" class="mt-6" icon="sparkles">Browse the component library</x-ui.button>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach ($features as $i => $f)
                            <x-ui.card hover class="rise" style="--d:{{ $i * 60 }}ms">
                                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-500/10 text-brand-700 dark:text-brand-300"><x-icon :name="$f['icon']" class="h-6 w-6" /></span>
                                <h3 class="mt-3.5 text-[15.5px] font-black text-ink">{{ $f['title'] }}</h3>
                                <p class="mt-1.5 text-[12.5px] leading-5.5 text-muted">{{ $f['body'] }}</p>
                            </x-ui.card>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Performance strip --}}
            <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6">
                <div class="overflow-hidden rounded-[2rem] border border-line bg-surface shadow-soft">
                    <div class="grid gap-6 p-7 sm:p-10 lg:grid-cols-[1.2fr_1fr] lg:items-center">
                        <div>
                            <h2 class="text-2xl font-black tracking-tight sm:text-3xl">Designed for cheap Android phones &amp; slow data</h2>
                            <p class="mt-3 text-[14.5px] leading-7 text-muted">Mobile-first layouts, 44px+ touch targets, skeleton loaders, optimistic micro-interactions and zero heavy chart/icon libraries. The interface stays responsive even on 3G and low-end devices.</p>
                            <div class="mt-5 flex flex-wrap gap-2">
                                @foreach (['System fonts', 'Inline SVG icons', 'CSS/SVG charts', 'Skeleton screens', 'Reduced-motion', 'Safe-area aware', 'Touch-first'] as $tag)
                                    <span class="rounded-full border border-line bg-surface2/70 px-3 py-1.5 text-[11.5px] font-extrabold text-ink">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-brand-700 p-5 text-white"><p class="text-3xl font-black tnum">5</p><p class="mt-1 text-xs font-bold text-white/75">Role dashboards</p></div>
                            <div class="rounded-2xl bg-surface2 p-5"><p class="text-3xl font-black tnum text-ink">30+</p><p class="mt-1 text-xs font-bold text-muted">Reusable components</p></div>
                            <div class="rounded-2xl bg-surface2 p-5"><p class="text-3xl font-black tnum text-ink">4</p><p class="mt-1 text-xs font-bold text-muted">School brand themes</p></div>
                            <div class="rounded-2xl bg-emerald-600 p-5 text-white"><p class="text-3xl font-black tnum">A+</p><p class="mt-1 text-xs font-bold text-white/80">Mobile-first UX</p></div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- CTA --}}
            <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6">
                <div class="relative overflow-hidden rounded-[2.2rem] bg-gradient-to-br from-brand-700 via-brand-800 to-brand-950 px-6 py-14 text-center text-white shadow-pop sm:px-12">
                    <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-20 -left-10 h-64 w-64 rounded-full bg-emerald-400/20 blur-3xl"></div>
                    <h2 class="relative text-3xl font-black tracking-tight sm:text-4xl">Ready to see your school in it?</h2>
                    <p class="relative mx-auto mt-3 max-w-xl text-[15px] leading-7 text-white/80">Start with the role closest to your work, then open the component library to review the design system.</p>
                    <div class="relative mt-7 flex flex-wrap justify-center gap-3">
                        <x-ui.button href="{{ route('admin') }}" variant="white" size="lg" icon-right="arrow-right">Open Admin dashboard</x-ui.button>
                        <x-ui.button href="{{ route('design') }}" size="lg" class="!bg-white/10 !text-white ring-1 ring-white/30 hover:!bg-white/20">Design system</x-ui.button>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-line bg-surface">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 text-center sm:flex-row sm:px-6 sm:text-left">
                <div class="flex items-center gap-2.5">
                    <x-ui.brand-mark size="sm" />
                    <div>
                        <p class="text-[13px] font-black text-ink">Benedicta School OS</p>
                        <p class="text-[11px] font-semibold text-muted">Prototype UI · Laravel 12 · Livewire 3 · Tailwind 4 · PWA</p>
                    </div>
                </div>
                <p class="text-[11.5px] font-semibold text-faint">© 2026 Benedicta · Designed for Kenyan CBC/CBE schools · Demo data only</p>
            </div>
        </footer>
    </div>
</x-layouts.app>
