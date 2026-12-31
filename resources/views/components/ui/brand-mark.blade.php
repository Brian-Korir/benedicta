@props(['size' => 'md'])
@php
    $sizes = [
        'sm' => 'h-8 w-8 rounded-xl text-sm',
        'md' => 'h-10 w-10 rounded-2xl text-lg',
        'lg' => 'h-12 w-12 rounded-2xl text-xl',
        'xl' => 'h-16 w-16 rounded-[1.4rem] text-3xl',
    ];
@endphp
<div {{ $attributes->merge(['class' => 'grid shrink-0 place-items-center bg-gradient-to-br from-brand-400 via-brand-600 to-brand-800 font-black text-white shadow-soft ring-1 ring-white/20 ' . ($sizes[$size] ?? $sizes['md'])]) }}>
    <span data-school-initial>B</span>
</div>
