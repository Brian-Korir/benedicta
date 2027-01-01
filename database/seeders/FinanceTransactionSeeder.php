<?php

namespace Database\Seeders;

use App\Models\Bursary;
use App\Models\Invoice;
use App\Models\MpesaTransaction;
use App\Models\Payment;
use App\Models\Student;
use App\Services\FinanceService;
use App\Services\MpesaService;
use App\Support\SchoolContext;
use Illuminate\Database\Seeder;

class FinanceTransactionSeeder extends Seeder
{
    public function run(FinanceService $finance, MpesaService $mpesa): void
    {
        $school = \App\Models\School::where('code', 'BEN')->first();
        if (! $school) {
            return;
        }
        app(SchoolContext::class)->setSchool($school);

        $invoices = Invoice::orderBy('id')->limit(3)->get();
        if ($invoices->isEmpty()) {
            return;
        }

        // 1) A full M-Pesa C2B payment against the first invoice (clean demo TransID).
        $first = $invoices->first();
        if (! MpesaTransaction::where('trans_id', 'RKT7X2K9L01')->exists()) {
            $mpesa->handleC2B([
                'TransID' => 'RKT7X2K9L01',
                'TransTime' => now()->format('YmdHis'),
                'TransAmount' => (float) $first->balance,
                'BillRefNumber' => $first->invoice_no,
                'MSISDN' => '254712345678',
                'FirstName' => 'David',
                'MiddleName' => 'Mwangi',
                'LastName' => 'Mwangi',
                'OrgAccountBalance' => 152340.50,
            ], $school->id);
        }

        // 2) A partial cash payment on the second invoice.
        $second = $invoices->get(1);
        if ($second && ! Payment::where('reference', 'CASH-DEMO-001')->exists()) {
            $finance->recordPayment([
                'school_id' => $school->id,
                'student_id' => $second->student_id,
                'invoice_id' => $second->id,
                'amount' => min(5000, (float) $second->balance),
                'method' => 'cash',
                'reference' => 'CASH-DEMO-001',
                'payer_name' => $second->student?->guardians->first()?->full_name ?? 'Parent',
                'payment_date' => now()->subDays(3)->toDateString(),
                'notes' => 'Cash at bursar office',
            ]);
        }

        // 3) A bursary for Brian Mwangi, distributed FIFO across his open invoice.
        $brian = Student::where('first_name', 'Brian')->where('last_name', 'Mwangi')->first();
        if ($brian && ! Bursary::where('reference_no', 'NGCDF-2026-014')->exists()) {
            $bursary = Bursary::create([
                'school_id' => $school->id,
                'student_id' => $brian->id,
                'provider' => 'NG-CDF',
                'reference_no' => 'NGCDF-2026-014',
                'amount' => 8000,
                'awarded_date' => now()->subDays(6)->toDateString(),
                'status' => 'awarded',
                'notes' => 'Term 1 constituency bursary',
            ]);
            $finance->applyBursary($bursary);
        }
    }
}
