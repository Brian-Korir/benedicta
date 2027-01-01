<x-layouts.portal role="bursar">
    @php
        $money = fn ($v) => 'KSh ' . number_format((float) $v, 2);
        $tone = ['paid' => 'success', 'partial' => 'warning', 'issued' => 'info', 'overdue' => 'danger', 'void' => 'neutral', 'draft' => 'neutral'];
    @endphp

    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Finance · Invoicing</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Invoices &amp; balances</h1>
            <p class="mt-1 text-sm text-muted">Generate term invoices from fee structures, track balances and open a bill to record payment.</p>
        </div>
        <x-ui.button href="{{ route('finance.structures') }}" variant="outline" icon="academic-cap">Fee structures</x-ui.button>
    </div>

    {{-- Totals --}}
    <div class="mb-4 grid grid-cols-3 gap-3">
        <x-ui.card class="!p-4"><p class="text-[10.5px] font-black uppercase tracking-wide text-faint">Invoiced</p><p class="mt-1 text-lg font-black tnum text-ink sm:text-xl">{{ $money($totals['invoiced']) }}</p></x-ui.card>
        <x-ui.card class="!p-4"><p class="text-[10.5px] font-black uppercase tracking-wide text-faint">Collected</p><p class="mt-1 text-lg font-black tnum text-emerald-600 dark:text-emerald-400 sm:text-xl">{{ $money($totals['paid']) }}</p></x-ui.card>
        <x-ui.card class="!p-4"><p class="text-[10.5px] font-black uppercase tracking-wide text-faint">Outstanding</p><p class="mt-1 text-lg font-black tnum text-rose-600 dark:text-rose-400 sm:text-xl">{{ $money($totals['outstanding']) }}</p></x-ui.card>
    </div>

    {{-- Bulk generation --}}
    <x-ui.card class="rise mb-4" style="--d:60ms">
        <h2 class="mb-3 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="document-text" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> Bulk-generate term invoices</h2>
        <form method="POST" action="{{ route('finance.invoices.generate') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-6">
            @csrf
            <select name="academic_year_id" required class="field lg:col-span-1">
                @foreach ($years as $y)<option value="{{ $y->id }}" @selected($y->is_current)>{{ $y->name }}</option>@endforeach
            </select>
            <select name="term_id" class="field">
                <option value="">Term…</option>
                @foreach ($terms as $t)<option value="{{ $t->id }}" @selected($t->is_current)>{{ $t->name }}</option>@endforeach
            </select>
            <select name="grade_level_id" class="field">
                <option value="">All grades</option>
                @foreach ($grades as $g)<option value="{{ $g->id }}">{{ $g->name }}</option>@endforeach
            </select>
            <select name="class_id" class="field">
                <option value="">All classes</option>
                @foreach ($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
            </select>
            <input type="date" name="due_date" class="field" value="{{ now()->addDays(14)->toDateString() }}">
            <x-ui.button type="submit" variant="primary" icon="plus" class="w-full">Generate</x-ui.button>
        </form>
        <p class="mt-2 text-[11.5px] font-semibold text-faint">Learners who already have an invoice for the selected year/term are skipped automatically.</p>
    </x-ui.card>

    {{-- Filters --}}
    <x-ui.card class="rise mb-4 !p-3" style="--d:100ms">
        <form method="GET" class="grid grid-cols-1 gap-2 sm:grid-cols-[1fr_180px_auto]">
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-faint" />
                <input name="q" value="{{ request('q') }}" class="field !pl-10" placeholder="Invoice no., learner or admission no.">
            </div>
            <select name="status" class="field">
                <option value="">All statuses</option>
                @foreach (['issued','partial','paid','overdue','void'] as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <x-ui.button type="submit" variant="secondary" icon="filter">Filter</x-ui.button>
        </form>
    </x-ui.card>

    {{-- Desktop table --}}
    <x-ui.card :pad="false" class="rise hidden overflow-hidden md:block" style="--d:140ms">
        <div class="thin-scroll overflow-x-auto">
            <table class="w-full min-w-[860px] text-left text-[13px]">
                <thead>
                    <tr class="border-b border-line text-[10.5px] font-black uppercase tracking-wider text-faint">
                        <th class="px-5 py-3.5">Invoice</th>
                        <th class="px-3 py-3.5">Learner</th>
                        <th class="px-3 py-3.5">Term</th>
                        <th class="px-3 py-3.5 text-right">Total</th>
                        <th class="px-3 py-3.5 text-right">Paid</th>
                        <th class="px-3 py-3.5 text-right">Balance</th>
                        <th class="px-3 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">View</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($invoices as $inv)
                        <tr class="transition hover:bg-surface2/50">
                            <td class="px-5 py-3">
                                <p class="font-black tnum text-ink">{{ $inv->invoice_no }}</p>
                                <p class="text-[11px] font-semibold text-faint">Due {{ $inv->due_date?->format('d M Y') ?: '—' }}</p>
                            </td>
                            <td class="px-3 py-3 font-bold text-ink">{{ $inv->student?->full_name }}</td>
                            <td class="px-3 py-3 text-[12px] font-semibold text-muted">{{ $inv->term?->name ?? '—' }}</td>
                            <td class="px-3 py-3 text-right font-bold tnum text-ink">{{ number_format((float) $inv->total) }}</td>
                            <td class="px-3 py-3 text-right font-bold tnum text-emerald-600 dark:text-emerald-400">{{ number_format((float) $inv->amount_paid) }}</td>
                            <td class="px-3 py-3 text-right font-black tnum {{ (float)$inv->balance > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-muted' }}">{{ number_format((float) $inv->balance) }}</td>
                            <td class="px-3 py-3"><x-ui.badge :tone="$tone[$inv->status] ?? 'neutral'">{{ $inv->status }}</x-ui.badge></td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('finance.invoices.show', $inv) }}" class="inline-grid h-9 w-9 place-items-center rounded-xl border border-line text-muted press hover:border-brand-400 hover:text-brand-700" aria-label="Open"><x-icon name="chevron-right" class="h-4 w-4" /></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-14 text-center text-sm font-bold text-muted">No invoices. Generate them from a fee structure above.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line px-5 py-3">{{ $invoices->links() }}</div>
    </x-ui.card>

    {{-- Mobile cards --}}
    <div class="space-y-2.5 md:hidden">
        @forelse ($invoices as $inv)
            <a href="{{ route('finance.invoices.show', $inv) }}" class="block rounded-2xl border border-line bg-surface p-3.5 shadow-soft press">
                <div class="flex items-center justify-between gap-2">
                    <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $inv->student?->full_name }}</p>
                    <x-ui.badge :tone="$tone[$inv->status] ?? 'neutral'">{{ $inv->status }}</x-ui.badge>
                </div>
                <p class="mt-0.5 text-[11px] font-bold text-faint tnum">{{ $inv->invoice_no }} · {{ $inv->term?->name }}</p>
                <div class="mt-2 flex items-end justify-between">
                    <div class="text-[11.5px] font-semibold text-muted">Total <span class="font-black text-ink tnum">{{ number_format((float)$inv->total) }}</span> · Paid <span class="font-black text-emerald-600 tnum">{{ number_format((float)$inv->amount_paid) }}</span></div>
                    <p class="text-[15px] font-black tnum {{ (float)$inv->balance > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600' }}">{{ $money($inv->balance) }}</p>
                </div>
            </a>
        @empty
            <x-ui.empty-state icon="document-text" title="No invoices" message="Generate term invoices after creating a fee structure." />
        @endforelse
        <div>{{ $invoices->links() }}</div>
    </div>
</x-layouts.portal>
