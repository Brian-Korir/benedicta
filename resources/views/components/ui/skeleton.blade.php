@props(['variant' => 'rect'])
@php
    $variants = [
        'text'    => 'h-3.5 w-full',
        'title'   => 'h-5 w-2/3',
        'circle'  => 'h-11 w-11 rounded-full',
        'rect'    => 'h-24 w-full',
        'stat'    => 'h-[112px] w-full rounded-2xl',
        'row'     => 'h-14 w-full rounded-xl',
        'card'    => 'h-44 w-full rounded-2xl',
        'avatar'  => 'h-10 w-10 rounded-full',
    ];
@endphp
<div {{ $attributes->merge(['class' => 'skeleton ' . ($variants[$variant] ?? $variants['rect'])]) }} aria-hidden="true"></div>
