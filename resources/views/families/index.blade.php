<x-layouts.portal role="admin">
    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Admissions · Families</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Parents & siblings</h1>
            <p class="mt-1 text-sm text-muted">One parent/guardian can be linked to several learners — siblings stay grouped automatically.</p>
        </div>
        <x-ui.button href="{{ route('students.create') }}" variant="primary" icon="plus">Admit learner</x-ui.button>
    </div>

    <div class="mb-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
        {{-- Link learner to guardian --}}
        <x-ui.card class="rise" style="--d:60ms">
            <h2 class="mb-1 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="switch" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> Link learner to parent</h2>
            <p class="mb-4 text-[12px] font-semibold text-muted">Attach an existing learner (e.g. a sibling) to an existing guardian.</p>
            <form method="POST" action="{{ route('families.link') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="field-label" for="guardian_id">Parent / guardian *</label>
                    <select id="guardian_id" name="guardian_id" class="field" required>
                        <option value="">Select guardian…</option>
                        @foreach ($guardians as $g)
                            <option value="{{ $g->id }}">{{ $g->full_name }} · {{ $g->phone ?: 'no phone' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="field-label" for="student_id">Learner *</label>
                    <select id="student_id" name="student_id" class="field" required>
                        <option value="">Select learner…</option>
                        @foreach ($students as $s)
                            <option value="{{ $s->id }}">{{ $s->full_name }} · {{ $s->admission_no }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="relationship">Relationship</label>
                    <input id="relationship" name="relationship" class="field" placeholder="Father / Mother / Guardian">
                </div>
                <div class="flex items-end">
                    <x-ui.button type="submit" variant="primary" block icon="link">Link</x-ui.button>
                </div>
            </form>
        </x-ui.card>

        {{-- Add guardian --}}
        <x-ui.card class="rise" style="--d:120ms">
            <h2 class="mb-1 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="user-plus" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> Add guardian</h2>
            <p class="mb-4 text-[12px] font-semibold text-muted">Create a parent record first, then link learners to it.</p>
            <form method="POST" action="{{ route('families.store') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @csrf
                <div>
                    <label class="field-label" for="fg_first">First name *</label>
                    <input id="fg_first" name="first_name" class="field" required>
                </div>
                <div>
                    <label class="field-label" for="fg_last">Surname *</label>
                    <input id="fg_last" name="last_name" class="field" required>
                </div>
                <div>
                    <label class="field-label" for="fg_phone">Phone</label>
                    <input id="fg_phone" name="phone" class="field tnum" placeholder="07XX XXX XXX">
                </div>
                <div>
                    <label class="field-label" for="fg_rel">Relationship</label>
                    <input id="fg_rel" name="relationship" class="field" placeholder="Parent">
                </div>
                <div class="sm:col-span-2">
                    <label class="field-label" for="fg_email">Email</label>
                    <input id="fg_email" type="email" name="email" class="field">
                </div>
                <div class="sm:col-span-2">
                    <x-ui.button type="submit" variant="secondary" block icon="plus">Add guardian</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>

    {{-- Guardian cards --}}
    <div class="grid grid-cols-1 gap-3.5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($guardians as $g)
            <x-ui.card class="rise flex flex-col" style="--d:{{ ($loop->index % 6) * 50 }}ms">
                <div class="flex items-center gap-3">
                    <x-ui.avatar :name="$g->full_name" size="lg" tone="success" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[15px] font-black text-ink">{{ $g->full_name }}</p>
                        <p class="truncate text-[12px] font-semibold text-muted">{{ $g->relationship ?: 'Guardian' }} · <span class="tnum">{{ $g->phone ?: 'no phone' }}</span></p>
                    </div>
                    <x-ui.badge tone="brand">{{ $g->students_count }} {{ Str::plural('child', $g->students_count) }}</x-ui.badge>
                </div>

                <div class="mt-3 space-y-2 border-t border-line pt-3">
                    @foreach ($g->students as $child)
                        <a href="{{ route('students.show', $child) }}" class="flex items-center gap-2.5 rounded-xl px-1.5 py-1.5 transition hover:bg-surface2">
                            <x-ui.avatar :name="$child->full_name" size="xs" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-[13px] font-extrabold text-ink">{{ $child->full_name }}</span>
                                <span class="block truncate text-[11px] font-semibold text-faint">{{ $child->currentClass?->name ?? 'Unassigned' }} · {{ $child->admission_no }}</span>
                            </span>
                            <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-faint" />
                        </a>
                    @endforeach
                </div>
            </x-ui.card>
        @empty
            <div class="md:col-span-2 xl:col-span-3">
                <x-ui.empty-state icon="users" title="No guardians yet" message="Admit a learner with a parent, or add a guardian above." />
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $guardians->links() }}</div>
</x-layouts.portal>
