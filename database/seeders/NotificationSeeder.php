<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\NotificationLog;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Models\School;
use App\Services\NotificationService;
use App\Support\SchoolContext;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(NotificationService $notifications): void
    {
        $school = School::where('code', 'BEN')->first();
        if (! $school) {
            return;
        }
        app(SchoolContext::class)->setSchool($school);

        // Keep the demo idempotent: only seed the notice batch once.
        if (NotificationLog::where('event', 'notice')->exists()) {
            $this->command?->info('Notification demo data already present.');

            return;
        }

        // 1) School notice to all parents over SMS + email + in-app.
        $parents = $notifications->audience('parents');
        $notifications->dispatch(
            'notice',
            $parents,
            'Term 1 updates — Benedicta Academy',
            'Dear parent, Term 1 attendance, results and fee statements are now available on the Benedicta parent portal. Thank you for your continued support.',
            ['sms', 'email', 'in_app']
        );

        // 2) An absence alert for an existing absent register entry.
        if ($absent = AttendanceRecord::where('status', 'absent')->first()) {
            $notifications->notifyAbsence($absent);
        }

        // 3) A payment receipt alert for the most recent payment.
        if ($payment = Payment::latest('id')->first()) {
            $notifications->notifyPayment($payment);
        }

        // 4) A results alert for Brian's report card.
        if ($card = ReportCard::whereHas('student', fn ($q) => $q->where('first_name', 'Brian'))->latest('id')->first()) {
            $notifications->notifyResult($card);
        }

        $this->command?->info('Notification demo data created.');
    }
}
