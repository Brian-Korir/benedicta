<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Report Card · {{ $reportCard->student?->full_name }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4; margin: 12mm; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            .sheet { box-shadow: none !important; border: 0 !important; margin: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-200 p-3 font-sans text-slate-900 sm:p-8">
    @php
        $levelMeta = [
            'EE' => ['Exceeding Expectations', '#059669'],
            'ME' => ['Meeting Expectations', '#0284c7'],
            'AE' => ['Approaching Expectations', '#d97706'],
            'BE' => ['Below Expectations', '#e11d48'],
        ];
        $levelColor = $levelMeta[$reportCard->overall_level][1] ?? '#0f766e';
        $attPct = $reportCard->attendance_total ? round($reportCard->attendance_present / $reportCard->attendance_total * 100) : 0;
    @endphp

    <div class="no-print mx-auto mb-4 flex max-w-[820px] items-center justify-between gap-3">
        <a href="{{ route('teacher.report-cards') }}" class="inline-flex h-11 items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 text-sm font-extrabold text-slate-700">← Back</a>
        <button onclick="window.print()" class="inline-flex h-11 items-center gap-2 rounded-xl bg-teal-700 px-5 text-sm font-extrabold text-white">Print / Save PDF</button>
    </div>

    <div class="sheet mx-auto max-w-[820px] rounded-2xl border border-slate-200 bg-white p-7 shadow-xl sm:p-10">
        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between gap-4 border-b-4 border-teal-700 pb-5">
            <div class="flex items-center gap-3.5">
                <div class="grid h-16 w-16 place-items-center rounded-2xl bg-gradient-to-br from-teal-400 to-teal-800 text-3xl font-black text-white">B</div>
                <div>
                    <h1 class="text-2xl font-black tracking-tight text-slate-900">{{ $reportCard->school?->name ?? 'Benedicta Academy' }}</h1>
                    <p class="text-[12px] font-semibold text-slate-500">{{ $reportCard->school?->physical_address ?? 'P.O. Box, Nakuru' }} · {{ $reportCard->school?->phone ?? '' }} · {{ $reportCard->school?->email ?? '' }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-[11px] font-black uppercase tracking-[0.25em] text-teal-700">CBC Report Card</p>
                <p class="text-[13px] font-extrabold text-slate-700">{{ $reportCard->term?->name }} · {{ $reportCard->term?->academicYear?->name ?? now()->year }}</p>
            </div>
        </div>

        {{-- Learner bio --}}
        <div class="mt-5 grid grid-cols-2 gap-x-6 gap-y-3 rounded-2xl bg-slate-50 p-4 text-[13px] sm:grid-cols-4">
            <div><p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Learner</p><p class="font-black text-slate-900">{{ $reportCard->student?->full_name }}</p></div>
            <div><p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Admission no.</p><p class="font-extrabold text-slate-800">{{ $reportCard->student?->admission_no }}</p></div>
            <div><p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Class</p><p class="font-extrabold text-slate-800">{{ $reportCard->student?->currentClass?->name ?? '—' }}</p></div>
            <div><p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Gender</p><p class="font-extrabold text-slate-800">{{ $reportCard->student?->gender ?? '—' }}</p></div>
        </div>

        {{-- Subjects --}}
        <table class="mt-5 w-full border-collapse text-left text-[13px]">
            <thead>
                <tr class="bg-teal-800 text-white">
                    <th class="rounded-l-lg px-4 py-2.5 text-[11px] font-black uppercase tracking-wide">Learning area</th>
                    <th class="px-3 py-2.5 text-center text-[11px] font-black uppercase tracking-wide">Score %</th>
                    <th class="px-3 py-2.5 text-center text-[11px] font-black uppercase tracking-wide">Level</th>
                    <th class="rounded-r-lg px-4 py-2.5 text-[11px] font-black uppercase tracking-wide">Teacher comment</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reportCard->subjects as $row)
                    <tr class="border-b border-slate-100 align-top">
                        <td class="px-4 py-2.5 font-extrabold text-slate-800">{{ $row->subject_name }}</td>
                        <td class="px-3 py-2.5 text-center font-black tnum text-slate-900">{{ $row->score !== null ? number_format((float) $row->score, 1) : '—' }}</td>
                        <td class="px-3 py-2.5 text-center">
                            @if ($row->level)
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-black text-white" style="background: {{ $levelMeta[$row->level][1] ?? '#0f766e' }}">{{ $row->level }}</span>
                            @else — @endif
                        </td>
                        <td class="px-4 py-2.5 text-[12px] font-semibold leading-5 text-slate-500">{{ $row->comment }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-[13px] font-bold text-slate-400">No assessment scores were found for this term.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{-- Summary --}}
        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 p-4 text-center">
                <p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Mean score</p>
                <p class="mt-1 text-2xl font-black tnum text-slate-900">{{ $reportCard->mean_score ?? '—' }}<span class="text-sm text-slate-400">%</span></p>
            </div>
            <div class="rounded-2xl border border-slate-200 p-4 text-center">
                <p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Overall level</p>
                <p class="mt-1 text-2xl font-black" style="color: {{ $levelColor }}">{{ $reportCard->overall_level ?? '—' }}</p>
                <p class="text-[10px] font-bold text-slate-400">{{ $levelMeta[$reportCard->overall_level][0] ?? '' }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 p-4 text-center">
                <p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Attendance</p>
                <p class="mt-1 text-2xl font-black tnum text-slate-900">{{ $attPct }}<span class="text-sm text-slate-400">%</span></p>
                <p class="text-[10px] font-bold text-slate-400">{{ $reportCard->attendance_present }}/{{ $reportCard->attendance_total }} days present</p>
            </div>
            <div class="rounded-2xl border border-slate-200 p-4 text-center">
                <p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Days not present</p>
                <p class="mt-1 text-2xl font-black tnum text-rose-600">{{ max(0, $reportCard->attendance_total - $reportCard->attendance_present) }}</p>
            </div>
        </div>

        {{-- Comments --}}
        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Class teacher’s comment</p>
                <p class="mt-1 min-h-[48px] text-[12.5px] font-semibold leading-5 text-slate-700">{{ $reportCard->teacher_comment }}</p>
                <div class="mt-4 border-t border-slate-300 pt-1 text-[11px] font-bold text-slate-400">Class teacher signature &amp; date</div>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4">
                <p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Head teacher’s comment</p>
                <p class="mt-1 min-h-[48px] text-[12.5px] font-semibold leading-5 text-slate-700">{{ $reportCard->head_comment ?? 'Promoted to the next grade.' }}</p>
                <div class="mt-4 border-t border-slate-300 pt-1 text-[11px] font-bold text-slate-400">Head teacher signature &amp; school stamp</div>
            </div>
        </div>

        {{-- Grading key --}}
        <div class="mt-5 flex flex-wrap items-center justify-center gap-x-5 gap-y-1.5 rounded-xl border border-slate-200 px-4 py-2.5 text-[10.5px] font-black text-slate-500">
            <span class="uppercase tracking-widest text-slate-400">CBC scale:</span>
            <span><b class="text-emerald-600">EE</b> Exceeding (80–100)</span>
            <span><b class="text-sky-600">ME</b> Meeting (60–79)</span>
            <span><b class="text-amber-600">AE</b> Approaching (40–59)</span>
            <span><b class="text-rose-600">BE</b> Below (0–39)</span>
        </div>

        <p class="mt-4 text-center text-[10.5px] font-bold uppercase tracking-[0.25em] text-teal-700">Benedicta School OS · CBC/CBE Report · Generated {{ $reportCard->created_at?->format('d M Y') }}</p>
    </div>
</body>
</html>
