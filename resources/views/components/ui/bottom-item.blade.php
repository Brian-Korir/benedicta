@props(['label', 'icon' => 'circle', 'href' => null, 'active' => false, 'badge' => null])
@php
    $classes = 'relative flex h-full min-w-[56px] flex-1 flex-col items-center justify-center gap-0.5 rounded-2xl text-[10px] font-extrabold transition press ' .
        ($active ? 'text-brand-700 dark:text-brand-300' : 'text-faint hover:text-muted');
    $iconWrap = 'grid h-8 w-14 place-items-center rounded-full transition ' . ($active ? 'bg-brand-500/15' : '');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        <span class="{{ $iconWrap }}"><x-icon :name="$icon" class="h-[22px] w-[22px]" /></span>
        <span class="max-w-full truncate">{{ $label }}</span>
        @if ($badge)
            <span class="absolute right-[18%] top-1 grid h-4 min-w-4 place-items-center rounded-full bg-rose-500 px-1 text-[9px] font-black text-white">{{ $badge }}</span>
        @endif
    </a>
@else
    <button type="button" data-soon="{{ $label }}" {{ $attributes->merge(['class' => $classes]) }}>
        <span class="{{ $iconWrap }}"><x-icon :name="$icon" class="h-[22px] w-[22px]" /></span>
        <span class="max-w-full truncate">{{ $label }}</span>
        @if ($badge)
            <span class="absolute right-[14%] top-1 grid h-4 min-w-4 place-items-center rounded-full bg-rose-500 px-1 text-[9px] font-black text-white">{{ $badge }}</span>
        @endif
    </button>
@endif
