<x-layouts.portal role="admin">
    @php
        $statusTone = ['active' => 'success', 'transferred_out' => 'warning', 'graduated' => 'info', 'expelled' => 'danger', 'archived' => 'neutral'];
        $siblings = $student->guardians
            ->flatMap(fn ($g) => $g->students)
            ->unique('id')
            ->reject(fn ($s) => $s->id === $student->id);
    @endphp

    <div class="rise mb-5">
        <a href="{{ route('students.index') }}" class="mb-1 inline-flex items-center gap-1 text-[12px] font-extrabold text-brand-700 dark:text-brand-300">
            <x-icon name="chevron-right" class="h-3.5 w-3.5 rotate-180" /> Back to learners
        </a>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3.5">
                <x-ui.avatar :name="$student->full_name" size="xl" :tone="['info','success','warning','brand','purple'][$student->id % 5]" />
                <div>
                    <h1 class="text-2xl font-black tracking-tight sm:text-[28px]">{{ $student->full_name }}</h1>
                    <p class="mt-0.5 flex flex-wrap items-center gap-2 text-[13px] font-semibold text-muted">
                        <span class="tnum">{{ $student->admission_no }}</span>
                        <span>·</span><span>{{ $student->currentClass?->name ?? 'Unassigned' }}</span>
                        <x-ui.badge :tone="$statusTone[$student->status] ?? 'neutral'">{{ str_replace('_', ' ', $student->status) }}</x-ui.badge>
                    </p>
                </div>
            </div>
            <div class="flex gap-2">
                <x-ui.button href="{{ route('families.index') }}" variant="outline" icon="users">Family</x-ui.button>
                <x-ui.button href="{{ route('transfers.index') }}" variant="primary" icon="switch">Transfer</x-ui.button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            {{-- Learner details --}}
            <x-ui.card>
                <h2 class="mb-4 text-[15px] font-black text-ink">Learner information</h2>
                <dl class="grid grid-cols-2 gap-x-4 gap-y-3.5 sm:grid-cols-3">
                    @foreach ([
                        'Gender' => $student->gender,
                        'Date of birth' => $student->date_of_birth?->format('d M Y') . ' (' . $student->age . ' yrs)',
                        'UPI / NEMIS' => $student->upi_no ?: '—',
                        'Birth cert no.' => $student->birth_certificate_no ?: '—',
                        'Nationality' => $student->nationality,
                        'County' => $student->county ?: '—',
                        'Boarding' => ucfirst($student->boarding_status),
                        'Admission date' => $student->admission_date?->format('d M Y'),
                        'Previous school' => $student->previous_school ?: '—',
                        'Address' => $student->address ?: '—',
                    ] as $label => $value)
                        <div class="{{ in_array($label, ['Address','Previous school']) ? 'col-span-2 sm:col-span-3' : '' }}">
                            <dt class="text-[10.5px] font-black uppercase tracking-wide text-faint">{{ $label }}</dt>
                            <dd class="mt-0.5 text-[13.5px] font-bold text-ink">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </x-ui.card>

            {{-- Guardians & siblings --}}
            <x-ui.card>
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-[15px] font-black text-ink">Parent / guardian & siblings</h2>
                    <a href="{{ route('families.index') }}" class="text-[12px] font-black text-brand-700 dark:text-brand-300">Manage family →</a>
                </div>
                <div class="space-y-2.5">
                    @forelse ($student->guardians as $g)
                        <div class="flex items-center gap-3 rounded-2xl border border-line p-3">
                            <x-ui.avatar :name="$g->full_name" size="md" tone="success" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[14px] font-extrabold text-ink">{{ $g->full_name }}
                                    <span class="ml-1 text-[11px] font-bold text-brand-700 dark:text-brand-300">{{ $g->pivot?->relationship ?? $g->relationship }}</span>
                                </p>
                                <p class="truncate text-[11.5px] font-semibold text-muted tnum">{{ $g->phone ?: 'No phone' }} · {{ $g->email ?: 'No email' }}</p>
                            </div>
                            @if ($g->pivot?->is_primary_contact)
                                <x-ui.badge tone="brand">Primary</x-ui.badge>
                            @endif
                        </div>
                    @empty
                        <x-ui.empty-state icon="users" title="No guardian linked" message="Link a parent/guardian from the Families page." />
                    @endforelse

                    @if ($siblings->count())
                        <div class="rounded-2xl bg-surface2/60 p-3">
                            <p class="mb-2 text-[11px] font-black uppercase tracking-wide text-faint">Siblings in school</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($siblings as $sib)
                                    <a href="{{ route('students.show', $sib) }}" class="inline-flex items-center gap-2 rounded-full border border-line bg-surface px-3 py-1.5 text-[12px] font-extrabold text-ink press hover:border-brand-400">
                                        <x-ui.avatar :name="$sib->full_name" size="xs" />
                                        {{ $sib->full_name }} · {{ $sib->currentClass?->name ?? '—' }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </x-ui.card>

            {{-- Transfer history --}}
            <x-ui.card>
                <h2 class="mb-4 text-[15px] font-black text-ink">Transfer history</h2>
                @if ($student->transfers->count())
                    <ol class="space-y-3">
                        @foreach ($student->transfers as $t)
                            <li class="flex gap-3">
                                <span class="mt-1 grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-brand-500/10 text-brand-700 dark:text-brand-300"><x-icon name="switch" class="h-4 w-4" /></span>
                                <div class="min-w-0 flex-1 rounded-2xl border border-line p-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-[13.5px] font-extrabold capitalize text-ink">{{ $t->type }} transfer</p>
                                        <span class="text-[11px] font-bold text-faint tnum">{{ $t->transfer_date?->format('d M Y') }}</span>
                                    </div>
                                    <p class="mt-0.5 text-[12px] font-semibold text-muted">
                                        @if ($t->type === 'internal')
                                            {{ $t->fromClass?->name ?? '—' }} → <strong class="text-ink">{{ $t->toClass?->name ?? '—' }}</strong>
                                        @elseif ($t->type === 'outgoing')
                                            To <strong class="text-ink">{{ $t->to_school_name }}</strong>
                                        @else
                                            From <strong class="text-ink">{{ $t->from_school_name }}</strong>
                                        @endif
                                        @if ($t->reason) · {{ $t->reason }} @endif
                                    </p>
                                    @if ($t->reference_no)
                                        <p class="mt-0.5 text-[11px] font-bold text-faint">Ref: {{ $t->reference_no }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="text-[13px] font-semibold text-muted">No transfers recorded.</p>
                @endif
            </x-ui.card>
        </div>

        {{-- Right rail --}}
        <div class="space-y-4">
            <x-ui.card>
                <h2 class="mb-3 text-[15px] font-black text-ink">Placement</h2>
                <div class="space-y-2.5 text-[13px]">
                    <div class="flex justify-between gap-3"><span class="font-bold text-faint">Class</span><span class="text-right font-extrabold text-ink">{{ $student->currentClass?->name ?? 'Unassigned' }}</span></div>
                    <div class="flex justify-between gap-3"><span class="font-bold text-faint">Room</span><span class="font-bold text-ink">{{ $student->currentClass?->room ?? '—' }}</span></div>
                    <div class="flex justify-between gap-3"><span class="font-bold text-faint">Class teacher</span><span class="font-bold text-ink">{{ $student->currentClass?->class_teacher_name ?? '—' }}</span></div>
                    <div class="flex justify-between gap-3"><span class="font-bold text-faint">Boarding</span><span class="font-bold text-ink">{{ ucfirst($student->boarding_status) }}</span></div>
                </div>
                <x-ui.button href="{{ route('transfers.index') }}" variant="outline" block class="mt-4" icon="switch">Move / transfer</x-ui.button>
            </x-ui.card>

            <x-ui.card class="bg-gradient-to-br from-brand-700 to-brand-900 text-white">
                <p class="text-[11px] font-black uppercase tracking-[0.16em] text-white/70">KEMIS check</p>
                <p class="mt-1.5 text-[13px] font-bold leading-5 text-white/90">Export the learner register with data-quality flags for UPI, birth certificate and guardian phone validation.</p>
                <x-ui.button href="{{ route('data.export') }}" variant="white" size="sm" block class="mt-3" icon="download">Export KEMIS register</x-ui.button>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
