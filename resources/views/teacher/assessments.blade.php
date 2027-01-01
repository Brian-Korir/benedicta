<x-layouts.portal role="teacher">
    @php
        $levelLegend = [
            'EE' => ['Exceeding · 80+', 'success'],
            'ME' => ['Meeting · 60–79', 'info'],
            'AE' => ['Approaching · 40–59', 'warning'],
            'BE' => ['Below · 0–39', 'danger'],
        ];
    @endphp

    <div class="rise mb-4">
        <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Teacher · CBC Gradebook</p>
        <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Assessments by strand</h1>
        <p class="mt-1 text-sm text-muted">Record scores against CBC strands &amp; sub-strands. Performance levels (EE/ME/AE/BE) are assigned automatically.</p>
    </div>

    {{-- Context picker --}}
    <x-ui.card class="rise mb-4 !p-3.5" style="--d:60ms">
        <form method="GET" action="{{ route('teacher.assessments') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-[1.4fr_1.2fr_1fr_auto]">
            <select name="class_id" class="field" onchange="this.form.submit()">
                <option value="">Select class…</option>
                @foreach ($classes as $c)
                    <option value="{{ $c->id }}" @selected($classId == $c->id)>{{ $c->name }} · {{ $c->gradeLevel?->name }}</option>
                @endforeach
            </select>
            <select name="subject_id" class="field" onchange="this.form.submit()">
                <option value="">Select learning area…</option>
                @foreach ($subjects as $s)
                    <option value="{{ $s->id }}" @selected($subjectId == $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
            <select name="term_id" class="field" onchange="this.form.submit()">
                @foreach ($terms as $t)
                    <option value="{{ $t->id }}" @selected(($termId ?? $t->is_current ? $t->id : null) == ($termId ?? $terms->firstWhere('is_current', true)?->id))>{{ $t->name }}</option>
                @endforeach
            </select>
            <noscript><x-ui.button type="submit" variant="secondary">Load</x-ui.button></noscript>
        </form>
    </x-ui.card>

    @if (! $class || ! $subjectId)
        <x-ui.empty-state icon="chart-bar" title="Choose a class and learning area" message="Pick a class and a CBC learning area above to open the strand-based gradebook." />
    @else
        <div class="mb-3 flex flex-wrap items-center gap-1.5">
            @foreach ($levelLegend as $code => [$label, $tone])
                <x-ui.badge :tone="$tone">{{ $code }} · {{ $label }}</x-ui.badge>
            @endforeach
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-5">
            {{-- Entry form --}}
            <div class="lg:col-span-3">
                <x-ui.card class="rise" style="--d:100ms">
                    <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="document-text" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> New assessment · {{ $class->name }} · {{ $subjects->firstWhere('id', $subjectId)?->name }}</h2>
                    <form method="POST" action="{{ route('teacher.assessments.store') }}" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ $class->id }}">
                        <input type="hidden" name="subject_id" value="{{ $subjectId }}">
                        <input type="hidden" name="term_id" value="{{ $termId ?? $terms->firstWhere('is_current', true)?->id }}">

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="field-label" for="title">Assessment title *</label>
                                <input id="title" name="title" required class="field" placeholder="e.g. Numbers strand test — Whole numbers">
                            </div>
                            <div>
                                <label class="field-label" for="type">Type</label>
                                <select id="type" name="type" class="field">
                                    @foreach (['formative' => 'Formative', 'summative' => 'Summative', 'project' => 'Project', 'opener' => 'Opener', 'midterm' => 'Mid-term', 'endterm' => 'End-term'] as $v => $l)
                                        <option value="{{ $v }}">{{ $l }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="field-label" for="assessment_date">Date *</label>
                                <input id="assessment_date" type="date" name="assessment_date" required value="{{ now()->toDateString() }}" class="field">
                            </div>
                            <div>
                                <label class="field-label" for="strand_id">Strand</label>
                                <select id="strand_id" name="strand_id" class="field">
                                    <option value="">General / not strand-specific</option>
                                    @foreach ($strands as $strand)
                                        <option value="{{ $strand->id }}">{{ $strand->code ? $strand->code . ' · ' : '' }}{{ $strand->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="field-label" for="sub_strand_id">Sub-strand</label>
                                <select id="sub_strand_id" name="sub_strand_id" class="field">
                                    <option value="">All / strand level</option>
                                </select>
                            </div>
                            <div>
                                <label class="field-label" for="max_score">Max score</label>
                                <input id="max_score" name="max_score" type="number" step="0.01" min="1" value="100" class="field tnum">
                            </div>
                        </div>

                        {{-- Score grid --}}
                        <div class="overflow-hidden rounded-2xl border border-line">
                            <div class="grid grid-cols-[1fr_110px] gap-2 border-b border-line bg-surface2/70 px-4 py-2.5 text-[10.5px] font-black uppercase tracking-wide text-faint">
                                <span>Learner ({{ $students->count() }})</span><span class="text-center">Score</span>
                            </div>
                            <div class="thin-scroll max-h-[420px] divide-y divide-line overflow-y-auto">
                                @foreach ($students as $s)
                                    <div class="grid grid-cols-[1fr_110px] items-center gap-2 px-4 py-2">
                                        <span class="truncate text-[13.5px] font-bold text-ink">{{ $s->full_name }}</span>
                                        <input name="scores[{{ $s->id }}]" type="number" step="0.1" min="0" max="100" inputmode="decimal"
                                               class="field !h-10 text-center tnum" placeholder="—">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <x-ui.button type="submit" variant="primary" size="lg" block icon="check">Save assessment &amp; assign levels</x-ui.button>
                    </form>
                </x-ui.card>
            </div>

            {{-- Saved assessments --}}
            <div class="lg:col-span-2">
                <x-ui.card :pad="false" class="rise" style="--d:140ms">
                    <div class="p-4 pb-2 sm:p-5 sm:pb-3">
                        <h2 class="text-[15px] font-black text-ink">Saved assessments</h2>
                        <p class="text-[12px] font-semibold text-muted">{{ $assessments->count() }} for this class &amp; learning area</p>
                    </div>
                    <ul class="divide-y divide-line">
                        @forelse ($assessments as $a)
                            <li class="px-4 py-3 sm:px-5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $a->title }}</p>
                                        <p class="mt-0.5 truncate text-[11.5px] font-semibold text-muted">
                                            {{ $a->strand?->name ?? 'General' }}@if($a->subStrand?->name) · {{ $a->subStrand->name }}@endif
                                        </p>
                                        <p class="mt-1 flex flex-wrap items-center gap-1.5 text-[10.5px] font-black">
                                            <x-ui.badge tone="neutral">{{ ucfirst($a->type) }}</x-ui.badge>
                                            <span class="text-faint">{{ $a->assessment_date?->format('d M Y') }}</span>
                                            <span class="text-faint">· {{ $a->scores->count() }} scores</span>
                                        </p>
                                    </div>
                                    <form method="POST" action="{{ route('teacher.assessments.destroy', $a) }}" onsubmit="return confirm('Delete this assessment and its scores?')">
                                        @csrf @method('DELETE')
                                        <button class="grid h-9 w-9 place-items-center rounded-xl text-rose-600 press hover:bg-rose-500/10" aria-label="Delete"><x-icon name="trash" class="h-4 w-4" /></button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="px-5 py-12 text-center text-[13px] font-bold text-muted">No assessments recorded yet.</li>
                        @endforelse
                    </ul>
                </x-ui.card>
            </div>
        </div>

        <script>
            const STRANDS = @json($strands);
            const strandSel = document.getElementById('strand_id');
            const subSel = document.getElementById('sub_strand_id');
            function fillSubs() {
                const strand = STRANDS.find(s => String(s.id) === strandSel.value);
                const subs = strand?.sub_strands || [];
                subSel.innerHTML = '<option value="">All / strand level</option>' +
                    subs.map(ss => `<option value="${ss.id}">${ss.code ? ss.code + ' · ' : ''}${ss.name}</option>`).join('');
            }
            strandSel?.addEventListener('change', fillSubs);
            fillSubs();
        </script>
    @endif
</x-layouts.portal>
