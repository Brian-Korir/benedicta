@props(['icon' => null, 'href' => null, 'tone' => 'default', 'active' => false, 'type' => 'button'])
@php
    $classes = 'flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-left text-[13px] font-bold transition press ' .
        ($active
            ? 'bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-200'
            : 'text-ink hover:bg-surface2') .
        ($tone === 'danger' ? ' !text-rose-600 hover:!bg-rose-500/10 dark:!text-rose-400' : '');
    $iconClass = 'h-[18px] w-[18px] shrink-0 ' . ($active ? 'text-brand-600 dark:text-brand-300' : 'text-faint');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" :class="$iconClass" />@endif
        <span class="flex-1 truncate">{{ $slot }}</span>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" :class="$iconClass" />@endif
        <span class="flex-1 truncate">{{ $slot }}</span>
    </button>
@endif
