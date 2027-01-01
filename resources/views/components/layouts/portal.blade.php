@props(['role' => 'admin'])
@php
    $meta = config('ui.roles.' . $role);
    abort_if(! $meta, 404, 'Unknown role portal.');
    $user = $meta['user'];

    // Prefer the authenticated identity (name/role) over the demo config.
    if (auth()->check()) {
        $authUser = auth()->user();
        $parts = preg_split('/\s+/', trim($authUser->name)) ?: [];
        $user['name'] = $authUser->name;
        $user['initial'] = strtoupper(mb_substr($parts[0] ?? 'U', 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : ''));
        $user['role'] = ucfirst($authUser->role ?? $role);
    }
@endphp

<x-layouts.app :title="$meta['label'] . ' Dashboard'">
    <div class="min-h-dvh lg:grid lg:grid-cols-[280px_minmax(0,1fr)]">

        {{-- ============ Desktop sidebar ============ --}}
        <aside class="sticky top-0 hidden h-dvh flex-col border-r border-line bg-surface lg:flex">
            <div class="px-4 pb-3 pt-5">
                <a href="{{ route('home') }}" class="mb-4 flex items-center gap-2.5 px-1 press">
                    <x-ui.brand-mark size="md" />
                    <span class="leading-tight">
                        <span class="block text-[15px] font-black tracking-tight text-ink">Benedicta</span>
                        <span class="block text-[10px] font-black uppercase tracking-[0.18em] text-brand-700 dark:text-brand-300">School OS</span>
                    </span>
                </a>
                <x-ui.school-switcher />
            </div>

            <nav class="thin-scroll flex-1 space-y-1 overflow-y-auto px-3 py-2" aria-label="Primary">
                @foreach ($meta['nav'] as $item)
                    @php
                        $routeName = $item['route'] ?? null;
                        $href = ($routeName && \Illuminate\Support\Facades\Route::has($routeName)) ? route($routeName) : null;
                        $active = $routeName ? request()->routeIs($routeName) : false;
                    @endphp
                    <x-ui.nav-item :label="$item['label']" :icon="$item['icon']" :href="$href" :active="$active" :badge="$item['badge'] ?? null" />
                @endforeach
            </nav>

            <div class="border-t border-line p-3">
                <div class="flex items-center gap-2.5 rounded-2xl p-1.5">
                    <x-ui.avatar :name="$user['name']" :initial="$user['initial']" :tone="$user['tone']" size="md" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[13px] font-extrabold text-ink">{{ $user['name'] }}</p>
                        <p class="truncate text-[11px] font-semibold text-muted">{{ $user['role'] }}</p>
                    </div>
                    <button type="button" data-theme-toggle class="grid h-10 w-10 shrink-0 place-items-center rounded-xl text-muted transition press hover:bg-surface2 hover:text-ink" aria-label="Toggle dark mode">
                        <x-icon name="moon" class="h-5 w-5 dark:hidden" />
                        <x-icon name="sun" class="hidden h-5 w-5 dark:block" />
                    </button>
                </div>
            </div>
        </aside>

        {{-- ============ Main column ============ --}}
        <div class="flex min-w-0 flex-col">

            {{-- Desktop top bar --}}
            <header class="glass sticky top-0 z-30 hidden h-16 items-center gap-3 border-b border-line px-6 lg:flex">
                <button type="button" data-soon="Global search"
                        class="flex h-10 w-80 max-w-[40vw] items-center gap-2 rounded-xl border border-line bg-surface2/60 px-3 text-sm font-medium text-faint transition hover:border-brand-300 hover:text-muted press">
                    <x-icon name="search" class="h-[18px] w-[18px]" />
                    <span class="flex-1 truncate text-left">Search students, invoices, reports…</span>
                    <kbd class="rounded-md border border-line bg-surface px-1.5 py-0.5 text-[9.5px] font-black tracking-wide text-muted">CTRL K</kbd>
                </button>

                <div class="ml-auto flex items-center gap-2">
                    <button type="button" data-theme-toggle class="grid h-11 w-11 place-items-center rounded-xl border border-line bg-surface text-muted transition press hover:text-ink" aria-label="Toggle dark mode">
                        <x-icon name="moon" class="h-5 w-5 dark:hidden" />
                        <x-icon name="sun" class="hidden h-5 w-5 dark:block" />
                    </button>

                    <x-ui.dropdown align="right" width="w-[22rem]">
                        <x-slot:trigger>
                            @php $__unread = auth()->check() ? \App\Models\InAppNotification::where('user_id', auth()->id())->whereNull('read_at')->count() : 0; @endphp
                            <a href="{{ route('notifications.index') }}" class="relative grid h-11 w-11 place-items-center rounded-xl border border-line bg-surface text-muted transition press hover:text-ink" aria-label="Notifications">
                                <x-icon name="bell" class="h-5 w-5" />
                                @if($__unread > 0)<span class="absolute -right-1 -top-1 grid h-5 min-w-[20px] place-items-center rounded-full bg-rose-500 px-1 text-[10px] font-black text-white ring-2 ring-surface">{{ $__unread }}</span>@endif
                            </a>
                        </x-slot:trigger>
                        <div class="flex items-center justify-between px-3 pb-1 pt-2">
                            <p class="text-xs font-black uppercase tracking-widest text-faint">Notifications</p>
                            <button type="button" data-soon="Mark all read" class="text-[11px] font-extrabold text-brand-700 dark:text-brand-300">Mark all read</button>
                        </div>
                        @foreach ([
                            ['tone' => 'danger', 'icon' => 'alert', 'title' => '3 fee invoices overdue', 'time' => '12 min ago'],
                            ['tone' => 'success', 'icon' => 'banknotes', 'title' => 'M-Pesa receipt QRT8X2 paid KSh 12,400', 'time' => '1 hr ago'],
                            ['tone' => 'info', 'icon' => 'clipboard-check', 'title' => 'Grade 7A attendance not yet submitted', 'time' => 'Today, 8:40 AM'],
                            ['tone' => 'warning', 'icon' => 'document-text', 'title' => '12 report cards awaiting approval', 'time' => 'Yesterday'],
                        ] as $n)
                            <button type="button" data-soon="Notification detail" class="flex w-full items-start gap-3 rounded-xl px-2.5 py-2.5 text-left transition hover:bg-surface2">
                                @php $noteTone = ['danger' => 'bg-rose-500/10 text-rose-600 dark:text-rose-400', 'success' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400', 'info' => 'bg-sky-500/10 text-sky-600 dark:text-sky-400', 'warning' => 'bg-amber-500/15 text-amber-700 dark:text-amber-300'][$n['tone']] ?? 'bg-brand-500/10 text-brand-700 dark:text-brand-300'; @endphp
                                <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-xl {{ $noteTone }}">
                                    <x-icon :name="$n['icon']" class="h-[18px] w-[18px]" />
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-[13px] font-bold leading-snug text-ink">{{ $n['title'] }}</span>
                                    <span class="mt-0.5 block text-[11px] font-semibold text-faint">{{ $n['time'] }}</span>
                                </span>
                            </button>
                        @endforeach
                    </x-ui.dropdown>

                    <x-ui.dropdown align="right" width="w-60">
                        <x-slot:trigger>
                            <span class="flex items-center gap-2 rounded-xl p-1 pr-2 transition press hover:bg-surface2">
                                <x-ui.avatar :name="$user['name']" :initial="$user['initial']" :tone="$user['tone']" size="sm" />
                                <x-icon name="chevron-down" class="h-4 w-4 text-faint" />
                            </span>
                        </x-slot:trigger>
                        <div class="flex items-center gap-3 border-b border-line px-2.5 pb-3 pt-2">
                            <x-ui.avatar :name="$user['name']" :initial="$user['initial']" :tone="$user['tone']" size="md" />
                            <div class="min-w-0">
                                <p class="truncate text-[13px] font-extrabold text-ink">{{ $user['name'] }}</p>
                                <p class="truncate text-[11px] font-semibold text-muted">{{ $user['role'] }}</p>
                            </div>
                        </div>
                        <div class="pt-1.5">
                            <button type="button" data-soon="My profile" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-bold text-ink transition hover:bg-surface2"><x-icon name="user" class="h-[18px] w-[18px] text-faint" /> My profile</button>
                            <button type="button" data-soon="Switch role" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-bold text-ink transition hover:bg-surface2"><x-icon name="switch" class="h-[18px] w-[18px] text-faint" /> Switch role</button>
                            <a href="{{ route('design') }}" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-bold text-ink transition hover:bg-surface2"><x-icon name="sparkles" class="h-[18px] w-[18px] text-faint" /> Design system</a>
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-[13px] font-bold text-rose-600 transition hover:bg-rose-500/10 dark:text-rose-400"><x-icon name="logout" class="h-[18px] w-[18px]" /> Sign out</button>
                            </form>
                        </div>
                    </x-ui.dropdown>
                </div>
            </header>

            {{-- Mobile top bar --}}
            <header class="glass sticky top-0 z-30 flex h-16 items-center gap-2 border-b border-line px-4 lg:hidden">
                <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2 press">
                    <x-ui.brand-mark size="sm" />
                    <span class="truncate text-[15px] font-black tracking-tight" data-school-short>Benedicta</span>
                </a>
                <span class="ml-auto flex items-center gap-1">
                    <button type="button" data-theme-toggle class="grid h-10 w-10 place-items-center rounded-xl text-muted transition press hover:bg-surface2" aria-label="Toggle dark mode">
                        <x-icon name="moon" class="h-5 w-5 dark:hidden" />
                        <x-icon name="sun" class="hidden h-5 w-5 dark:block" />
                    </button>
                    @php $__unreadM = auth()->check() ? \App\Models\InAppNotification::where('user_id', auth()->id())->whereNull('read_at')->count() : 0; @endphp
                    <a href="{{ route('notifications.index') }}" class="relative grid h-10 w-10 place-items-center rounded-xl text-muted transition press hover:bg-surface2" aria-label="Notifications">
                        <x-icon name="bell" class="h-5 w-5" />
                        @if($__unreadM > 0)<span class="absolute -right-0.5 -top-0.5 grid h-4.5 min-w-[18px] place-items-center rounded-full bg-rose-500 px-1 text-[9px] font-black text-white ring-2 ring-surface">{{ $__unreadM }}</span>@endif
                    </a>
                </span>
            </header>

            <main id="main" class="mx-auto w-full max-w-[1440px] flex-1 px-4 pb-28 pt-5 sm:px-6 lg:px-8 lg:pb-12 lg:pt-7">
                @if (session('success') || session('error'))
                    <div class="mb-4 space-y-2">
                        @if (session('success'))
                            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 7000)"
                                 class="flex items-start gap-3 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-[13.5px] font-bold leading-5 text-emerald-800 dark:text-emerald-200">
                                <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0" />
                                <span class="flex-1">{{ session('success') }}</span>
                                <button type="button" @click="show = false" class="shrink-0 rounded-lg p-1 hover:bg-emerald-500/15" aria-label="Dismiss">
                                    <x-icon name="x" class="h-4 w-4" />
                                </button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 9000)"
                                 class="flex items-start gap-3 rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-[13.5px] font-bold leading-5 text-rose-800 dark:text-rose-200">
                                <x-icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" />
                                <span class="flex-1">{{ session('error') }}</span>
                                <button type="button" @click="show = false" class="shrink-0 rounded-lg p-1 hover:bg-rose-500/15" aria-label="Dismiss">
                                    <x-icon name="x" class="h-4 w-4" />
                                </button>
                            </div>
                        @endif
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- ============ Mobile bottom navigation + all-modules sheet ============ --}}
    <div x-data="{ menu: false }">
        <nav class="fixed inset-x-0 bottom-0 z-40 lg:hidden" aria-label="Mobile">
            <div class="glass border-t border-line px-1.5 pb-[max(env(safe-area-inset-bottom),0.45rem)] pt-1.5">
                <div class="flex h-[64px] items-stretch gap-0.5">
                    @foreach (array_filter($meta['nav'], fn ($i) => ! empty($i['mobile'])) as $item)
                        @php
                            $routeName = $item['route'] ?? null;
                            $href = ($routeName && \Illuminate\Support\Facades\Route::has($routeName)) ? route($routeName) : null;
                            $active = $routeName ? request()->routeIs($routeName) : false;
                        @endphp
                        <x-ui.bottom-item :label="$item['label']" :icon="$item['icon']" :href="$href" :active="$active" :badge="$item['badge'] ?? null" />
                    @endforeach
                    <button type="button" @click="menu = true"
                            class="relative flex h-full min-w-[56px] flex-1 flex-col items-center justify-center gap-0.5 rounded-2xl text-[10px] font-extrabold text-faint transition press hover:text-muted">
                        <span class="grid h-8 w-14 place-items-center rounded-full"><x-icon name="dots" class="h-[22px] w-[22px]" /></span>
                        <span>More</span>
                    </button>
                </div>
            </div>
        </nav>

        <div x-show="menu" x-cloak class="fixed inset-0 z-[60] lg:hidden" role="dialog" aria-modal="true" aria-label="All modules">
            <div x-show="menu" x-transition.opacity.duration.200ms @click="menu = false" class="absolute inset-0 bg-slate-950/55 backdrop-blur-[2px]"></div>
            <div x-show="menu"
                 x-transition:enter="transition duration-300 ease-[cubic-bezier(.22,1,.36,1)]"
                 x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
                 x-transition:leave="transition duration-200 ease-in"
                 x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full"
                 class="thin-scroll absolute inset-x-0 bottom-0 max-h-[88dvh] overflow-y-auto rounded-t-[1.75rem] border-t border-line bg-surface p-4 pb-[max(env(safe-area-inset-bottom),1.4rem)] shadow-pop">
                <div class="mx-auto mb-3 h-1.5 w-12 rounded-full bg-line"></div>

                <div class="mb-3 flex items-center gap-3">
                    <x-ui.avatar :name="$user['name']" :initial="$user['initial']" :tone="$user['tone']" size="lg" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[15px] font-black text-ink">{{ $user['name'] }}</p>
                        <p class="truncate text-xs font-semibold text-muted">{{ $user['role'] }}</p>
                    </div>
                    <button type="button" @click="menu = false" class="grid h-10 w-10 place-items-center rounded-xl bg-surface2 text-muted press" aria-label="Close menu">
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>

                <div class="mb-3"><x-ui.school-switcher /></div>

                <div class="grid grid-cols-3 gap-1.5 sm:grid-cols-4">
                    @foreach ($meta['nav'] as $item)
                        @php
                            $routeName = $item['route'] ?? null;
                            $href = ($routeName && \Illuminate\Support\Facades\Route::has($routeName)) ? route($routeName) : null;
                        @endphp
                        @if ($href)
                            <a href="{{ $href }}" class="flex flex-col items-center gap-1.5 rounded-2xl border border-line bg-surface2/50 px-2 py-3 text-center transition press hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                                <x-icon :name="$item['icon']" class="h-6 w-6 text-brand-700 dark:text-brand-300" />
                                <span class="text-[10.5px] font-extrabold leading-tight text-ink">{{ $item['label'] }}</span>
                            </a>
                        @else
                            <button type="button" @click="menu = false" data-soon="{{ $item['label'] }}"
                                    class="flex flex-col items-center gap-1.5 rounded-2xl border border-line bg-surface2/50 px-2 py-3 text-center transition press hover:border-brand-300 hover:bg-brand-50 dark:hover:bg-brand-500/10">
                                <x-icon :name="$item['icon']" class="h-6 w-6 text-brand-700 dark:text-brand-300" />
                                <span class="text-[10.5px] font-extrabold leading-tight text-ink">{{ $item['label'] }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>

                <div class="mt-3 flex items-center gap-2">
                    <button type="button" data-theme-toggle class="flex h-12 flex-1 items-center justify-center gap-2 rounded-2xl border border-line bg-surface2 text-sm font-extrabold text-ink press">
                        <x-icon name="moon" class="h-5 w-5 dark:hidden" /><x-icon name="sun" class="hidden h-5 w-5 dark:block" />
                        Appearance
                    </button>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="flex h-12 w-full items-center justify-center gap-2 rounded-2xl bg-rose-600 text-sm font-extrabold text-white press">
                            <x-icon name="logout" class="h-5 w-5" /> Sign out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
