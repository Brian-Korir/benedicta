<x-layouts.portal role="admin">
    @php
        $statusTone = [
            'active' => 'success', 'transferred_out' => 'warning', 'graduated' => 'info',
            'expelled' => 'danger', 'archived' => 'neutral',
        ];
    @endphp

    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Admissions · Register</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Learners</h1>
            <p class="mt-1 text-sm text-muted">{{ $students->total() }} learner(s) on roll · search, filter and open a profile.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-ui.button href="{{ route('data.index') }}" variant="outline" icon="download">Import / Export</x-ui.button>
            <x-ui.button href="{{ route('students.create') }}" variant="primary" icon="plus">Admit learner</x-ui.button>
        </div>
    </div>

    {{-- Filters --}}
    <x-ui.card class="rise mb-4" style="--d:60ms">
        <form method="GET" action="{{ route('students.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-[1fr_200px_160px_auto]">
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-faint" />
                <input name="q" value="{{ request('q') }}" class="field !pl-10" placeholder="Search name, admission no. or UPI…">
            </div>
            <select name="class" class="field">
                <option value="">All classes</option>
                @foreach ($classes as $c)
                    <option value="{{ $c->id }}" @selected((int) request('class') === $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            <select name="status" class="field">
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="transferred_out" @selected($status === 'transferred_out')>Transferred out</option>
                <option value="graduated" @selected($status === 'graduated')>Graduated</option>
                <option value="archived" @selected($status === 'archived')>Archived</option>
                <option value="all" @selected($status === 'all')>All statuses</option>
            </select>
            <x-ui.button type="submit" variant="secondary" icon="filter">Filter</x-ui.button>
        </form>
    </x-ui.card>

    {{-- Desktop table --}}
    <x-ui.card :pad="false" class="rise hidden overflow-hidden md:block" style="--d:120ms">
        <div class="thin-scroll overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-[13px]">
                <thead>
                    <tr class="border-b border-line text-[10.5px] font-black uppercase tracking-wider text-faint">
                        <th class="px-5 py-3.5">Learner</th>
                        <th class="px-3 py-3.5">Admission / UPI</th>
                        <th class="px-3 py-3.5">Gender</th>
                        <th class="px-3 py-3.5">Class</th>
                        <th class="px-3 py-3.5">Guardian</th>
                        <th class="px-3 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($students as $s)
                        @php $g = $s->guardians->first(); @endphp
                        <tr class="transition hover:bg-surface2/50">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :name="$s->full_name" size="sm" :tone="['info','success','warning','brand','purple'][$s->id % 5]" />
                                    <div class="min-w-0">
                                        <a href="{{ route('students.show', $s) }}" class="block truncate font-extrabold text-ink hover:text-brand-700 dark:hover:text-brand-300">{{ $s->full_name }}</a>
                                        <p class="truncate text-[11px] font-semibold text-faint">{{ $s->age }} yrs · {{ $s->date_of_birth?->format('d M Y') }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3">
                                <p class="font-black tnum text-ink">{{ $s->admission_no }}</p>
                                <p class="text-[11px] font-semibold text-faint tnum">{{ $s->upi_no ?: 'No UPI' }}</p>
                            </td>
                            <td class="px-3 py-3 font-bold text-muted">{{ $s->gender === 'Male' ? 'M' : 'F' }}</td>
                            <td class="px-3 py-3">
                                <span class="font-bold text-ink">{{ $s->currentClass?->name ?? '—' }}</span>
                            </td>
                            <td class="px-3 py-3">
                                @if ($g)
                                    <p class="truncate font-bold text-ink">{{ $g->full_name }}</p>
                                    <p class="truncate text-[11px] font-semibold text-faint tnum">{{ $g->phone }}</p>
                                @else
                                    <span class="text-[11px] font-bold text-amber-600 dark:text-amber-400">No guardian</span>
                                @endif
                            </td>
                            <td class="px-3 py-3">
                                <x-ui.badge :tone="$statusTone[$s->status] ?? 'neutral'">{{ str_replace('_', ' ', $s->status) }}</x-ui.badge>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('students.show', $s) }}" class="inline-grid h-9 w-9 place-items-center rounded-xl border border-line text-muted transition press hover:border-brand-400 hover:text-brand-700 dark:hover:text-brand-300" aria-label="View">
                                    <x-icon name="chevron-right" class="h-4 w-4" />
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-14 text-center text-sm font-bold text-muted">No learners match your filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line px-5 py-3">{{ $students->links() }}</div>
    </x-ui.card>

    {{-- Mobile cards --}}
    <div class="space-y-2.5 md:hidden">
        @forelse ($students as $s)
            @php $g = $s->guardians->first(); @endphp
            <a href="{{ route('students.show', $s) }}" class="rise flex items-center gap-3 rounded-2xl border border-line bg-surface p-3.5 shadow-soft transition press active:scale-[.99]">
                <x-ui.avatar :name="$s->full_name" size="md" :tone="['info','success','warning','brand','purple'][$s->id % 5]" />
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[14px] font-extrabold text-ink">{{ $s->full_name }}</p>
                    <p class="truncate text-[11.5px] font-semibold text-muted">{{ $s->admission_no }} · {{ $s->currentClass?->name ?? 'Unassigned' }}</p>
                    <p class="mt-0.5 truncate text-[11px] font-semibold text-faint">{{ $g?->full_name ?? 'No guardian' }} · {{ $g?->phone ?? '—' }}</p>
                </div>
                <div class="flex shrink-0 flex-col items-end gap-1.5">
                    <x-ui.badge :tone="$statusTone[$s->status] ?? 'neutral'">{{ str_replace('_', ' ', $s->status) }}</x-ui.badge>
                    <x-icon name="chevron-right" class="h-4 w-4 text-faint" />
                </div>
            </a>
        @empty
            <x-ui.empty-state icon="users" title="No learners found" message="Try adjusting search or filters, or admit a new learner." />
        @endforelse
        <div class="pt-1">{{ $students->links() }}</div>
    </div>
</x-layouts.portal>
