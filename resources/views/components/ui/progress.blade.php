@props(['value' => 0, 'tone' => 'brand', 'size' => 'md', 'showLabel' => false])
@php
    $bar = [
        'brand'   => 'bg-brand-600',
        'success' => 'bg-emerald-500',
        'warning' => 'bg-amber-500',
        'danger'  => 'bg-rose-500',
        'info'    => 'bg-sky-500',
        'purple'  => 'bg-violet-500',
    ][$tone] ?? 'bg-brand-600';
    $height = $size === 'sm' ? 'h-1.5' : 'h-2.5';
    $v = max(0, min(100, (float) $value));
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <div class="flex-1 overflow-hidden rounded-full bg-surface2 {{ $height }}">
        <div class="bar-grow h-full rounded-full {{ $bar }}" style="width: {{ $v }}%"></div>
    </div>
    @if ($showLabel)
        <span class="w-11 shrink-0 text-right text-xs font-black tnum text-muted">{{ round($v) }}%</span>
    @endif
</div>
