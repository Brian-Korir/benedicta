<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt {{ $payment->receipt_no }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print { .no-print { display: none !important; } body { background: #fff !important; } .receipt-shadow { box-shadow: none !important; border: 0 !important; } }
    </style>
</head>
<body class="min-h-screen bg-slate-100 p-4 font-sans text-slate-900 sm:p-8">
    <div class="no-print mx-auto mb-4 flex max-w-[800px] items-center justify-between gap-3">
        <a href="{{ url()->previous() }}" class="inline-flex h-11 items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 text-sm font-extrabold text-slate-700">← Back</a>
        <button onclick="window.print()" class="inline-flex h-11 items-center gap-2 rounded-xl bg-teal-700 px-5 text-sm font-extrabold text-white">Print receipt</button>
    </div>

    <div class="receipt-shadow mx-auto max-w-[800px] rounded-2xl border border-slate-200 bg-white p-7 shadow-xl sm:p-10">
        {{-- Header --}}
        <div class="flex flex-wrap items-start justify-between gap-4 border-b-2 border-teal-700 pb-5">
            <div class="flex items-center gap-3">
                <div class="grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-br from-teal-400 to-teal-800 text-2xl font-black text-white">B</div>
                <div>
                    <h1 class="text-xl font-black tracking-tight text-slate-900">{{ $payment->school?->name ?? 'Benedicta Academy' }}</h1>
                    <p class="text-[12px] font-semibold text-slate-500">{{ $payment->school?->physical_address ?? 'P.O. Box 0000, Nakuru' }} · {{ $payment->school?->phone ?? '' }} · {{ $payment->school?->email ?? '' }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-[11px] font-black uppercase tracking-[0.2em] text-teal-700">Official Receipt</p>
                <p class="text-lg font-black text-slate-900">{{ $payment->receipt_no }}</p>
            </div>
        </div>

        {{-- Meta --}}
        <div class="grid grid-cols-2 gap-4 py-5 text-[13px] sm:grid-cols-4">
            <div><p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Date</p><p class="font-extrabold">{{ $payment->payment_date?->format('d M Y') }}</p></div>
            <div><p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Method</p><p class="font-extrabold uppercase">{{ $payment->method }}</p></div>
            <div><p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Reference</p><p class="font-extrabold tnum">{{ $payment->reference ?: '—' }}</p></div>
            <div><p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Received by</p><p class="font-extrabold">{{ $payment->received_by ?? 'Bursar' }}</p></div>
        </div>

        <div class="rounded-2xl bg-slate-50 p-4">
            <p class="text-[10px] font-black uppercase tracking-wide text-slate-400">Received from</p>
            <p class="text-[16px] font-black text-slate-900">{{ $payment->student?->full_name }}</p>
            <p class="text-[12.5px] font-semibold text-slate-500 tnum">{{ $payment->student?->admission_no }} · {{ $payment->student?->currentClass?->name ?? '' }} · {{ $payment->payer_phone ?: '' }}</p>
        </div>

        {{-- Allocations --}}
        <table class="mt-5 w-full text-left text-[13px]">
            <thead>
                <tr class="border-b border-slate-200 text-[10.5px] font-black uppercase tracking-wider text-slate-400">
                    <th class="py-2.5">Invoice / allocation</th>
                    <th class="py-2.5 text-right">Amount (KES)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($payment->allocations as $a)
                    <tr>
                        <td class="py-3 font-bold text-slate-700">
                            {{ $a->invoice?->invoice_no ?? 'Invoice' }}
                            <span class="block text-[11px] font-semibold text-slate-400">Fee payment allocation</span>
                        </td>
                        <td class="py-3 text-right font-black tnum text-slate-900">{{ number_format((float) $a->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="py-3 font-bold text-slate-700">Payment on account</td>
                        <td class="py-3 text-right font-black tnum">{{ number_format((float) $payment->amount, 2) }}</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-slate-900">
                    <td class="pt-3 text-[14px] font-black uppercase">Total received</td>
                    <td class="pt-3 text-right text-[18px] font-black tnum text-teal-700">KES {{ number_format((float) $payment->amount, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="mt-8 flex flex-wrap items-end justify-between gap-4 border-t border-dashed border-slate-300 pt-5">
            <p class="max-w-sm text-[11.5px] font-semibold leading-5 text-slate-500">
                This is a system-generated receipt for school fees. Please retain it for reference.
                @if ($payment->method === 'mpesa') M-Pesa transactions are reconciled automatically. @endif
            </p>
            <div class="text-center">
                <div class="h-10 w-40 border-b border-slate-400"></div>
                <p class="mt-1 text-[11px] font-bold text-slate-500">Bursar / Authorised signature</p>
            </div>
        </div>

        <p class="mt-6 text-center text-[10.5px] font-bold uppercase tracking-[0.25em] text-teal-700">Thank you · Benedicta School OS</p>
    </div>
</body>
</html>
