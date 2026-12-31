@props(['points' => [], 'tone' => 'brand', 'class' => 'h-8 w-20'])
@php
    $hex = ['brand' => '#0d9488', 'success' => '#10b981', 'warning' => '#f59e0b', 'danger' => '#f43f5e', 'info' => '#0ea5e9', 'purple' => '#8b5cf6'][$tone] ?? '#0d9488';
    $pts = array_values(array_map('floatval', (array) $points));
    $n = count($pts);
    $coords = [];
    if ($n >= 2) {
        $min = min($pts); $max = max($pts);
        $range = ($max - $min) ?: 1;
        foreach ($pts as $i => $v) {
            $x = round($i / ($n - 1) * 100, 2);
            $y = round(29 - (($v - $min) / $range) * 24, 2);
            $coords[] = [$x, $y];
        }
    }
    $line = collect($coords)->map(fn ($c) => $c[0] . ',' . $c[1])->implode(' ');
    $area = $coords ? ('M0,32 L' . collect($coords)->map(fn ($c) => $c[0] . ',' . $c[1])->implode(' L ') . ' L100,32 Z') : '';
    $gid = 'spark-' . uniqid();
@endphp
<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 100 32" preserveAspectRatio="none" aria-hidden="true">
    <defs>
        <linearGradient id="{{ $gid }}" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="{{ $hex }}" stop-opacity=".28" />
            <stop offset="100%" stop-color="{{ $hex }}" stop-opacity="0" />
        </linearGradient>
    </defs>
    @if ($area)<path d="{{ $area }}" fill="url(#{{ $gid }})" />@endif
    @if ($line)<polyline points="{{ $line }}" fill="none" stroke="{{ $hex }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />@endif
</svg>
