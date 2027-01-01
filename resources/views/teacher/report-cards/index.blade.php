<x-layouts.portal role="teacher">
    @php
        $levelTone = ['EE' => 'success', 'ME' => 'info', 'AE' => 'warning', 'BE' => 'danger'];
    @endphp

    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Teacher · Reports</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Report cards</h1>
            <p class="mt-1 text-sm text-muted">Generate CBC report cards from published strand assessments and attendance, then print.</p>
        </div>
    </div>

    <x-ui.card class="rise mb-4" style="--d:60ms">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-end">
            <form method="GET" action="{{ route('teacher.report-cards') }}" class="grid flex-1 grid-cols-1 gap-2.5 sm:grid-cols-[1.4fr_1fr_auto]">
                <div>
                    <label class="field-label" for="class_id">Class</label>
                    <select id="class_id" name="class_id" class="field">
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}" @selected($classId == $c->id)>{{ $c->name }} · {{ $c->gradeLevel?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="term_id">Term</label>
                    <select id="term_id" name="term_id" class="field">
                        @foreach ($terms as $t)
                            <option value="{{ $t->id }}" @selected($termId == $t->id)>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <x-ui.button type="submit" variant="secondary" class="w-full">View</x-ui.button>
            </form>

            <form method="POST" action="{{ route('teacher.report-cards.generate') }}"
                  onsubmit="return confirm('Generate / refresh report cards for {{ $class?->name }} · {{ $term?->name }}?')">
                @csrf
                <input type="hidden" name="class_id" value="{{ $classId }}">
                <input type="hidden" name="term_id" value="{{ $termId }}">
                <x-ui.button type="submit" variant="primary" size="lg" icon="document-text" class="w-full lg:w-auto">Generate class cards</x-ui.button>
            </form>
        </div>
    </x-ui.card>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($cards as $card)
            <a href="{{ route('teacher.report-cards.show', $card) }}" class="rise group block rounded-2xl border border-line bg-surface p-4 shadow-soft transition press hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-pop">
                <div class="flex items-start gap-3">
                    <x-ui.avatar :name="$card->student?->full_name" size="lg" :tone="['info','success','warning','brand','purple'][$card->student_id % 5]" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[14.5px] font-black text-ink">{{ $card->student?->full_name }}</p>
                        <p class="truncate text-[11.5px] font-semibold text-muted">{{ $card->student?->admission_no }} · {{ $class?->name }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-1.5">
                            @if ($card->overall_level)
                                <x-ui.badge :tone="$levelTone[$card->overall_level] ?? 'neutral'">{{ $card->overall_level }}</x-ui.badge>
                            @endif
                            <span class="rounded-full bg-surface2 px-2.5 py-1 text-[11px] font-black tnum text-ink">Mean {{ $card->mean_score ?? '—' }}%</span>
                            <span class="rounded-full bg-surface2 px-2.5 py-1 text-[11px] font-black tnum text-muted">Att {{ $card->attendance_present }}/{{ $card->attendance_total }}</span>
                        </div>
                    </div>
                    <x-icon name="chevron-right" class="h-5 w-5 shrink-0 text-faint transition group-hover:translate-x-0.5 group-hover:text-brand-600" />
                </div>
            </a>
        @empty
            <div class="sm:col-span-2 xl:col-span-3">
                <x-ui.empty-state icon="document-text" title="No report cards yet" message="Record strand assessments and attendance, then choose a class and term and generate cards." />
            </div>
        @endforelse
    </div>
</x-layouts.portal>
