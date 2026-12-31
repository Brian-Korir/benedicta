@props(['label', 'icon' => 'circle', 'href' => null, 'active' => false, 'badge' => null])
@php
    $classes = 'group flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-[13.5px] font-bold transition press ' .
        ($active
            ? 'bg-brand-700 text-white shadow-soft'
            : 'text-muted hover:bg-surface2 hover:text-ink');
    $iconClass = 'h-5 w-5 shrink-0 transition ' . ($active ? 'text-white' : 'text-faint group-hover:text-brand-600 dark:group-hover:text-brand-300');
    $badgeClass = 'ml-auto rounded-full px-2 py-0.5 text-[10px] font-black tnum ' .
        ($active ? 'bg-white/20 text-white' : 'bg-surface2 text-muted');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        <x-icon :name="$icon" :class="$iconClass" />
        <span class="flex-1 truncate">{{ $label }}</span>
        @if ($badge)<span class="{{ $badgeClass }}">{{ $badge }}</span>@endif
    </a>
@else
    <button type="button" data-soon="{{ $label }}" {{ $attributes->merge(['class' => $classes]) }}>
        <x-icon :name="$icon" :class="$iconClass" />
        <span class="flex-1 truncate text-left">{{ $label }}</span>
        @if ($badge)<span class="{{ $badgeClass }}">{{ $badge }}</span>@endif
    </button>
@endif
