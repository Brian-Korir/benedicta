<x-layouts.portal role="admin">
    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <a href="{{ route('students.index') }}" class="mb-1 inline-flex items-center gap-1 text-[12px] font-extrabold text-brand-700 dark:text-brand-300">
                <x-icon name="chevron-right" class="h-3.5 w-3.5 rotate-180" /> Back to learners
            </a>
            <h1 class="text-2xl font-black tracking-tight sm:text-[30px]">Admit a learner</h1>
            <p class="mt-1 text-sm text-muted">Capture learner, class placement and parent/guardian. Re-using a guardian phone links siblings automatically.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('students.store') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        @csrf

        {{-- Learner --}}
        <x-ui.card class="lg:col-span-2">
            <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="user-plus" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> Learner details</h2>
            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                <div>
                    <label class="field-label" for="first_name">First name *</label>
                    <input id="first_name" name="first_name" value="{{ old('first_name') }}" class="field" required>
                    @error('first_name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="field-label" for="middle_name">Middle name</label>
                    <input id="middle_name" name="middle_name" value="{{ old('middle_name') }}" class="field">
                </div>
                <div>
                    <label class="field-label" for="last_name">Surname / Last name *</label>
                    <input id="last_name" name="last_name" value="{{ old('last_name') }}" class="field" required>
                    @error('last_name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="field-label" for="gender">Gender *</label>
                        <select id="gender" name="gender" class="field" required>
                            <option value="">Select…</option>
                            <option value="Male" @selected(old('gender') === 'Male')>Male</option>
                            <option value="Female" @selected(old('gender') === 'Female')>Female</option>
                        </select>
                        @error('gender') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="field-label" for="date_of_birth">Date of birth *</label>
                        <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="field" required>
                        @error('date_of_birth') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label class="field-label" for="upi_no">KEMIS / NEMIS UPI</label>
                    <input id="upi_no" name="upi_no" value="{{ old('upi_no') }}" class="field tnum" placeholder="e.g. UPI1234567">
                </div>
                <div>
                    <label class="field-label" for="birth_certificate_no">Birth certificate no.</label>
                    <input id="birth_certificate_no" name="birth_certificate_no" value="{{ old('birth_certificate_no') }}" class="field tnum">
                </div>
                <div>
                    <label class="field-label" for="nationality">Nationality</label>
                    <input id="nationality" name="nationality" value="{{ old('nationality', 'Kenyan') }}" class="field">
                </div>
                <div>
                    <label class="field-label" for="county">County</label>
                    <input id="county" name="county" value="{{ old('county') }}" class="field" placeholder="e.g. Nakuru">
                </div>
                <div class="sm:col-span-2">
                    <label class="field-label" for="address">Postal / home address</label>
                    <input id="address" name="address" value="{{ old('address') }}" class="field">
                </div>
                <div>
                    <label class="field-label" for="boarding_status">Boarding status</label>
                    <select id="boarding_status" name="boarding_status" class="field">
                        <option value="day" @selected(old('boarding_status', 'day') === 'day')>Day scholar</option>
                        <option value="boarding" @selected(old('boarding_status') === 'boarding')>Boarding</option>
                    </select>
                </div>
                <div>
                    <label class="field-label" for="previous_school">Previous school (if transfer-in)</label>
                    <input id="previous_school" name="previous_school" value="{{ old('previous_school') }}" class="field">
                </div>
            </div>
        </x-ui.card>

        <div class="space-y-4">
            {{-- Placement --}}
            <x-ui.card>
                <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="academic-cap" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> Placement</h2>
                <div class="space-y-3.5">
                    <div>
                        <label class="field-label" for="current_class_id">Class / stream</label>
                        <select id="current_class_id" name="current_class_id" class="field">
                            <option value="">Unassigned</option>
                            @foreach ($classes as $c)
                                <option value="{{ $c->id }}" @selected((string) old('current_class_id') === (string) $c->id)>{{ $c->name }}@if($c->room) · {{ $c->room }}@endif</option>
                            @endforeach
                        </select>
                        @error('current_class_id') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="field-label" for="admission_date">Admission date</label>
                        <input id="admission_date" type="date" name="admission_date" value="{{ old('admission_date', now()->toDateString()) }}" class="field">
                    </div>
                </div>
            </x-ui.card>

            {{-- Guardian --}}
            <x-ui.card>
                <h2 class="mb-1 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="users" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> Parent / guardian</h2>
                <p class="mb-4 text-[11.5px] font-semibold text-muted">Choose an existing parent to link a sibling, or add a new one.</p>
                <div class="space-y-3.5">
                    <div>
                        <label class="field-label" for="guardian_id">Existing guardian</label>
                        <select id="guardian_id" name="guardian_id" class="field">
                            <option value="">— Add new guardian —</option>
                            @foreach ($guardians as $g)
                                <option value="{{ $g->id }}" @selected((string) old('guardian_id') === (string) $g->id)>{{ $g->full_name }} · {{ $g->phone ?: 'no phone' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="field-label" for="guardian_first_name">First name</label>
                            <input id="guardian_first_name" name="guardian_first_name" value="{{ old('guardian_first_name') }}" class="field">
                        </div>
                        <div>
                            <label class="field-label" for="guardian_last_name">Surname</label>
                            <input id="guardian_last_name" name="guardian_last_name" value="{{ old('guardian_last_name') }}" class="field">
                        </div>
                    </div>
                    <div>
                        <label class="field-label" for="guardian_phone">Phone (used to link siblings)</label>
                        <input id="guardian_phone" name="guardian_phone" value="{{ old('guardian_phone') }}" class="field tnum" placeholder="07XX XXX XXX">
                    </div>
                    <div>
                        <label class="field-label" for="guardian_email">Email</label>
                        <input id="guardian_email" type="email" name="guardian_email" value="{{ old('guardian_email') }}" class="field">
                    </div>
                    <div>
                        <label class="field-label" for="guardian_relationship">Relationship</label>
                        <select id="guardian_relationship" name="guardian_relationship" class="field">
                            @foreach (['Parent','Father','Mother','Guardian','Sponsor','Relative'] as $rel)
                                <option value="{{ $rel }}" @selected(old('guardian_relationship', 'Parent') === $rel)>{{ $rel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </x-ui.card>

            <div class="flex flex-col gap-2">
                <x-ui.button type="submit" variant="primary" size="lg" icon="check" block>Admit learner</x-ui.button>
                <x-ui.button href="{{ route('students.index') }}" variant="ghost" block>Cancel</x-ui.button>
            </div>
        </div>
    </form>
</x-layouts.portal>
