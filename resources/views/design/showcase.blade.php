<x-layouts.app title="Design System & Components">
    @php
        $icons = ['home','users','user','user-plus','academic-cap','book-open','clipboard-check','check-circle','chart-bar','banknotes','receipt','credit-card','chat','bell','cog','shield-check','calendar','clock','map-pin','phone','envelope','search','plus','download','printer','chevron-right','chevron-down','arrow-right','arrow-up-right','trending-up','check','x','sun','moon','sparkles','bus','heart','alert','mobile','qr','logout','switch','filter','dots','refresh','send','building','document-text','info','eye','lock'];
        $bars = [['label'=>'Mon','value'=>62],['label'=>'Tue','value'=>78],['label'=>'Wed','value'=>54],['label'=>'Thu','value'=>88],['label'=>'Fri','value'=>71],['label'=>'Sat','value'=>40]];
        $donut = [['value'=>46,'color'=>'#0d9488'],['value'=>24,'color'=>'#0ea5e9'],['value'=>18,'color'=>'#f59e0b'],['value'=>12,'color'=>'#f43f5e']];
        $swatches = [50,100,200,300,400,500,600,700,800,900,950];
        $presets = ['benedict' => 'Benedict', 'savannah' => 'Savannah', 'lake' => 'Lake', 'acacia' => 'Acacia', 'crimson' => 'Crimson'];
    @endphp

    <header class="glass sticky top-0 z-40 border-b border-line">
        <div class="mx-auto flex h-16 max-w-6xl items-center gap-3 px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 press">
                <x-ui.brand-mark size="sm" />
                <span class="text-[15px] font-black tracking-tight">Benedicta UI</span>
            </a>
            <span class="hidden rounded-full bg-brand-500/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider text-brand-700 dark:text-brand-300 sm:inline">Design system v1</span>
            <div class="ml-auto flex items-center gap-2">
                <a href="{{ route('admin') }}" class="hidden h-10 items-center rounded-xl px-3.5 text-[13px] font-extrabold text-muted transition hover:bg-surface2 hover:text-ink sm:inline-flex">Admin</a>
                <a href="{{ route('teacher') }}" class="hidden h-10 items-center rounded-xl px-3.5 text-[13px] font-extrabold text-muted transition hover:bg-surface2 hover:text-ink sm:inline-flex">Teacher</a>
                <x-ui.button href="{{ route('home') }}" variant="outline" size="sm" icon-right="arrow-right">Back to site</x-ui.button>
                <button type="button" data-theme-toggle class="grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-muted press" aria-label="Toggle theme">
                    <x-icon name="moon" class="h-5 w-5 dark:hidden" /><x-icon name="sun" class="hidden h-5 w-5 dark:block" />
                </button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-10 px-4 py-10 sm:px-6">
        {{-- Intro --}}
        <div class="rise">
            <h1 class="text-3xl font-black tracking-tight sm:text-4xl">Reusable component library</h1>
            <p class="mt-3 max-w-2xl text-[15px] leading-7 text-muted">Mobile-first, light/dark and school-branded. Every primitive below is a Blade component in <code class="rounded bg-surface2 px-1.5 py-0.5 text-[13px] font-bold text-brand-700 dark:text-brand-300">resources/views/components/ui</code> — no icon fonts or chart libraries.</p>
        </div>

        {{-- Branding / theming --}}
        <section class="rise space-y-4">
            <h2 class="text-xl font-black">Brand &amp; theming</h2>
            <x-ui.card>
                <p class="text-sm font-bold text-ink">Runtime school palette</p>
                <p class="mb-4 text-xs text-muted">Switch the active school brand — CSS variables re-theme every component instantly (persisted).</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($presets as $code => $label)
                        <button type="button" @click="BenedictUI.setSchool('{{ $code }}')" class="h-10 rounded-xl border border-line bg-surface2 px-4 text-[13px] font-extrabold text-ink press transition hover:border-brand-400 hover:text-brand-700 dark:hover:text-brand-300">{{ $label }}</button>
                    @endforeach
                </div>
                @php
                    $brandHex = [50 => '#f0fdfa', 100 => '#ccfbf1', 200 => '#99f6e4', 300 => '#5eead4', 400 => '#2dd4bf', 500 => '#14b8a6', 600 => '#0d9488', 700 => '#0f766e', 800 => '#115e59', 900 => '#134e4a', 950 => '#042f2e'];
                @endphp
                <div class="mt-6 grid grid-cols-6 gap-1.5 sm:grid-cols-11">
                    @foreach ($swatches as $s)
                        <div class="text-center">
                            <div class="h-12 rounded-xl ring-1 ring-inset ring-black/10" style="background: {{ $brandHex[$s] ?? '#0d9488' }}"></div>
                            <p class="mt-1 text-[9px] font-black tnum text-faint">{{ $s }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-line p-4">
                        <p class="text-xs font-black uppercase tracking-wide text-faint">Light surface tokens</p>
                        <div class="mt-2 flex gap-2">
                            <span class="h-10 flex-1 rounded-xl" style="background:var(--canvas)"></span>
                            <span class="h-10 flex-1 rounded-xl border border-line" style="background:var(--surface)"></span>
                            <span class="h-10 flex-1 rounded-xl" style="background:var(--surface2)"></span>
                            <span class="h-10 flex-1 rounded-xl" style="background:var(--elevated)"></span>
                        </div>
                    </div>
                    <div class="rounded-2xl border border-line p-4">
                        <p class="text-xs font-black uppercase tracking-wide text-faint">Semantic status</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <x-ui.badge tone="success" dot>Success</x-ui.badge>
                            <x-ui.badge tone="warning" dot>Warning</x-ui.badge>
                            <x-ui.badge tone="danger" dot>Danger</x-ui.badge>
                            <x-ui.badge tone="info" dot>Info</x-ui.badge>
                            <x-ui.badge tone="purple" dot>Purple</x-ui.badge>
                            <x-ui.badge tone="brand" dot>Brand</x-ui.badge>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </section>

        {{-- Buttons --}}
        <section class="space-y-4">
            <h2 class="text-xl font-black">Buttons</h2>
            <x-ui.card class="space-y-5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <x-ui.button variant="primary">Primary</x-ui.button>
                    <x-ui.button variant="brand">Brand</x-ui.button>
                    <x-ui.button variant="secondary">Secondary</x-ui.button>
                    <x-ui.button variant="outline">Outline</x-ui.button>
                    <x-ui.button variant="ghost">Ghost</x-ui.button>
                    <x-ui.button variant="success" icon="check">Success</x-ui.button>
                    <x-ui.button variant="danger" icon="x">Danger</x-ui.button>
                    <x-ui.button variant="dark">Dark</x-ui.button>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <x-ui.button size="sm">Small</x-ui.button>
                    <x-ui.button size="md">Medium</x-ui.button>
                    <x-ui.button size="lg">Large tap</x-ui.button>
                    <x-ui.button size="icon-sm" icon="search" aria-label="Search" />
                    <x-ui.button size="icon" icon="plus" aria-label="Add" />
                    <x-ui.button variant="outline" icon-right="arrow-right">With icon</x-ui.button>
                    <x-ui.button variant="primary" class="w-full sm:w-auto" block>Block (mobile)</x-ui.button>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="BenedictUI.toast('Payment receipt sent to parent via SMS.', {tone:'success'})" class="h-11 rounded-xl bg-emerald-600 px-4 text-sm font-black text-white press">Success toast</button>
                    <button type="button" @click="BenedictUI.toast('M-Pesa callback timed out. Retrying…', {tone:'danger'})" class="h-11 rounded-xl bg-rose-600 px-4 text-sm font-black text-white press">Danger toast</button>
                    <button type="button" @click="BenedictUI.toast('This module arrives in the next build slice.', {tone:'info'})" class="h-11 rounded-xl bg-sky-600 px-4 text-sm font-black text-white press">Info toast</button>
                </div>
            </x-ui.card>
        </section>

        {{-- Stats + badges + avatars --}}
        <section class="space-y-4">
            <h2 class="text-xl font-black">Stats, badges &amp; avatars</h2>
            <div class="grid grid-cols-2 gap-3 xl:grid-cols-4">
                <x-ui.stat label="Learners" :count-to="1284" icon="users" tone="brand" delta="+3.2%" :spark="[4,6,5,8,7,9,11]" />
                <x-ui.stat label="Attendance" :count-to="94.2" :decimals="1" suffix="%" icon="clipboard-check" tone="success" delta="+1.4%" />
                <x-ui.stat label="Fees" :count-to="48.6" :decimals="1" prefix="KSh " suffix="M" icon="banknotes" tone="warning" hint="Term 1" />
                <x-ui.stat label="Pending" :count-to="12" icon="document-text" tone="danger" delta="5" hint="approvals" />
            </div>
            <x-ui.card class="flex flex-wrap items-center gap-4">
                <div class="flex -space-x-3">
                    <x-ui.avatar initial="WK" tone="brand" />
                    <x-ui.avatar initial="JO" tone="warning" />
                    <x-ui.avatar initial="BK" tone="info" />
                    <x-ui.avatar initial="DM" tone="success" />
                    <x-ui.avatar initial="BM" tone="purple" />
                </div>
                <div class="flex flex-wrap gap-2">
                    <x-ui.badge tone="brand">Brand</x-ui.badge>
                    <x-ui.badge tone="success" dot>Paid</x-ui.badge>
                    <x-ui.badge tone="warning" dot>Pending</x-ui.badge>
                    <x-ui.badge tone="danger" dot>Overdue</x-ui.badge>
                    <x-ui.badge tone="info">Grade 7A</x-ui.badge>
                    <x-ui.badge tone="purple">CBC</x-ui.badge>
                    <x-ui.badge tone="neutral">Draft</x-ui.badge>
                </div>
            </x-ui.card>
        </section>

        {{-- Progress + charts --}}
        <section class="space-y-4">
            <h2 class="text-xl font-black">Progress &amp; charts</h2>
            <div class="grid gap-4 lg:grid-cols-2">
                <x-ui.card class="space-y-4">
                    <x-ui.section-title title="Progress bars" subtitle="Animated on view" />
                    <x-ui.progress :value="84" tone="success" show-label />
                    <x-ui.progress :value="62" tone="brand" show-label />
                    <x-ui.progress :value="38" tone="warning" show-label />
                    <x-ui.progress :value="12" tone="danger" show-label />
                    <x-ui.progress :value="70" tone="purple" size="sm" />
                </x-ui.card>
                <x-ui.card>
                    <x-ui.section-title title="Bar chart" subtitle="Pure CSS, no library" />
                    <x-ui.chart.bars :data="$bars" tone="brand" height="h-44" />
                </x-ui.card>
                <x-ui.card class="flex items-center gap-6">
                    <x-ui.chart.donut :segments="$donut" center-value="1,284" center-label="Learners" />
                    <div class="flex-1 space-y-2">
                        @foreach ([['EE','#0d9488'],['ME','#0ea5e9'],['AE','#f59e0b'],['BE','#f43f5e']] as [$l,$c])
                            <div class="flex items-center gap-2 text-xs font-bold"><span class="h-2.5 w-2.5 rounded-full" style="background:{{$c}}"></span>{{ $l }}</div>
                        @endforeach
                    </div>
                </x-ui.card>
                <x-ui.card>
                    <x-ui.section-title title="Sparklines" />
                    <div class="flex items-center justify-between gap-3">
                        <x-ui.chart.sparkline :points="[3,5,4,7,6,9,11,10,13]" tone="brand" class="h-12 w-28" />
                        <x-ui.chart.sparkline :points="[9,8,9,7,8,6,7,5]" tone="danger" class="h-12 w-28" />
                        <x-ui.chart.sparkline :points="[2,4,3,6,5,8,7,9]" tone="success" class="h-12 w-28" />
                    </div>
                </x-ui.card>
            </div>
        </section>

        {{-- Forms --}}
        <section class="space-y-4">
            <h2 class="text-xl font-black">Form controls</h2>
            <x-ui.card>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label" for="f1">Learner name</label>
                        <input id="f1" class="field" placeholder="e.g. Brian Mwangi">
                        <p class="field-hint">As it appears on the birth certificate.</p>
                    </div>
                    <div>
                        <label class="field-label" for="f2">Grade / class</label>
                        <select id="f2" class="field">
                            <option>Grade 7A</option><option>Grade 8B</option><option>PP2 East</option>
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="f3">Phone (M-Pesa)</label>
                        <input id="f3" class="field" placeholder="+254 7XX XXX XXX" inputmode="tel">
                    </div>
                    <div>
                        <label class="field-label" for="f4">Admission number</label>
                        <input id="f4" class="field" placeholder="2026/0142">
                        <p class="field-error">This admission number already exists.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="f5">Notes</label>
                        <textarea id="f5" class="field" placeholder="Medical, guardian or transfer notes…"></textarea>
                    </div>
                </div>
                <div class="mt-5 flex flex-wrap gap-2">
                    <x-ui.button variant="primary" icon="check">Save record</x-ui.button>
                    <x-ui.button variant="ghost">Cancel</x-ui.button>
                </div>
            </x-ui.card>
        </section>

        {{-- Skeletons --}}
        <section class="space-y-4">
            <h2 class="text-xl font-black">Skeleton loaders</h2>
            <x-ui.card x-data="{ loading: true }">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-bold text-ink">Toggle to preview loading → content</p>
                    <x-ui.button size="sm" variant="outline" icon="refresh" @click="loading = !loading">
                        <span x-text="loading ? 'Show content' : 'Show skeletons'"></span>
                    </x-ui.button>
                </div>
                <div class="mt-4">
                    <div x-show="loading" class="grid gap-3 sm:grid-cols-3">
                        <x-ui.skeleton variant="stat" />
                        <x-ui.skeleton variant="stat" />
                        <x-ui.skeleton variant="stat" />
                        <div class="space-y-2.5 sm:col-span-3">
                            <x-ui.skeleton variant="row" /><x-ui.skeleton variant="row" /><x-ui.skeleton variant="row" />
                        </div>
                    </div>
                    <div x-show="!loading" x-cloak class="grid gap-3 sm:grid-cols-3">
                        <x-ui.stat label="Students" value="1,284" icon="users" tone="brand" />
                        <x-ui.stat label="Attendance" value="94.2%" icon="clipboard-check" tone="success" />
                        <x-ui.stat label="Fees" value="KSh 48.6M" icon="banknotes" tone="warning" />
                        <x-ui.card class="sm:col-span-3"><p class="text-sm text-muted">Content loaded. Skeletons use the shimmer token and respect reduced-motion.</p></x-ui.card>
                    </div>
                </div>
            </x-ui.card>
        </section>

        {{-- Livewire --}}
        <section class="space-y-4">
            <h2 class="text-xl font-black">Livewire interaction</h2>
            <p class="text-sm text-muted">The same attendance component used on the Teacher dashboard, rendered live.</p>
            <livewire:attendance-quick-take />
        </section>

        {{-- Icons --}}
        <section class="space-y-4">
            <h2 class="text-xl font-black">Icons <span class="text-base font-bold text-faint">({{ count($icons) }})</span></h2>
            <x-ui.card>
                <div class="grid grid-cols-4 gap-2 sm:grid-cols-6 lg:grid-cols-8">
                    @foreach ($icons as $name)
                        <div class="flex flex-col items-center gap-1.5 rounded-xl border border-line p-2.5 transition hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10" title="{{ $name }}">
                            <x-icon :name="$name" class="h-5 w-5 text-brand-700 dark:text-brand-300" />
                            <span class="w-full truncate text-center text-[9px] font-bold text-faint">{{ $name }}</span>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        </section>

        <footer class="flex flex-col items-center justify-between gap-3 border-t border-line pt-8 text-center sm:flex-row sm:text-left">
            <p class="text-[12px] font-semibold text-faint">Benedicta design system · Blade + Tailwind 4 · Demo only</p>
            <div class="flex gap-2">
                <x-ui.button href="{{ route('admin') }}" size="sm" variant="outline">Admin</x-ui.button>
                <x-ui.button href="{{ route('parent') }}" size="sm" variant="outline">Parent</x-ui.button>
                <x-ui.button href="{{ route('home') }}" size="sm" variant="primary">Home</x-ui.button>
            </div>
        </footer>
    </main>
</x-layouts.app>
