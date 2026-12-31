@props(['align' => 'right', 'width' => 'w-64'])
<div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
    <div @click="open = !open" class="cursor-pointer">{{ $trigger }}</div>
    <div x-show="open" x-cloak
         x-transition:enter="transition duration-150 ease-out"
         x-transition:enter-start="opacity-0 -translate-y-1.5 scale-[.98]"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition duration-100 ease-in"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0 -translate-y-1 scale-[.98]"
         @click.outside="open = false"
         class="absolute z-50 mt-2 {{ $width }} {{ $align === 'right' ? 'right-0 origin-top-right' : 'left-0 origin-top-left' }} rounded-2xl border border-line bg-elevated p-1.5 shadow-pop">
        {{ $slot }}
    </div>
</div>
