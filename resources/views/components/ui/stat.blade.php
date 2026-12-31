@props([
    'label' => '',
    'value' => null,
    'icon' => null,
    'tone' => 'brand',
    'delta' => null,
    'deltaUp' => true,
    'hint' => null,
    'spark' => null,
    'countTo' => null,
    'decimals' => 0,
    'prefix' => '',
    'suffix' => '',
    'delay' => 0,
])
@php
    $chip = [
        'brand'   => 'bg-brand-500/10 text-brand-700 dark:text-brand-300',
        'success' => 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300',
        'warning' => 'bg-amber-500/15 text-amber-700 dark:text-amber-300',
        'danger'  => 'bg-rose-500/10 text-rose-700 dark:text-rose-300',
        'info'    => 'bg-sky-500/10 text-sky-700 dark:text-sky-300',
        'purple'  => 'bg-violet-500/10 text-violet-700 dark:text-violet-300',
    ][$tone] ?? 'bg-brand-500/10 text-brand-700 dark:text-brand-300';
@endphp

<x-ui.card class="rise h-full" style="--d: {{ (int) $delay }}ms">
    <div class="flex items-start justify-between gap-3">
        <p class="min-w-0 flex-1 text-[11px] font-extrabold uppercase leading-snug tracking-wide text-muted sm:text-[12px]">{{ $label }}</p>
        @if ($icon)
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl {{ $chip }}">
                <x-icon :name="$icon" class="h-5 w-5" />
            </span>
        @endif
    </div>

    <p class="mt-2 text-[26px] font-black leading-none tracking-tight text-ink tnum sm:text-[30px]">
        @if ($countTo !== null)
            <span data-count-to="{{ $countTo }}" data-decimals="{{ $decimals }}" data-prefix="{{ $prefix }}" data-suffix="{{ $suffix }}">0</span>
        @else
            {!! $value !!}
        @endif
    </p>

    <div class="mt-3 flex items-end justify-between gap-2">
        <div class="flex min-w-0 items-center gap-1.5 text-xs">
            @if ($delta)
                <span class="inline-flex shrink-0 items-center gap-0.5 rounded-full px-1.5 py-0.5 font-extrabold {{ $deltaUp ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-rose-500/10 text-rose-700 dark:text-rose-300' }}">
                    <x-icon :name="$deltaUp ? 'trending-up' : 'alert'" class="h-3.5 w-3.5" />
                    {{ $delta }}
                </span>
            @endif
            @if ($hint)
                <span class="truncate font-medium text-muted">{{ $hint }}</span>
            @endif
        </div>
        @if ($spark)
            <x-ui.chart.sparkline :points="$spark" :tone="$tone" class="h-8 w-20 shrink-0" />
        @endif
    </div>
</x-ui.card>
