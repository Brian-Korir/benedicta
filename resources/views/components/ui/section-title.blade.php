@props(['title' => '', 'subtitle' => null])
<div {{ $attributes->merge(['class' => 'mb-3.5 flex items-end justify-between gap-3']) }}>
    <div class="min-w-0 flex-1">
        <h3 class="truncate text-[15px] font-extrabold tracking-tight text-ink sm:text-lg">{{ $title }}</h3>
        @if ($subtitle)
            <p class="mt-0.5 truncate text-xs font-medium text-muted sm:text-[13px]">{{ $subtitle }}</p>
        @endif
    </div>
    <div class="flex shrink-0 items-center gap-2">{{ $slot }}</div>
</div>
