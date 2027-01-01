<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\InAppNotification;
use App\Models\NotificationLog;
use App\Models\SchoolClass;
use App\Models\Term;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Parents / students / teachers get a simple personal alerts inbox;
        // admin & bursar get the full communication centre.
        if (in_array($user->role, ['parent', 'student', 'teacher'], true)) {
            $alerts = InAppNotification::where('user_id', $user->id)->latest('id')->paginate(20);

            return view('notifications.personal', compact('alerts'));
        }

        $logs = NotificationLog::query()
            ->when($event = trim((string) $request->input('event')), fn ($q) => $q->where('event', $event))
            ->when($channel = trim((string) $request->input('channel')), fn ($q) => $q->where('channel', $channel))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'sms' => NotificationLog::where('channel', 'sms')->where('status', 'sent')->count(),
            'email' => NotificationLog::where('channel', 'email')->where('status', 'sent')->count(),
            'in_app' => NotificationLog::where('channel', 'in_app')->where('status', 'sent')->count(),
            'failed' => NotificationLog::where('status', 'failed')->count(),
            'cost' => (float) NotificationLog::where('channel', 'sms')->where('status', 'sent')->sum('cost'),
        ];

        $classes = SchoolClass::orderBy('name')->get();
        $terms = Term::orderByDesc('id')->get();
        $canSend = in_array($user->role, ['admin', 'bursar'], true);
        $smsDriver = config('sms.driver');
        $mailDriver = config('mail.default');

        return view('notifications.index', compact(
            'logs', 'stats', 'classes', 'terms', 'canSend', 'smsDriver', 'mailDriver'
        ));
    }

    public function readAll(Request $request)
    {
        InAppNotification::where('user_id', $request->user()->id)
            ->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'All alerts marked as read.');
    }

    public function previewCost(Request $request, NotificationService $notifications)
    {
        $data = $request->validate([
            'audience' => 'required|string',
            'class_id' => 'nullable|integer',
            'message' => 'nullable|string|max:1600',
        ]);

        $recipients = $notifications->audience($data['audience'], $data['class_id'] ?? null);
        $preview = $notifications->preview([
            'recipients' => $recipients,
            'message' => $data['message'] ?: 'Notification message',
        ]);

        return response()->json($preview);
    }

    public function sendNotice(Request $request, NotificationService $notifications)
    {
        $data = $request->validate([
            'audience' => 'required|string',
            'class_id' => 'nullable|integer',
            'title' => 'required|string|max:160',
            'body' => 'required|string|max:1600',
            'channels' => 'required|array|min:1',
            'channels.*' => 'in:sms,email,in_app',
        ]);

        $recipients = $notifications->audience($data['audience'], $data['class_id'] ?? null);
        $counts = $notifications->dispatch(
            'notice', $recipients, $data['title'], $data['body'], $data['channels']
        );

        AuditLog::record('notification.notice_sent', null, [
            'audience' => $data['audience'],
            'channels' => $data['channels'],
            'recipients' => count($recipients),
            'counts' => $counts,
        ]);

        return back()->with('success', "Notice sent to " . count($recipients) . " recipient(s): SMS {$counts['sms']}, Email {$counts['email']}, In-app {$counts['in_app']}.");
    }

    public function sendResults(Request $request, NotificationService $notifications)
    {
        $data = $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
            'term_id' => 'required|integer|exists:terms,id',
            'channels' => 'required|array|min:1',
            'channels.*' => 'in:sms,email,in_app',
        ]);

        $result = $notifications->notifyResultsForClass(
            (int) $data['class_id'], (int) $data['term_id'], $data['channels']
        );

        AuditLog::record('notification.results_sent', null, [
            'class_id' => $data['class_id'], 'term_id' => $data['term_id'], 'result' => $result,
        ]);

        return back()->with('success', "Result alerts: {$result['sent']} sent, {$result['skipped']} already notified.");
    }
}
