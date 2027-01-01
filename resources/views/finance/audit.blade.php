<x-layouts.portal role="bursar">
    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Finance · Security</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Audit log</h1>
            <p class="mt-1 text-sm text-muted">Append-only record of finance actions, M-Pesa callbacks, reconciliation and duplicate blocks.</p>
        </div>
        <x-ui.button href="{{ route('finance.index') }}" variant="outline" icon="chevron-right">Finance overview</x-ui.button>
    </div>

    <x-ui.card class="rise mb-4 !p-3" style="--d:60ms">
        <form method="GET" class="grid grid-cols-1 gap-2 sm:grid-cols-[1fr_auto]">
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-faint" />
                <input name="action" value="{{ $action ?? '' }}" class="field !pl-10" placeholder="Filter by action, e.g. mpesa.reconciled / payment.recorded / invoice">
            </div>
            <x-ui.button type="submit" variant="secondary" icon="filter">Filter</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card :pad="false" class="rise overflow-hidden" style="--d:120ms">
        <div class="thin-scroll overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-[12.5px]">
                <thead>
                    <tr class="border-b border-line text-[10.5px] font-black uppercase tracking-wider text-faint">
                        <th class="px-5 py-3">When</th>
                        <th class="px-3 py-3">Actor</th>
                        <th class="px-3 py-3">Action</th>
                        <th class="px-3 py-3">Details</th>
                        <th class="px-5 py-3">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($logs as $log)
                        <tr class="align-top transition hover:bg-surface2/40">
                            <td class="whitespace-nowrap px-5 py-3 font-bold text-muted tnum">{{ $log->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-3 py-3 font-extrabold text-ink">{{ $log->actor_name ?? '—' }}</td>
                            <td class="px-3 py-3"><span class="rounded-lg bg-brand-500/10 px-2 py-1 font-black text-brand-700 dark:text-brand-300">{{ $log->action }}</span></td>
                            <td class="max-w-[420px] px-3 py-3">
                                @if (!empty($log->properties))
                                    <code class="block break-words rounded-lg bg-surface2/70 px-2 py-1 text-[11px] font-semibold text-muted">{{ json_encode($log->properties, JSON_UNESCAPED_SLASHES) }}</code>
                                @else
                                    <span class="text-faint">—</span>
                                @endif
                                @if ($log->subject_type)
                                    <p class="mt-1 text-[10.5px] font-bold text-faint">{{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 font-semibold text-faint tnum">{{ $log->ip ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-14 text-center text-sm font-bold text-muted">No audit entries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line px-5 py-3">{{ $logs->links() }}</div>
    </x-ui.card>
</x-layouts.portal>
