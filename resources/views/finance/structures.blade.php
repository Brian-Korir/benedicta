<x-layouts.portal role="bursar">
    @php
        $seed = $editing
            ? $editing->items->map(fn ($i) => ['name' => $i->name, 'amount' => (float) $i->amount])->values()
            : [['name' => 'Tuition', 'amount' => ''], ['name' => 'Activity fee', 'amount' => ''], ['name' => 'Meals', 'amount' => '']];
    @endphp

    <div class="rise mb-5">
        <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Finance · Fee structures</p>
        <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Fees per grade &amp; term</h1>
        <p class="mt-1 text-sm text-muted">Define billable items for each grade and term. Bulk invoicing copies these items onto learner invoices.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-5">
        {{-- Form --}}
        <div class="lg:col-span-2">
            <x-ui.card class="rise lg:sticky lg:top-20" style="--d:60ms">
                <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink">
                    <x-icon name="academic-cap" class="h-5 w-5 text-brand-600 dark:text-brand-400" />
                    {{ $editing ? 'Edit structure' : 'New fee structure' }}
                </h2>

                <form method="POST"
                      action="{{ $editing ? route('finance.structures.update', $editing) : route('finance.structures.store') }}"
                      x-data='{!! json_encode(['items' => $seed]) !!}'
                      class="space-y-3">
                    @csrf
                    @if ($editing) @method('PUT') @endif

                    <div>
                        <label class="field-label" for="name">Structure name *</label>
                        <input id="name" name="name" required class="field" placeholder="e.g. Grade 7 · Term 1 Fees"
                               value="{{ old('name', $editing?->name) }}">
                    </div>
                    <div>
                        <label class="field-label" for="code">Code</label>
                        <input id="code" name="code" class="field" placeholder="e.g. G7-T1-2026" value="{{ old('code', $editing?->code) }}">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="field-label" for="academic_year_id">Year *</label>
                            <select id="academic_year_id" name="academic_year_id" required class="field">
                                @foreach ($years as $y)
                                    <option value="{{ $y->id }}" @selected((string) old('academic_year_id', $editing?->academic_year_id ?? $years->firstWhere('is_current', true)?->id ?? $years->first()?->id) === (string) $y->id)>{{ $y->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="field-label" for="term_id">Term</label>
                            <select id="term_id" name="term_id" class="field">
                                <option value="">Whole year</option>
                                @foreach ($terms as $t)
                                    <option value="{{ $t->id }}" @selected((string) old('term_id', $editing?->term_id) === (string) $t->id)>{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="field-label" for="grade_level_id">Grade (blank = all grades default)</label>
                        <select id="grade_level_id" name="grade_level_id" class="field">
                            <option value="">All grades (default)</option>
                            @foreach ($grades as $g)
                                <option value="{{ $g->id }}" @selected((string) old('grade_level_id', $editing?->grade_level_id) === (string) $g->id)>{{ $g->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label class="field-label !mb-0">Fee items *</label>
                            <button type="button" @click="items.push({ name: '', amount: '' })"
                                    class="inline-flex h-8 items-center gap-1 rounded-lg bg-brand-500/10 px-2.5 text-[11.5px] font-black text-brand-700 press dark:text-brand-300">
                                <x-icon name="plus" class="h-3.5 w-3.5" /> Add item
                            </button>
                        </div>
                        <div class="space-y-2">
                            <template x-for="(item, i) in items" :key="i">
                                <div class="grid grid-cols-[1fr_128px_38px] items-center gap-2">
                                    <input :name="`items[${i}][name]`" x-model="item.name" class="field !h-10 text-[13px]" placeholder="Item name">
                                    <input :name="`items[${i}][amount]`" x-model="item.amount" type="number" step="0.01" min="0" class="field !h-10 text-[13px] tnum" placeholder="0.00">
                                    <button type="button" @click="items.splice(i, 1)"
                                            class="grid h-10 w-[38px] place-items-center rounded-xl text-rose-500 press hover:bg-rose-500/10" aria-label="Remove">
                                        <x-icon name="x" class="h-4 w-4" />
                                    </button>
                                </div>
                            </template>
                        </div>
                        <div class="mt-2 flex items-center justify-between rounded-xl bg-surface2/70 px-3 py-2 text-[13px] font-black">
                            <span class="text-muted">Total</span>
                            <span class="tnum text-brand-700 dark:text-brand-300">KSh <span x-text="items.reduce((s, i) => s + (parseFloat(i.amount) || 0), 0).toLocaleString('en-KE', { minimumFractionDigits: 2 })"></span></span>
                        </div>
                    </div>

                    <x-ui.button type="submit" variant="primary" block size="lg" icon="check">
                        {{ $editing ? 'Update structure' : 'Save structure' }}
                    </x-ui.button>
                    @if ($editing)
                        <x-ui.button href="{{ route('finance.structures') }}" variant="ghost" block>Cancel editing</x-ui.button>
                    @endif
                </form>
            </x-ui.card>
        </div>

        {{-- List --}}
        <div class="space-y-3 lg:col-span-3">
            @forelse ($structures as $s)
                <x-ui.card class="rise" style="--d:{{ ($loop->index % 6) * 50 }}ms">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-[15.5px] font-black text-ink">{{ $s->name }}</h3>
                                <x-ui.badge tone="brand">{{ $s->gradeLevel?->name ?? 'All grades' }}</x-ui.badge>
                                <x-ui.badge tone="neutral">{{ $s->term?->name ?? 'Full year' }}</x-ui.badge>
                            </div>
                            <p class="mt-0.5 text-[11.5px] font-bold text-faint">{{ $s->academicYear?->name }} · {{ $s->code ?: 'No code' }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <p class="text-right">
                                <span class="block text-[17px] font-black tnum text-ink">KSh {{ number_format((float) $s->total_amount, 2) }}</span>
                                <span class="text-[10px] font-black uppercase tracking-wide text-faint">{{ $s->items->count() }} items</span>
                            </p>
                            <a href="{{ route('finance.structures', ['edit' => $s->id]) }}" class="grid h-9 w-9 place-items-center rounded-xl border border-line text-muted press hover:border-brand-400 hover:text-brand-700" aria-label="Edit"><x-icon name="cog" class="h-4 w-4" /></a>
                            <form method="POST" action="{{ route('finance.structures.destroy', $s) }}" onsubmit="return confirm('Delete this fee structure? Existing invoices are unaffected.')">
                                @csrf @method('DELETE')
                                <button class="grid h-9 w-9 place-items-center rounded-xl border border-line text-rose-600 press hover:bg-rose-500/10" aria-label="Delete"><x-icon name="trash" class="h-4 w-4" /></button>
                            </form>
                        </div>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach ($s->items as $item)
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface2/60 px-2.5 py-1 text-[11.5px] font-bold text-ink">
                                {{ $item->name }}
                                <span class="tnum text-brand-700 dark:text-brand-300">{{ number_format((float) $item->amount) }}</span>
                            </span>
                        @endforeach
                    </div>
                </x-ui.card>
            @empty
                <x-ui.empty-state icon="academic-cap" title="No fee structures" message="Create the first grade/term structure with its billable items." />
            @endforelse
        </div>
    </div>
</x-layouts.portal>
