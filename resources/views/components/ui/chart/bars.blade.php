@props(['data' => [], 'tone' => 'brand', 'height' => 'h-40', 'unit' => ''])
@php
    $values = array_map(fn ($d) => (float) ($d['value'] ?? 0), $data);
    $max = $values ? max($values) : 1;
    $gradient = [
        'brand'   => 'from-brand-400 to-brand-600',
        'success' => 'from-emerald-400 to-emerald-600',
        'warning' => 'from-amber-400 to-amber-600',
        'danger'  => 'from-rose-400 to-rose-600',
        'info'    => 'from-sky-400 to-sky-600',
        'purple'  => 'from-violet-400 to-violet-600',
    ][$tone] ?? 'from-brand-400 to-brand-600';
@endphp
<div {{ $attributes->merge(['class' => 'flex items-end gap-1.5 sm:gap-3']) }} role="img" aria-label="Bar chart">
    @foreach ($data as $i => $d)
        @php
            $v = (float) ($d['value'] ?? 0);
            $h = $max > 0 ? max(5, round($v / $max * 100)) : 0;
            $hl = $d['highlight'] ?? false;
        @endphp
        <div class="group flex min-w-0 flex-1 flex-col items-center gap-1.5">
            <span class="text-[10px] font-black tnum text-muted transition group-hover:text-ink sm:text-[11px]">{{ $d['display'] ?? (round($v) . $unit) }}</span>
            <div class="{{ $height }} flex w-full items-end justify-center">
                <div class="col-grow w-full max-w-[36px] rounded-t-lg bg-gradient-to-t {{ $hl ? 'from-amber-400 to-amber-500' : $gradient }} transition group-hover:opacity-85"
                     style="height: {{ $h }}%; animation-delay: {{ $i * 55 }}ms"
                     title="{{ $d['label'] }}: {{ $d['display'] ?? $v }}"></div>
            </div>
            <span class="max-w-full truncate text-[10px] font-bold text-faint sm:text-[11px]">{{ $d['label'] }}</span>
        </div>
    @endforeach
</div>
