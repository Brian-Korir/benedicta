@props(['compact' => false])
@php
    $brands = config('ui.brands');
    $dots = [
        'benedict' => ['#5eead4', '#0f766e'],
        'savannah' => ['#fcd34d', '#b45309'],
        'lake'     => ['#93c5fd', '#1d4ed8'],
        'acacia'   => ['#c4b5fd', '#6d28d9'],
        'crimson'  => ['#fda4af', '#be123c'],
    ];
@endphp

<x-ui.dropdown align="left" width="w-[19rem]">
    <x-slot:trigger>
        @if ($compact)
            <span class="flex items-center gap-2 rounded-xl px-1.5 py-1.5 transition hover:bg-surface2">
                <x-ui.brand-mark size="sm" />
                <span class="hidden max-w-[8rem] truncate text-[13px] font-extrabold text-ink sm:block" data-school-short>Benedicta</span>
                <x-icon name="chevron-down" class="h-4 w-4 text-faint" />
            </span>
        @else
            <span class="flex w-full items-center gap-3 rounded-2xl border border-line bg-surface2/60 p-2.5 text-left transition hover:border-brand-300 hover:bg-surface">
                <x-ui.brand-mark size="md" />
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-[13px] font-extrabold leading-tight text-ink" data-school-name>Benedicta Academy</span>
                    <span class="block truncate text-[11px] font-semibold text-muted" data-school-county>Nakuru County · CBC/CBE</span>
                </span>
                <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-faint" />
            </span>
        @endif
    </x-slot:trigger>

    <p class="px-3 pb-1 pt-2 text-[10px] font-black uppercase tracking-[0.14em] text-faint">Switch school · multi-tenant demo</p>
    @foreach ($brands as $b)
        @php [$c1, $c2] = $dots[$b['brand']] ?? $dots['benedict']; @endphp
        <button type="button"
                @click="open = false; BenedictUI.setSchool('{{ $b['code'] }}')"
                class="flex w-full items-center gap-3 rounded-xl px-2.5 py-2 text-left transition press hover:bg-surface2">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl text-sm font-black text-white shadow-soft"
                  style="background: linear-gradient(135deg, {{ $c1 }}, {{ $c2 }})">{{ $b['initial'] }}</span>
            <span class="min-w-0 flex-1">
                <span class="block truncate text-[13px] font-extrabold text-ink">{{ $b['name'] }}</span>
                <span class="block truncate text-[11px] font-semibold text-muted">{{ $b['county'] }}</span>
            </span>
            <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-faint" />
        </button>
    @endforeach
</x-ui.dropdown>
