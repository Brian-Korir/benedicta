@props(['segments' => [], 'size' => 152, 'thickness' => 16, 'centerValue' => null, 'centerLabel' => null])
@php
    $total = array_sum(array_map(fn ($s) => (float) ($s['value'] ?? 0), $segments)) ?: 1;
    $r = ($size / 2) - ($thickness / 2) - 2;
    $c = 2 * M_PI * $r;
    $offset = 0;
    $gid = 'donut-' . uniqid();
@endphp
<div class="relative inline-grid shrink-0 place-items-center" style="width: {{ $size }}px; height: {{ $size }}px" role="img" aria-label="Donut chart">
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 {{ $size }} {{ $size }}" class="-rotate-90">
        <circle cx="{{ $size / 2 }}" cy="{{ $size / 2 }}" r="{{ $r }}" fill="none" stroke="var(--surface2)" stroke-width="{{ $thickness }}" />
        @foreach ($segments as $s)
            @php
                $frac = (float) ($s['value'] ?? 0) / $total;
                $len = $frac * $c;
                $dash = max(0, $len - 2);
                $segOffset = -$offset;
                $offset += $len;
                $color = $s['color'] ?? '#0d9488';
            @endphp
            <circle cx="{{ $size / 2 }}" cy="{{ $size / 2 }}" r="{{ $r }}" fill="none"
                    stroke="{{ $color }}" stroke-width="{{ $thickness }}"
                    stroke-dasharray="{{ $dash }} {{ max(0, $c - $dash) }}"
                    stroke-dashoffset="{{ $segOffset }}" />
        @endforeach
    </svg>
    <div class="absolute inset-0 grid place-items-center px-6 text-center">
        <div>
            @if ($centerValue)<p class="text-xl font-black leading-none tnum text-ink">{{ $centerValue }}</p>@endif
            @if ($centerLabel)<p class="mt-1 text-[9.5px] font-extrabold uppercase tracking-wider text-muted">{{ $centerLabel }}</p>@endif
        </div>
    </div>
</div>
