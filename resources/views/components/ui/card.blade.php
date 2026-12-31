@props(['hover' => false, 'pad' => true])
<div {{ $attributes->merge(['class' => 'rounded-2xl border border-line bg-surface shadow-soft ' . ($pad ? 'p-4 sm:p-5 ' : '') . ($hover ? 'transition duration-200 hover:-translate-y-0.5 hover:shadow-pop' : '')]) }}>
    {{ $slot }}
</div>
