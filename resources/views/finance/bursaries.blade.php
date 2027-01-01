<x-layouts.portal role="bursar">
    @php $money = fn ($v) => 'KSh ' . number_format((float) $v, 2); @endphp

    <div class="rise mb-5">
        <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Finance · Bursaries</p>
        <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Bursaries &amp; awards</h1>
        <p class="mt-1 text-sm text-muted">Record NG-CDF, sponsor, county or school bursaries. Awards are automatically distributed across the learner’s open invoices.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <x-ui.card class="rise h-fit lg:sticky lg:top-20" style="--d:60ms">
            <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="sparkles" class="h-5 w-5 text-violet-500" /> Award bursary</h2>
            <form method="POST" action="{{ route('finance.bursaries.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="field-label" for="student_id">Learner *</label>
                    <select id="student_id" name="student_id" required class="field">
                        <option value="">Select learner…</option>
                        @foreach ($students as $s)
                            <option value="{{ $s->id }}" @selected((string) old('student_id', request('student')) === (string) $s->id)>{{ $s->full_name }} · {{ $s->admission_no }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="provider">Provider *</label>
                    <input id="provider" name="provider" required class="field" placeholder="e.g. NG-CDF, Sponsor, County">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="field-label" for="amount">Amount (KES) *</label>
                        <input id="amount" name="amount" type="number" step="0.01" min="1" required class="field tnum">
                    </div>
                    <div>
                        <label class="field-label" for="awarded_date">Date *</label>
                        <input id="awarded_date" name="awarded_date" type="date" required value="{{ now()->toDateString() }}" class="field">
                    </div>
                </div>
                <div>
                    <label class="field-label" for="reference_no">Reference / award no.</label>
                    <input id="reference_no" name="reference_no" class="field tnum">
                </div>
                <div>
                    <label class="field-label" for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="2" class="field"></textarea>
                </div>
                <x-ui.button type="submit" variant="primary" block size="lg" icon="check">Award &amp; apply to invoices</x-ui.button>
            </form>
        </x-ui.card>

        <div class="lg:col-span-2">
            <x-ui.card :pad="false" class="rise" style="--d:120ms">
                <ul class="divide-y divide-line">
                    @forelse ($bursaries as $b)
                        <li class="flex items-center gap-3 px-4 py-3.5 sm:px-5">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-violet-500/10 text-violet-600 dark:text-violet-400"><x-icon name="sparkles" class="h-5 w-5" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[14px] font-extrabold text-ink">{{ $b->student?->full_name }} <span class="font-bold text-faint">· {{ $b->provider }}</span></p>
                                <p class="truncate text-[11.5px] font-semibold text-muted">{{ $b->reference_no ?: 'No ref' }} · {{ $b->awarded_date?->format('d M Y') }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-[15px] font-black tnum text-violet-600 dark:text-violet-400">{{ $money($b->amount) }}</p>
                                <x-ui.badge :tone="$b->status === 'applied' ? 'success' : 'warning'">{{ $b->status }}</x-ui.badge>
                            </div>
                        </li>
                    @empty
                        <li class="px-5 py-14"><x-ui.empty-state icon="sparkles" title="No bursaries yet" message="Award the first bursary using the form." /></li>
                    @endforelse
                </ul>
                <div class="border-t border-line px-5 py-3">{{ $bursaries->links() }}</div>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
