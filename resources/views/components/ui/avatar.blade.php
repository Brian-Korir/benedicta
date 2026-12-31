@props(['name' => null, 'initial' => null, 'src' => null, 'size' => 'md', 'tone' => 'brand'])
@php
    $sizes = [
        'xs' => 'h-7 w-7 text-[10px]',
        'sm' => 'h-9 w-9 text-xs',
        'md' => 'h-11 w-11 text-sm',
        'lg' => 'h-14 w-14 text-base',
        'xl' => 'h-20 w-20 text-2xl',
    ];
    $tones = [
        'brand'   => 'bg-brand-100 text-brand-800 dark:bg-brand-500/15 dark:text-brand-200',
        'success' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-200',
        'warning' => 'bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-200',
        'danger'  => 'bg-rose-100 text-rose-800 dark:bg-rose-500/15 dark:text-rose-200',
        'info'    => 'bg-sky-100 text-sky-800 dark:bg-sky-500/15 dark:text-sky-200',
        'purple'  => 'bg-violet-100 text-violet-800 dark:bg-violet-500/15 dark:text-violet-200',
        'neutral' => 'bg-slate-200 text-slate-700 dark:bg-slate-700/60 dark:text-slate-200',
    ];
    $initials = $initial;
    if (! $initials && $name) {
        $parts = preg_split('/\s+/', trim($name));
        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    }
    $initials = $initials ?: '?';
@endphp

@if ($src)
    <img src="{{ $src }}" alt="{{ $name ?? 'Avatar' }}" {{ $attributes->merge(['class' => 'shrink-0 rounded-full object-cover ring-2 ring-surface ' . ($sizes[$size] ?? $sizes['md'])]) }} loading="lazy">
@else
    <span {{ $attributes->merge(['class' => 'grid shrink-0 place-items-center rounded-full font-extrabold ring-2 ring-surface ' . ($sizes[$size] ?? $sizes['md']) . ' ' . ($tones[$tone] ?? $tones['brand'])]) }}>
        {{ $initials }}
    </span>
@endif
