<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\InAppNotification;
use App\Models\NotificationLog;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Guardian;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function __construct(public AfricaTalkingService $sms)
    {
    }

    /**
     * Resolve an audience into de-duplicated recipients.
     * Shape: name, phone, email, user_id, guardian_id, teacher_id.
     *
     * @return array<int, array<string, mixed>>
     */
    public function audience(string $type, ?int $classId = null): array
    {
        $recipients = [];

        $addGuardian = function (Guardian $g) use (&$recipients) {
            $userId = $g->user_id ?: User::where('guardian_id', $g->id)->value('id');
            $recipients[$g->id] = [
                'name' => trim("{$g->first_name} {$g->last_name}"),
                'phone' => $g->phone,
                'email' => $g->email,
                'user_id' => $userId ? (int) $userId : null,
                'guardian_id' => $g->id,
                'teacher_id' => null,
            ];
        };

        if ($type === 'parents_class' && $classId) {
            Guardian::query()
                ->whereHas('students', fn ($q) => $q->where('current_class_id', $classId))
                ->get()->each($addGuardian);
        } elseif ($type === 'parents') {
            Guardian::query()->get()->each($addGuardian);
        } elseif ($type === 'teachers') {
            Teacher::query()->where('status', 'active')->get()->each(function (Teacher $t) use (&$recipients) {
                $userId = User::where('teacher_id', $t->id)->value('id');
                $recipients['t' . $t->id] = [
                    'name' => $t->full_name,
                    'phone' => $t->phone,
                    'email' => $t->email,
                    'user_id' => $userId ? (int) $userId : null,
                    'guardian_id' => null,
                    'teacher_id' => $t->id,
                ];
            });
        } elseif ($type === 'staff') {
            User::query()->whereIn('role', ['admin', 'bursar', 'teacher'])->where('status', 'active')->get()
                ->each(function (User $u) use (&$recipients) {
                    $recipients['u' . $u->id] = [
                        'name' => $u->name, 'phone' => $u->phone, 'email' => $u->email,
                        'user_id' => $u->id, 'guardian_id' => null, 'teacher_id' => $u->teacher_id,
                    ];
                });
        }

        return array_values($recipients);
    }

    /**
     * Preview recipient reach + SMS cost without sending.
     *
     * @param  array<string, mixed>  $opts
     * @return array<string, mixed>
     */
    public function preview(array $opts): array
    {
        $recipients = $opts['recipients'] ?? $this->audience($opts['audience'] ?? 'parents', $opts['class_id'] ?? null);
        $channels = $opts['channels'] ?? ['sms'];
        $message = $opts['message'] ?? '';

        $smsRecipients = count(array_filter($recipients, fn ($r) => ! empty($r['phone'])));
        $emailRecipients = count(array_filter($recipients, fn ($r) => ! empty($r['email'])));
        $inAppRecipients = count(array_filter($recipients, fn ($r) => ! empty($r['user_id'])));

        $estimate = $this->sms->estimate($smsRecipients, $message);

        return [
            'total' => count($recipients),
            'sms' => $smsRecipients,
            'email' => $emailRecipients,
            'in_app' => $inAppRecipients,
            'channels' => $channels,
            'sms_estimate' => $estimate,
        ];
    }

    /**
     * Send a message to recipients over the chosen channels, logging every attempt.
     *
     * @param  array<int, array<string, mixed>>  $recipients
     * @param  array<int, string>  $channels
     * @return array{sms:int,email:int,in_app:int,failed:int}
     */
    public function dispatch(
        string $event,
        array $recipients,
        string $title,
        string $body,
        array $channels,
        ?string $idempotencyPrefix = null,
        ?string $relatedType = null,
        ?int $relatedId = null,
        ?int $schoolId = null
    ): array {
        $schoolId = $schoolId ?? app(\App\Support\SchoolContext::class)->id();
        $counts = ['sms' => 0, 'email' => 0, 'in_app' => 0, 'failed' => 0];

        foreach ($recipients as $r) {
            $name = $r['name'] ?? 'Recipient';
            $phone = $this->sms->normalizePhone($r['phone'] ?? null);
            $email = $r['email'] ?? null;
            $userId = $r['user_id'] ?? null;

            if (in_array('sms', $channels, true)) {
                $key = $idempotencyPrefix ? $idempotencyPrefix . ':sms:' . ($r['guardian_id'] ?? $r['user_id'] ?? $phone) : null;
                if ($key && NotificationLog::where('idempotency_key', $key)->where('channel', 'sms')->exists()) {
                    // Already sent for this event/recipient — skip (offline replay safety).
                } elseif (! $phone) {
                    $this->log($schoolId, $event, 'sms', $r, null, $title, $body, 'skipped', null, null, 'No phone number', $key, $relatedType, $relatedId);
                } else {
                    $result = $this->sms->sendOne($phone, $body);
                    $this->log(
                        $schoolId, $event, 'sms', $r, $phone, $title, $body,
                        $result['ok'] ? 'sent' : 'failed',
                        $result['message_id'], $result['cost'] ?? $this->sms->estimate(1, $body)['cost'],
                        $result['error'], $key, $relatedType, $relatedId,
                        $this->sms->segments($body)
                    );
                    $result['ok'] ? $counts['sms']++ : $counts['failed']++;
                }
            }

            if (in_array('email', $channels, true)) {
                $key = $idempotencyPrefix ? $idempotencyPrefix . ':email:' . ($r['guardian_id'] ?? $r['user_id'] ?? $email) : null;
                if ($key && NotificationLog::where('idempotency_key', $key)->where('channel', 'email')->exists()) {
                    // skip duplicate
                } elseif (! $email) {
                    $this->log($schoolId, $event, 'email', $r, null, $title, $body, 'skipped', null, null, 'No email', $key, $relatedType, $relatedId);
                } else {
                    try {
                        Mail::raw($body, fn ($m) => $m->to($email, $name)->subject($title));
                        $this->log($schoolId, $event, 'email', $r, $email, $title, $body, 'sent', 'smtp', null, null, $key, $relatedType, $relatedId);
                        $counts['email']++;
                    } catch (\Throwable $e) {
                        $this->log($schoolId, $event, 'email', $r, $email, $title, $body, 'failed', 'smtp', null, $e->getMessage(), $key, $relatedType, $relatedId);
                        $counts['failed']++;
                    }
                }
            }

            if (in_array('in_app', $channels, true) && $userId) {
                $key = $idempotencyPrefix ? $idempotencyPrefix . ':inapp:' . $userId : null;
                if ($key && InAppNotification::where('user_id', $userId)->where('event', $event)->where('related_id', $relatedId)->exists()) {
                    // skip duplicate in-app
                } else {
                    InAppNotification::create([
                        'school_id' => $schoolId,
                        'user_id' => $userId,
                        'event' => $event,
                        'title' => $title,
                        'body' => $body,
                        'icon' => $this->iconFor($event),
                        'action_url' => $this->urlFor($event, $relatedId),
                        'related_type' => $relatedType,
                        'related_id' => $relatedId,
                    ]);
                    $this->log($schoolId, $event, 'in_app', $r, null, $title, $body, 'sent', 'database', null, null, $key, $relatedType, $relatedId);
                    $counts['in_app']++;
                }
            }
        }

        return $counts;
    }

    /* ---------------- Event triggers ---------------- */

    public function notifyAbsence(AttendanceRecord $record): array
    {
        $record->loadMissing('student.guardians');
        $student = $record->student;
        if (! $student) {
            return [];
        }

        $date = $record->session?->date?->format('d M Y') ?? now()->format('d M Y');
        $title = "Absence alert — {$student->first_name}";
        $body = "Dear parent/guardian, {$student->full_name} was marked ABSENT on {$date}. If this is unexpected, please contact the school. — Benedicta Academy";

        $recipients = $this->guardianRecipients($student);

        return $this->dispatch(
            'absence', $recipients, $title, $body,
            ['sms', 'email', 'in_app'],
            'absence:rec:' . $record->id,
            'attendance_record', $record->id, $record->school_id
        );
    }

    public function notifyPayment(Payment $payment): array
    {
        $payment->loadMissing('student.guardians');
        $student = $payment->student;
        if (! $student) {
            return [];
        }

        $balance = app(FinanceService::class)->studentBalance($student->id);
        $title = "Payment received — {$payment->receipt_no}";
        $body = "Dear parent, we received KSh " . number_format((float) $payment->amount, 2)
            . " for {$student->full_name} via " . strtoupper($payment->method)
            . " (Ref {$payment->reference}). Receipt {$payment->receipt_no}. Current balance KSh "
            . number_format($balance, 2) . ". Thank you — Benedicta Academy";

        $recipients = $this->guardianRecipients($student);

        return $this->dispatch(
            'payment', $recipients, $title, $body,
            ['sms', 'email', 'in_app'],
            'payment:' . $payment->id,
            'payment', $payment->id, $payment->school_id
        );
    }

    public function notifyResult(ReportCard $card): array
    {
        $card->loadMissing('student.guardians');
        $student = $card->student;
        if (! $student) {
            return [];
        }

        $title = "Results published — {$student->first_name}";
        $body = "Dear parent, {$student->full_name}'s Term report is ready. Mean "
            . rtrim(rtrim(number_format((float) $card->mean_score, 1), '0'), '.') . "% (Level {$card->overall_level}). "
            . "Login to the parent portal to view the full report card. — Benedicta Academy";

        $recipients = $this->guardianRecipients($student);

        return $this->dispatch(
            'result', $recipients, $title, $body,
            ['sms', 'email', 'in_app'],
            'result:' . $card->id,
            'report_card', $card->id, $card->school_id
        );
    }

    /**
     * Send result alerts for every report card in a class+term.
     *
     * @return array{sent:int, skipped:int}
     */
    public function notifyResultsForClass(int $classId, int $termId, array $channels = ['sms', 'email', 'in_app']): array
    {
        $cards = ReportCard::with('student.guardians')
            ->where('class_id', $classId)->where('term_id', $termId)->get();

        $sent = 0;
        foreach ($cards as $card) {
            $key = 'result:' . $card->id;
            $already = NotificationLog::where('event', 'result')
                ->where('related_type', 'report_card')->where('related_id', $card->id)
                ->when(in_array('sms', $channels), fn ($q) => $q->where('channel', 'sms'))
                ->exists();
            if ($already) {
                continue;
            }
            // Respect requested channels by temporarily filtering: dispatch uses its own default set,
            // so call a channel-aware variant via reflection-free approach: build recipients and dispatch.
            $recipients = $this->guardianRecipients($card->student);
            $this->dispatch('result', $recipients, "Results published — {$card->student?->first_name}",
                "Dear parent, {$card->student?->full_name}'s report is ready (Mean {$card->mean_score}%, Level {$card->overall_level}). Login to view.",
                $channels, $key, 'report_card', $card->id, $card->school_id);
            $sent++;
        }

        return ['sent' => $sent, 'skipped' => $cards->count() - $sent];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function guardianRecipients(Student $student): array
    {
        return $student->guardians->map(function (Guardian $g) {
            $userId = $g->user_id ?: User::where('guardian_id', $g->id)->value('id');

            return [
                'name' => trim("{$g->first_name} {$g->last_name}"),
                'phone' => $g->phone,
                'email' => $g->email,
                'user_id' => $userId ? (int) $userId : null,
                'guardian_id' => $g->id,
                'teacher_id' => null,
            ];
        })->all();
    }

    private function log(
        ?int $schoolId, string $event, string $channel, array $recipient, ?string $address,
        string $subject, string $body, string $status, ?string $providerId, ?float $cost,
        ?string $error, ?string $key, ?string $relatedType, ?int $relatedId, ?int $segments = null
    ): void {
        NotificationLog::create([
            'school_id' => $schoolId,
            'event' => $event,
            'channel' => $channel,
            'recipient_type' => $recipient['guardian_id'] ?? null ? 'guardian' : ($recipient['teacher_id'] ?? null ? 'teacher' : 'user'),
            'recipient_id' => $recipient['guardian_id'] ?? $recipient['teacher_id'] ?? $recipient['user_id'] ?? null,
            'user_id' => $recipient['user_id'] ?? null,
            'address' => $address,
            'subject' => $subject,
            'body' => $body,
            'status' => $status,
            'provider' => $channel === 'sms' ? app(AfricaTalkingService::class)->driver() : ($channel === 'email' ? config('mail.default') : 'database'),
            'provider_message_id' => $providerId,
            'segments' => $segments,
            'cost' => $cost,
            'error' => $error,
            'idempotency_key' => $key,
            'related_type' => $relatedType,
            'related_id' => $relatedId,
        ]);
    }

    private function iconFor(string $event): string
    {
        return match ($event) {
            'absence' => 'alert',
            'payment' => 'banknotes',
            'result' => 'academic-cap',
            default => 'bell',
        };
    }

    private function urlFor(string $event, ?int $relatedId): ?string
    {
        return match ($event) {
            'payment' => route('parent', [], false),
            'result' => route('parent', [], false),
            'absence' => route('parent', [], false),
            default => route('notifications.index', [], false),
        };
    }
}
