@php $portalRole = in_array(auth()->user()->role, ['student', 'teacher'], true) ? auth()->user()->role : 'parent'; @endphp
<x-layouts.portal :role="$portalRole">
    <div class="rise mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Alerts</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[28px]">My notifications</h1>
        </div>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <x-ui.button type="submit" variant="outline" size="sm" icon="check">Mark all read</x-ui.button>
        </form>
    </div>

    <x-ui.card :pad="false">
        <ul class="divide-y divide-line">
            @forelse ($alerts as $a)
                <li class="flex items-start gap-3 px-4 py-3.5 sm:px-5 {{ $a->read_at ? 'opacity-70' : 'bg-brand-500/[0.04]' }}">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl {{ $a->read_at ? 'bg-surface2 text-faint' : 'bg-brand-500/10 text-brand-700 dark:text-brand-300' }}">
                        <x-icon :name="$a->icon ?: 'bell'" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-[13.5px] font-extrabold text-ink">{{ $a->title }}</p>
                        @if ($a->body)<p class="mt-0.5 text-[12.5px] font-semibold leading-5 text-muted">{{ $a->body }}</p>@endif
                        <p class="mt-1 text-[10.5px] font-bold text-faint">{{ $a->created_at?->diffForHumans() }}</p>
                    </div>
                    @unless ($a->read_at)<span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-brand-500"></span>@endunless
                </li>
            @empty
                <li class="px-5 py-16">
                    <x-ui.empty-state icon="bell" title="You’re all caught up" message="Attendance, payment, results and school notices will appear here." />
                </li>
            @endforelse
        </ul>
        <div class="border-t border-line px-5 py-3">{{ $alerts->links() }}</div>
    </x-ui.card>
</x-layouts.portal>
