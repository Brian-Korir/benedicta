@props(['icon' => 'info', 'title' => 'Nothing here yet', 'message' => null])
<x-ui.card class="flex flex-col items-center justify-center gap-2 px-6 py-12 text-center">
    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-surface2 text-faint">
        <x-icon :name="$icon" class="h-7 w-7" />
    </span>
    <p class="text-sm font-extrabold text-ink">{{ $title }}</p>
    @if ($message)
        <p class="max-w-xs text-xs leading-5 text-muted">{{ $message }}</p>
    @endif
    @if ($slot->hasActualContent())
        <div class="mt-3">{{ $slot }}</div>
    @endif
</x-ui.card>
