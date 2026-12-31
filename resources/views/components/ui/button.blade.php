@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'block' => false,
    'icon' => null,
    'iconRight' => null,
])
@php
    $base = 'inline-flex select-none items-center justify-center gap-2 whitespace-nowrap rounded-xl font-bold transition-all duration-150 press disabled:pointer-events-none disabled:opacity-50';
    $variants = [
        'primary' => 'bg-brand-700 text-white shadow-soft hover:bg-brand-800 hover:shadow-pop',
        'brand'   => 'bg-brand-600 text-white shadow-soft hover:bg-brand-700',
        'secondary' => 'border border-line bg-surface2 text-ink hover:bg-line/60',
        'outline' => 'border border-line bg-surface text-ink hover:border-brand-400 hover:text-brand-700 dark:hover:text-brand-300',
        'ghost'   => 'text-muted hover:bg-surface2 hover:text-ink',
        'danger'  => 'bg-rose-600 text-white shadow-soft hover:bg-rose-700',
        'success' => 'bg-emerald-600 text-white shadow-soft hover:bg-emerald-700',
        'dark'    => 'bg-slate-900 text-white hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200',
        'white'   => 'bg-white text-brand-800 shadow-pop hover:bg-brand-50',
    ];
    $sizes = [
        'xs' => 'h-8 px-3 text-xs',
        'sm' => 'h-9 px-3.5 text-[13px]',
        'md' => 'h-11 px-5 text-sm',
        'lg' => 'h-[52px] px-6 text-[15px]',
        'icon' => 'h-11 w-11',
        'icon-sm' => 'h-9 w-9',
    ];
    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']) . ($block ? ' w-full' : '');
    $iconSize = str_starts_with($size, 'icon') ? 'h-5 w-5' : 'h-[18px] w-[18px]';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" :class="$iconSize" />@endif
        {{ $slot }}
        @if ($iconRight)<x-icon :name="$iconRight" :class="$iconSize" />@endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" :class="$iconSize" />@endif
        {{ $slot }}
        @if ($iconRight)<x-icon :name="$iconRight" :class="$iconSize" />@endif
    </button>
@endif
