@props(['tone' => 'neutral', 'dot' => false])
@php
    $tones = [
        'brand'   => 'bg-brand-50 text-brand-700 ring-brand-700/15 dark:bg-brand-500/10 dark:text-brand-300 dark:ring-brand-400/20',
        'success' => 'bg-emerald-50 text-emerald-700 ring-emerald-700/15 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20',
        'warning' => 'bg-amber-50 text-amber-800 ring-amber-700/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
        'danger'  => 'bg-rose-50 text-rose-700 ring-rose-700/15 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20',
        'info'    => 'bg-sky-50 text-sky-700 ring-sky-700/15 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
        'purple'  => 'bg-violet-50 text-violet-700 ring-violet-700/15 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20',
        'neutral' => 'bg-slate-100 text-slate-600 ring-slate-600/10 dark:bg-slate-500/10 dark:text-slate-300 dark:ring-slate-400/15',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-wide ring-1 ring-inset ' . ($tones[$tone] ?? $tones['neutral'])]) }}>
    @if ($dot)<span class="h-1.5 w-1.5 rounded-full bg-current"></span>@endif
    {{ $slot }}
</span>
