<x-layouts.portal role="admin">
    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Data · Bulk operations</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">Excel import & KEMIS export</h1>
            <p class="mt-1 text-sm text-muted">Bulk-onboard learners with parent links, then export a KEMIS/NEMIS-ready register with validation flags.</p>
        </div>
        <x-ui.badge tone="brand" class="!px-3 !py-1.5 !text-[12px]">{{ number_format($learnerCount) }} learners</x-ui.badge>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        {{-- Import --}}
        <x-ui.card class="rise flex flex-col" style="--d:60ms">
            <div class="mb-3 flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-500/10 text-brand-700 dark:text-brand-300"><x-icon name="download" class="h-6 w-6 rotate-180" /></span>
                <div>
                    <h2 class="text-[16px] font-black text-ink">Bulk import learners</h2>
                    <p class="text-[12px] font-semibold text-muted">.xlsx, .xls or .csv · up to 10 MB</p>
                </div>
            </div>

            <ol class="mb-4 space-y-1.5 rounded-2xl bg-surface2/60 p-3.5 text-[12.5px] font-semibold text-muted">
                <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand-700 text-[10px] font-black text-white">1</span> Download the template and fill learner + guardian columns.</li>
                <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand-700 text-[10px] font-black text-white">2</span> Use the same guardian phone for siblings — they link automatically.</li>
                <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand-700 text-[10px] font-black text-white">3</span> Grade (e.g. “Grade 7” / “PP2”) and Stream (e.g. “A”) map to classes.</li>
                <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand-700 text-[10px] font-black text-white">4</span> Re-importing the same Admission no. or UPI updates the learner.</li>
            </ol>

            <form method="POST" action="{{ route('data.import') }}" enctype="multipart/form-data" class="mt-auto space-y-3">
                @csrf
                <input type="file" name="file" required accept=".xlsx,.xls,.csv"
                       class="field h-auto py-2 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-700 file:px-3 file:py-2 file:text-[12px] file:font-black file:text-white">
                @error('file') <p class="field-error">{{ $message }}</p> @enderror
                <div class="flex flex-wrap gap-2">
                    <x-ui.button type="submit" variant="primary" icon="download" class="[&_svg]:rotate-180">Upload & import</x-ui.button>
                    <x-ui.button href="{{ route('data.template') }}" variant="outline" icon="document-text">Template</x-ui.button>
                </div>
            </form>
        </x-ui.card>

        {{-- Export --}}
        <x-ui.card class="rise flex flex-col bg-gradient-to-br from-brand-700 to-brand-900 text-white" style="--d:120ms">
            <div class="mb-3 flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white/15"><x-icon name="document-text" class="h-6 w-6" /></span>
                <div>
                    <h2 class="text-[16px] font-black">KEMIS learner register</h2>
                    <p class="text-[12px] font-semibold text-white/75">Excel (.xlsx) · all learners</p>
                </div>
            </div>
            <p class="mb-4 text-[13px] font-semibold leading-6 text-white/85">
                Exports UPI, admission no., names, gender, DOB, birth certificate, nationality, county,
                grade/stream/class, boarding, guardian contacts and a <strong>KEMIS_Check_Flags</strong> column
                highlighting missing UPI/birth-cert/guardian phone, duplicates and unassigned classes.
            </p>
            <div class="mt-auto flex flex-wrap gap-2">
                <x-ui.button href="{{ route('data.export') }}" variant="white" size="lg" icon="download">Export KEMIS register</x-ui.button>
                <x-ui.button href="{{ route('data.template') }}" size="lg" class="!bg-white/10 !text-white ring-1 ring-white/30 hover:!bg-white/20" icon="document-text">Download template</x-ui.button>
            </div>
        </x-ui.card>
    </div>

    {{-- Recent batches --}}
    <x-ui.card :pad="false" class="rise mt-4" style="--d:180ms">
        <div class="flex items-center justify-between p-4 pb-3 sm:p-5 sm:pb-3">
            <h2 class="text-[15px] font-black text-ink">Recent imports</h2>
        </div>
        <ul class="divide-y divide-line">
            @forelse ($batches as $b)
                <li class="px-4 py-3.5 sm:px-5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="grid h-10 w-10 place-items-center rounded-2xl {{ $b->status === 'failed' ? 'bg-rose-500/10 text-rose-600' : 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' }}">
                            <x-icon name="{{ $b->status === 'failed' ? 'alert' : 'check-circle' }}" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $b->original_name ?: 'Import' }}</p>
                            <p class="text-[11px] font-bold text-faint">{{ $b->created_at?->format('d M Y H:i') }} · {{ ucfirst($b->status) }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-black">
                            <x-ui.badge tone="success">+{{ $b->created_count }} new</x-ui.badge>
                            <x-ui.badge tone="info">{{ $b->updated_count }} updated</x-ui.badge>
                            <x-ui.badge tone="brand">{{ $b->linked_count }} linked</x-ui.badge>
                            @if ($b->skipped_count)
                                <x-ui.badge tone="danger">{{ $b->skipped_count }} skipped</x-ui.badge>
                            @endif
                        </div>
                    </div>
                    @if (!empty($b->errors))
                        <details class="mt-2 rounded-xl bg-rose-500/5 px-3 py-2">
                            <summary class="cursor-pointer text-[11.5px] font-black text-rose-700 dark:text-rose-300">{{ count($b->errors) }} row issue(s) — view</summary>
                            <ul class="mt-1.5 space-y-1 text-[11.5px] font-semibold text-rose-700/90 dark:text-rose-300/90">
                                @foreach (array_slice($b->errors, 0, 8) as $e)
                                    <li>Row {{ $e['row'] ?? '?' }}: {{ $e['error'] ?? '' }}</li>
                                @endforeach
                            </ul>
                        </details>
                    @endif
                </li>
            @empty
                <li class="px-5 py-12">
                    <x-ui.empty-state icon="document-text" title="No imports yet" message="Download the template, fill it, and upload your first bulk import." />
                </li>
            @endforelse
        </ul>
    </x-ui.card>
</x-layouts.portal>
