<x-layouts.portal role="admin">
    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Academics · Structure</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Classes & streams</h1>
            <p class="mt-1 text-sm text-muted">Organise PP1 → Grade 12 into streams and class sections for the academic year.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="space-y-4">
            {{-- Create / edit class --}}
            <x-ui.card>
                <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink">
                    <x-icon name="academic-cap" class="h-5 w-5 text-brand-600 dark:text-brand-400" />
                    {{ $editing ? 'Edit class' : 'New class' }}
                </h2>
                <form method="POST" action="{{ $editing ? route('classes.update', $editing) : route('classes.store') }}" class="space-y-3">
                    @csrf
                    @if ($editing) @method('PUT') @endif

                    <div>
                        <label class="field-label" for="name">Class name *</label>
                        <input id="name" name="name" class="field" required placeholder="e.g. Grade 7A"
                               value="{{ old('name', $editing?->name) }}">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="field-label" for="grade_level_id">Grade *</label>
                            <select id="grade_level_id" name="grade_level_id" class="field" required>
                                <option value="">Select…</option>
                                @foreach ($grades as $g)
                                    <option value="{{ $g->id }}" @selected((string) old('grade_level_id', $editing?->grade_level_id) === (string) $g->id)>{{ $g->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="field-label" for="stream_id">Stream</label>
                            <select id="stream_id" name="stream_id" class="field">
                                <option value="">None</option>
                                @foreach ($streams as $s)
                                    <option value="{{ $s->id }}" @selected((string) old('stream_id', $editing?->stream_id) === (string) $s->id)>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="field-label" for="academic_year_id">Academic year</label>
                        <select id="academic_year_id" name="academic_year_id" class="field">
                            @foreach ($years as $y)
                                <option value="{{ $y->id }}" @selected((string) old('academic_year_id', $editing?->academic_year_id ?? $currentYear?->id) === (string) $y->id)>{{ $y->name }}{{ $y->is_current ? ' (current)' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="class_teacher_name">Class teacher</label>
                        <input id="class_teacher_name" name="class_teacher_name" class="field" placeholder="Teacher name"
                               value="{{ old('class_teacher_name', $editing?->class_teacher_name) }}">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="field-label" for="room">Room</label>
                            <input id="room" name="room" class="field" value="{{ old('room', $editing?->room) }}">
                        </div>
                        <div>
                            <label class="field-label" for="capacity">Capacity</label>
                            <input id="capacity" type="number" min="1" name="capacity" class="field" value="{{ old('capacity', $editing?->capacity) }}">
                        </div>
                    </div>
                    <div class="flex gap-2 pt-1">
                        <x-ui.button type="submit" variant="primary" block icon="check">{{ $editing ? 'Update' : 'Create' }} class</x-ui.button>
                        @if ($editing)
                            <x-ui.button href="{{ route('classes.index') }}" variant="ghost">Cancel</x-ui.button>
                        @endif
                    </div>
                </form>
            </x-ui.card>

            {{-- Streams --}}
            <x-ui.card>
                <h2 class="mb-3 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="filter" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> Streams</h2>
                <form method="POST" action="{{ route('streams.store') }}" class="mb-3 flex gap-2">
                    @csrf
                    <input name="name" class="field !h-10" placeholder="New stream (e.g. East)" required>
                    <input name="code" class="field !h-10 w-20" placeholder="Code">
                    <x-ui.button type="submit" variant="secondary" size="icon" icon="plus" aria-label="Add stream" />
                </form>
                <ul class="space-y-1.5">
                    @foreach ($streams as $s)
                        <li class="rounded-xl border border-line">
                            <details>
                                <summary class="flex cursor-pointer list-none items-center gap-2 px-3 py-2.5">
                                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-500/10 text-[12px] font-black text-brand-700 dark:text-brand-300">{{ $s->code ?: strtoupper(substr($s->name, 0, 2)) }}</span>
                                    <span class="flex-1 text-[13.5px] font-extrabold text-ink">{{ $s->name }}</span>
                                    <span class="text-[11px] font-bold text-faint">{{ $s->classes_count ?? $s->classes()->count() }} cls</span>
                                    <x-icon name="chevron-down" class="h-4 w-4 text-faint" />
                                </summary>
                                <div class="flex items-center gap-2 border-t border-line px-3 py-2.5">
                                    <form method="POST" action="{{ route('streams.update', $s) }}" class="flex flex-1 gap-2">
                                        @csrf @method('PUT')
                                        <input name="name" value="{{ $s->name }}" class="field !h-9 text-[13px]">
                                        <input name="code" value="{{ $s->code }}" class="field !h-9 w-16 text-[13px]">
                                        <x-ui.button type="submit" variant="outline" size="sm">Save</x-ui.button>
                                    </form>
                                    <form method="POST" action="{{ route('streams.destroy', $s) }}" onsubmit="return confirm('Delete stream {{ $s->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="grid h-9 w-9 place-items-center rounded-xl text-rose-600 transition press hover:bg-rose-500/10" aria-label="Delete"><x-icon name="trash" class="h-4 w-4" /></button>
                                    </form>
                                </div>
                            </details>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        </div>

        {{-- Classes list --}}
        <x-ui.card :pad="false" class="lg:col-span-2">
            <div class="flex items-center justify-between p-4 pb-3 sm:p-5 sm:pb-3">
                <h2 class="text-[15px] font-black text-ink">All classes <span class="text-faint">({{ $classes->count() }})</span></h2>
            </div>
            <div class="thin-scroll overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-[13px]">
                    <thead>
                        <tr class="border-y border-line text-[10.5px] font-black uppercase tracking-wider text-faint">
                            <th class="px-5 py-3">Class</th>
                            <th class="px-3 py-3">Grade</th>
                            <th class="px-3 py-3">Teacher</th>
                            <th class="px-3 py-3">Room</th>
                            <th class="px-3 py-3 text-center">Learners</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($classes as $c)
                            <tr class="transition hover:bg-surface2/50">
                                <td class="px-5 py-3">
                                    <p class="whitespace-nowrap font-extrabold text-ink">{{ $c->name }}</p>
                                    <p class="whitespace-nowrap text-[11px] font-semibold text-faint">{{ $c->stream?->name ?? 'No stream' }} · {{ $c->academicYear?->name }}</p>
                                </td>
                                <td class="px-3 py-3 font-bold text-muted">{{ $c->gradeLevel?->name }}</td>
                                <td class="px-3 py-3 font-semibold text-muted">{{ $c->class_teacher_name ?: '—' }}</td>
                                <td class="px-3 py-3 font-semibold text-muted">{{ $c->room ?: '—' }}</td>
                                <td class="px-3 py-3 text-center">
                                    <x-ui.badge tone="brand">{{ $c->students_count }}</x-ui.badge>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('classes.index', ['edit' => $c->id]) }}" class="grid h-9 w-9 place-items-center rounded-xl border border-line text-muted press hover:border-brand-400 hover:text-brand-700" aria-label="Edit"><x-icon name="cog" class="h-4 w-4" /></a>
                                        <form method="POST" action="{{ route('classes.destroy', $c) }}" onsubmit="return confirm('Delete class {{ $c->name }}?')">
                                            @csrf @method('DELETE')
                                            <button class="grid h-9 w-9 place-items-center rounded-xl border border-line text-rose-600 press hover:bg-rose-500/10" aria-label="Delete"><x-icon name="x" class="h-4 w-4" /></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-14 text-center text-sm font-bold text-muted">No classes yet — create the first one.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
</x-layouts.portal>
