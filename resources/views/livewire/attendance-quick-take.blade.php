<div class="overflow-hidden rounded-2xl border border-line bg-surface shadow-soft">
    {{-- Header --}}
    <div class="flex items-center justify-between gap-3 border-b border-line p-4 sm:p-5">
        <div class="min-w-0">
            <div class="flex items-center gap-2">
                <h3 class="truncate text-[15px] font-extrabold text-ink sm:text-lg">Quick attendance</h3>
                <x-ui.badge tone="brand" dot>{{ $className }}</x-ui.badge>
            </div>
            <p class="mt-0.5 text-xs font-medium text-muted">Today · Thu 12 Mar 2026 · 8 sample learners</p>
        </div>
        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-500/10 text-brand-700 dark:text-brand-300">
            <x-icon name="clipboard-check" class="h-6 w-6" />
        </span>
    </div>

    @if ($submitted)
        {{-- Success state --}}
        <div class="pop flex flex-col items-center gap-3 px-6 py-10 text-center">
            <span class="grid h-16 w-16 place-items-center rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-400">
                <x-icon name="check-circle" class="h-9 w-9" />
            </span>
            <div>
                <p class="text-lg font-black text-ink">Attendance saved</p>
                <p class="mx-auto mt-1 max-w-xs text-sm text-muted">
                    <span class="font-extrabold text-emerald-600 dark:text-emerald-400">{{ $counts['present'] }} present</span> ·
                    <span class="font-extrabold text-amber-600 dark:text-amber-400">{{ $counts['late'] }} late</span> ·
                    <span class="font-extrabold text-rose-600 dark:text-rose-400">{{ $counts['absent'] }} absent</span>
                    — synced to the register and parents notified for absences.
                </p>
            </div>
            <div class="mt-1 flex gap-2">
                <x-ui.button variant="outline" size="sm" icon="refresh" wire:click="edit">Edit register</x-ui.button>
                <x-ui.button variant="primary" size="sm" icon="arrow-right" data-soon="Full class register">Open register</x-ui.button>
            </div>
        </div>
    @else
        {{-- Learner rows --}}
        <ul class="divide-y divide-line">
            @foreach ($students as $s)
                @php $st = $statuses[$s['id']] ?? 'present'; @endphp
                <li class="flex items-center gap-3 p-3 sm:px-5">
                    <x-ui.avatar :initial="$s['initial']" :tone="$s['tone']" size="sm" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $s['name'] }}</p>
                        <p class="truncate text-[11px] font-semibold text-faint">Adm {{ $s['adm'] }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-1 rounded-xl bg-surface2 p-1" role="group" aria-label="Status for {{ $s['name'] }}">
                        @foreach (['present' => 'P', 'late' => 'L', 'absent' => 'A'] as $key => $letter)
                            @php
                                $active = $st === $key;
                                $activeCls = [
                                    'present' => 'bg-emerald-600 text-white shadow',
                                    'late' => 'bg-amber-500 text-white shadow',
                                    'absent' => 'bg-rose-600 text-white shadow',
                                ][$key];
                            @endphp
                            <button type="button"
                                    wire:click="setStatus({{ $s['id'] }}, '{{ $key }}')"
                                    class="h-9 min-w-[2.4rem] rounded-lg px-2 text-xs font-black transition press {{ $active ? $activeCls : 'text-muted hover:bg-surface hover:text-ink' }}"
                                    aria-pressed="{{ $active ? 'true' : 'false' }}"
                                    title="{{ ucfirst($key) }}">
                                {{ $letter }}
                            </button>
                        @endforeach
                    </div>
                </li>
            @endforeach
        </ul>

        {{-- Footer / submit --}}
        <div class="flex flex-col gap-3 border-t border-line bg-surface2/40 p-4 sm:flex-row sm:items-center sm:p-5">
            <div class="flex flex-wrap items-center gap-2 text-[11px] font-extrabold">
                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2.5 py-1 text-emerald-700 dark:text-emerald-300">{{ $counts['present'] }} Present</span>
                <span class="inline-flex items-center gap-1 rounded-full bg-amber-500/15 px-2.5 py-1 text-amber-700 dark:text-amber-300">{{ $counts['late'] }} Late</span>
                <span class="inline-flex items-center gap-1 rounded-full bg-rose-500/10 px-2.5 py-1 text-rose-700 dark:text-rose-300">{{ $counts['absent'] }} Absent</span>
            </div>
            <x-ui.button variant="primary" block size="lg" icon="check" class="sm:ml-auto sm:w-auto"
                         wire:click="submit" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="submit">Submit register</span>
                <span wire:loading wire:target="submit" class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    Saving…
                </span>
            </x-ui.button>
        </div>
    @endif
</div>
