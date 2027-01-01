<x-layouts.portal role="student">
    @php
        $dayNames = __('portal.days');
        $levelTone = ['EE' => 'success', 'ME' => 'info', 'AE' => 'warning', 'BE' => 'danger'];
        $today = now()->format('N'); // 1=Mon
    @endphp

    <div class="rise mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">{{ __('portal.student.portal') }}</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[28px]">Hi, {{ $student->first_name }}! 🎒</h1>
            <p class="mt-1 text-sm text-muted">{{ $student->currentClass?->name ?? 'No class' }} · {{ __('portal.student.subtitle') }}</p>
        </div>
        <a href="{{ route('locale', app()->getLocale() === 'sw' ? 'en' : 'sw') }}" class="inline-flex h-10 items-center gap-2 rounded-xl border border-line bg-surface px-4 text-[13px] font-black text-ink press">
            <x-icon name="switch" class="h-4 w-4" /> {{ app()->getLocale() === 'sw' ? 'English' : 'Kiswahili' }}
        </a>
    </div>

    {{-- Privacy note --}}
    <div class="rise mb-4 flex items-start gap-2.5 rounded-2xl border border-brand-500/25 bg-brand-500/10 px-4 py-3 text-[12.5px] font-bold leading-5 text-brand-800 dark:text-brand-200" style="--d:40ms">
        <x-icon name="shield-check" class="mt-0.5 h-5 w-5 shrink-0" />
        {{ __('portal.student.private_note') }}
    </div>

    {{-- Top stats --}}
    <div class="mb-4 grid grid-cols-3 gap-3">
        <x-ui.card class="!p-3.5 text-center"><p class="text-2xl font-black tnum text-emerald-600 dark:text-emerald-400">{{ $attPct }}%</p><p class="mt-0.5 text-[10px] font-black uppercase tracking-wide text-faint">{{ __('portal.student.attendance') }}</p></x-ui.card>
        <x-ui.card class="!p-3.5 text-center"><p class="text-2xl font-black tnum text-brand-700 dark:text-brand-300">{{ $reportCard?->mean_score ? rtrim(rtrim(number_format($reportCard->mean_score,1),'0'),'.') : '—' }}</p><p class="mt-0.5 text-[10px] font-black uppercase tracking-wide text-faint">Mean %</p></x-ui.card>
        <x-ui.card class="!p-3.5 text-center"><p class="text-2xl font-black tnum text-violet-600 dark:text-violet-400">{{ collect($earnedBadges)->where('earned', true)->count() }}</p><p class="mt-0.5 text-[10px] font-black uppercase tracking-wide text-faint">Badges</p></x-ui.card>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            {{-- Timetable --}}
            <x-ui.card class="rise" style="--d:80ms">
                <h2 class="mb-3 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="calendar" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> {{ __('portal.student.timetable') }}</h2>
                @if ($timetable->isEmpty())
                    <p class="py-6 text-center text-[13px] font-bold text-muted">{{ __('portal.student.no_timetable') }}</p>
                @else
                    <div class="space-y-3">
                        @foreach ($timetable as $day => $entries)
                            <div class="rounded-2xl border border-line p-3 {{ (string) $day === $today ? 'ring-2 ring-brand-500/25' : '' }}">
                                <p class="mb-2 flex items-center gap-2 text-[12px] font-black uppercase tracking-wide text-brand-700 dark:text-brand-300">
                                    {{ $dayNames[$day] ?? 'Day '.$day }}
                                    @if ((string) $day === $today)<span class="rounded-full bg-brand-600 px-2 py-0.5 text-[9px] text-white">TODAY</span>@endif
                                </p>
                                <ul class="space-y-1.5">
                                    @foreach ($entries as $e)
                                        <li class="flex items-center gap-3 rounded-xl bg-surface2/60 px-3 py-2">
                                            <span class="w-24 shrink-0 text-[11.5px] font-black tnum text-muted">{{ $e->start_time }}–{{ $e->end_time }}</span>
                                            <span class="min-w-0 flex-1 truncate text-[13px] font-extrabold text-ink">{{ $e->subject?->name ?? ucfirst($e->type) }}</span>
                                            @if ($e->room)<span class="shrink-0 text-[11px] font-bold text-faint">{{ $e->room }}</span>@endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>

            {{-- Homework --}}
            <x-ui.card class="rise" style="--d:140ms">
                <h2 class="mb-3 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="book-open" class="h-5 w-5 text-amber-500" /> {{ __('portal.student.homework') }}</h2>
                <div class="space-y-2">
                    @forelse ($homework as $hw)
                        <div class="flex items-start gap-3 rounded-2xl border border-line p-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-amber-500/15 text-amber-600 dark:text-amber-400"><x-icon name="book-open" class="h-5 w-5" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $hw->title }}</p>
                                <p class="truncate text-[11.5px] font-semibold text-muted">{{ $hw->subject?->name }}@if($hw->instructions) · {{ \Illuminate\Support\Str::limit($hw->instructions, 70) }}@endif</p>
                            </div>
                            @if ($hw->due_date)
                                <span class="shrink-0 rounded-full bg-amber-500/15 px-2.5 py-1 text-[10.5px] font-black text-amber-700 dark:text-amber-300">{{ __('portal.student.due') }} {{ $hw->due_date->format('d M') }}</span>
                            @endif
                        </div>
                    @empty
                        <p class="py-5 text-center text-[13px] font-bold text-muted">{{ __('portal.student.no_homework') }}</p>
                    @endforelse
                </div>
            </x-ui.card>

            {{-- Progress --}}
            <x-ui.card class="rise" style="--d:200ms">
                <div class="mb-1 flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="chart-bar" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> {{ __('portal.student.progress') }}</h2>
                    @if ($reportCard)
                        <a href="{{ route('student.report-card', $reportCard) }}" class="text-[12px] font-black text-brand-700 dark:text-brand-300">{{ __('portal.student.view_report') }} →</a>
                    @endif
                </div>
                <p class="mb-4 text-[12px] font-semibold text-muted">{{ __('portal.student.progress_subtitle') }}</p>
                @if ($progress->isNotEmpty())
                    <div class="space-y-3">
                        @foreach ($progress as $p)
                            <div>
                                <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                    <span class="font-extrabold text-ink">{{ $p['name'] }}</span>
                                    <span class="flex items-center gap-2">
                                        <span class="font-black tnum text-ink">{{ number_format((float) $p['score'], 1) }}%</span>
                                        @if ($p['level'])<x-ui.badge :tone="$levelTone[$p['level']] ?? 'neutral'">{{ $p['level'] }}</x-ui.badge>@endif
                                    </span>
                                </div>
                                <div class="h-2.5 overflow-hidden rounded-full bg-surface2">
                                    <div class="bar-grow h-full rounded-full bg-gradient-to-r from-brand-400 to-brand-700" style="width: {{ min(100, (float) $p['score']) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="py-5 text-center text-[13px] font-bold text-muted">Your progress will appear after assessments.</p>
                @endif
            </x-ui.card>
        </div>

        {{-- Badges --}}
        <div class="lg:col-span-1">
            <x-ui.card class="rise lg:sticky lg:top-20" style="--d:140ms">
                <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="sparkles" class="h-5 w-5 text-amber-500" /> {{ __('portal.student.badges') }}</h2>
                <div class="grid grid-cols-2 gap-2.5">
                    @foreach ($earnedBadges as $b)
                        <div class="flex flex-col items-center gap-1.5 rounded-2xl border p-3 text-center transition {{ $b['earned'] ? 'border-amber-400/40 bg-amber-500/10' : 'border-line bg-surface2/40 opacity-55 grayscale' }}"
                             title="{{ $b['description'] }}">
                            <span class="grid h-11 w-11 place-items-center rounded-full {{ $b['earned'] ? 'bg-gradient-to-br from-amber-400 to-amber-600 text-white shadow-soft' : 'bg-surface2 text-faint' }}">
                                <x-icon :name="$b['icon']" class="h-5 w-5" />
                            </span>
                            <p class="text-[10.5px] font-black leading-tight text-ink">{{ $b['name'] }}</p>
                            <p class="text-[9px] font-bold uppercase tracking-wide {{ $b['earned'] ? 'text-amber-700 dark:text-amber-300' : 'text-faint' }}">{{ $b['earned'] ? __('portal.student.earned') : __('portal.student.locked') }}</p>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
