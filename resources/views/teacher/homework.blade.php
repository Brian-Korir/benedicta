<x-layouts.portal role="teacher">
    <div class="rise mb-5">
        <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Teacher · Homework</p>
        <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Set homework</h1>
        <p class="mt-1 text-sm text-muted">Assign practice and projects to a class. Learners and parents see the due date and instructions.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-5">
        <x-ui.card class="rise h-fit lg:sticky lg:top-20 lg:col-span-2" style="--d:60ms">
            <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="book-open" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> New homework</h2>
            <form method="POST" action="{{ route('teacher.homework.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="field-label" for="class_id">Class *</label>
                        <select id="class_id" name="class_id" required class="field">
                            <option value="">Select…</option>
                            @foreach ($classes as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="subject_id">Learning area *</label>
                        <select id="subject_id" name="subject_id" required class="field">
                            <option value="">Select…</option>
                            @foreach ($subjects as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="field-label" for="title">Title *</label>
                    <input id="title" name="title" required class="field" placeholder="e.g. Fractions worksheet 3">
                </div>
                <div>
                    <label class="field-label" for="instructions">Instructions</label>
                    <textarea id="instructions" name="instructions" rows="3" class="field" placeholder="Pages, questions, submission notes…"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="field-label" for="assigned_date">Assigned *</label>
                        <input id="assigned_date" type="date" name="assigned_date" required value="{{ now()->toDateString() }}" class="field">
                    </div>
                    <div>
                        <label class="field-label" for="due_date">Due date</label>
                        <input id="due_date" type="date" name="due_date" class="field">
                    </div>
                </div>
                <x-ui.button type="submit" variant="primary" block size="lg" icon="check">Assign homework</x-ui.button>
            </form>
        </x-ui.card>

        <div class="lg:col-span-3">
            <div class="space-y-3">
                @forelse ($homework as $hw)
                    <x-ui.card class="rise" style="--d:{{ ($loop->index % 6) * 50 }}ms">
                        <div class="flex items-start gap-3">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-500/10 text-brand-700 dark:text-brand-300"><x-icon name="book-open" class="h-5 w-5" /></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-[14.5px] font-black text-ink">{{ $hw->title }}</h3>
                                    <x-ui.badge tone="brand">{{ $hw->subject?->name }}</x-ui.badge>
                                    <x-ui.badge tone="neutral">{{ $hw->schoolClass?->name }}</x-ui.badge>
                                </div>
                                @if ($hw->instructions)
                                    <p class="mt-1 line-clamp-2 text-[12.5px] font-semibold leading-5 text-muted">{{ $hw->instructions }}</p>
                                @endif
                                <p class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11.5px] font-bold text-faint">
                                    <span class="inline-flex items-center gap-1"><x-icon name="calendar" class="h-3.5 w-3.5" /> Set {{ $hw->assigned_date?->format('d M') }}</span>
                                    @if ($hw->due_date)
                                        <span class="inline-flex items-center gap-1 text-amber-600 dark:text-amber-400"><x-icon name="clock" class="h-3.5 w-3.5" /> Due {{ $hw->due_date?->format('d M Y') }}</span>
                                    @endif
                                </p>
                            </div>
                            <form method="POST" action="{{ route('teacher.homework.destroy', $hw) }}" onsubmit="return confirm('Remove this homework?')">
                                @csrf @method('DELETE')
                                <button class="grid h-9 w-9 place-items-center rounded-xl text-rose-600 press hover:bg-rose-500/10" aria-label="Delete"><x-icon name="trash" class="h-4 w-4" /></button>
                            </form>
                        </div>
                    </x-ui.card>
                @empty
                    <x-ui.empty-state icon="book-open" title="No homework set" message="Create the first homework using the form." />
                @endforelse
            </div>
            <div class="mt-4">{{ $homework->links() }}</div>
        </div>
    </div>
</x-layouts.portal>
