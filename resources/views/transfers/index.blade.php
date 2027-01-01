<x-layouts.portal role="admin">
    @php
        $typeTone = ['internal' => 'info', 'outgoing' => 'warning', 'incoming' => 'success'];
    @endphp

    <div class="rise mb-5">
        <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Admissions · Movement</p>
        <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Learner transfers</h1>
        <p class="mt-1 text-sm text-muted">Move learners between classes/streams, record transfers out to other schools, or log transfers in.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        {{-- New transfer --}}
        <x-ui.card class="rise h-fit lg:sticky lg:top-20" style="--d:60ms">
            <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="switch" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> Record transfer</h2>
            <form method="POST" action="{{ route('transfers.store') }}" x-data="{ type: 'internal' }" class="space-y-3.5">
                @csrf
                <div>
                    <label class="field-label" for="student_id">Learner *</label>
                    <select id="student_id" name="student_id" class="field" required>
                        <option value="">Select learner…</option>
                        @foreach ($students as $s)
                            <option value="{{ $s->id }}" @selected(old('student_id') == $s->id)>{{ $s->full_name }} · {{ $s->currentClass?->name ?? 'Unassigned' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="field-label" for="type">Type *</label>
                        <select id="type" name="type" x-model="type" class="field">
                            <option value="internal">Class move</option>
                            <option value="outgoing">Transfer out</option>
                            <option value="incoming">Transfer in</option>
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="transfer_date">Date *</label>
                        <input id="transfer_date" type="date" name="transfer_date" value="{{ old('transfer_date', now()->toDateString()) }}" class="field" required>
                    </div>
                </div>

                <div x-show="type === 'internal'">
                    <label class="field-label" for="to_class_id">Destination class *</label>
                    <select id="to_class_id" name="to_class_id" class="field">
                        <option value="">Select class…</option>
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="type === 'outgoing'" x-cloak>
                    <label class="field-label" for="to_school_name">Destination school *</label>
                    <input id="to_school_name" name="to_school_name" class="field" placeholder="e.g. Moi High School" value="{{ old('to_school_name') }}">
                </div>

                <div x-show="type === 'incoming'" x-cloak>
                    <label class="field-label" for="from_school_name">Previous school *</label>
                    <input id="from_school_name" name="from_school_name" class="field" placeholder="School transferring from" value="{{ old('from_school_name') }}">
                </div>

                <div>
                    <label class="field-label" for="reason">Reason</label>
                    <input id="reason" name="reason" class="field" placeholder="e.g. Family relocation" value="{{ old('reason') }}">
                </div>
                <div>
                    <label class="field-label" for="reference_no">Reference / letter no.</label>
                    <input id="reference_no" name="reference_no" class="field tnum" value="{{ old('reference_no') }}">
                </div>
                <div>
                    <label class="field-label" for="notes">Notes</label>
                    <textarea id="notes" name="notes" class="field" rows="2">{{ old('notes') }}</textarea>
                </div>

                <x-ui.button type="submit" variant="primary" block icon="check">Save transfer</x-ui.button>
            </form>
        </x-ui.card>

        {{-- History --}}
        <div class="lg:col-span-2">
            <x-ui.card :pad="false" class="rise" style="--d:120ms">
                <div class="p-4 pb-2 sm:p-5 sm:pb-3">
                    <h2 class="text-[15px] font-black text-ink">Transfer register</h2>
                </div>
                <ul class="divide-y divide-line">
                    @forelse ($transfers as $t)
                        <li class="flex items-start gap-3 px-4 py-3.5 sm:px-5">
                            <span class="mt-0.5 grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-brand-500/10 text-brand-700 dark:text-brand-300"><x-icon name="switch" class="h-5 w-5" /></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('students.show', $t->student) }}" class="text-[14px] font-extrabold text-ink hover:text-brand-700 dark:hover:text-brand-300">{{ $t->student?->full_name }}</a>
                                    <x-ui.badge :tone="$typeTone[$t->type] ?? 'neutral'">{{ str_replace('_', ' ', $t->type) }}</x-ui.badge>
                                    <span class="ml-auto text-[11px] font-bold text-faint tnum">{{ $t->transfer_date?->format('d M Y') }}</span>
                                </div>
                                <p class="mt-0.5 text-[12.5px] font-semibold text-muted">
                                    @if ($t->type === 'internal')
                                        {{ $t->fromClass?->name ?? '—' }} <x-icon name="arrow-right" class="inline h-3.5 w-3.5" /> <strong class="text-ink">{{ $t->toClass?->name ?? '—' }}</strong>
                                    @elseif ($t->type === 'outgoing')
                                        {{ $t->fromClass?->name ? $t->fromClass->name . ' · ' : '' }}To <strong class="text-ink">{{ $t->to_school_name }}</strong>
                                    @else
                                        From <strong class="text-ink">{{ $t->from_school_name }}</strong>{{ $t->toClass?->name ? ' · placed ' . $t->toClass->name : '' }}
                                    @endif
                                </p>
                                @if ($t->reason || $t->reference_no)
                                    <p class="mt-0.5 text-[11.5px] font-semibold text-faint">{{ $t->reason }}@if($t->reference_no) · Ref {{ $t->reference_no }}@endif</p>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="px-5 py-14">
                            <x-ui.empty-state icon="switch" title="No transfers yet" message="Record the first class move or school transfer using the form." />
                        </li>
                    @endforelse
                </ul>
                <div class="border-t border-line px-5 py-3">{{ $transfers->links() }}</div>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
