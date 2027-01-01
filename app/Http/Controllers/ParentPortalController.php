<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\ClassSubject;
use App\Models\Invoice;
use App\Models\Message;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Services\FinanceService;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ParentPortalController extends Controller
{
    private function guardian()
    {
        $user = auth()->user();
        $guardian = $user->guardian;
        if (! $guardian && $user->guardian_id) {
            $guardian = \App\Models\Guardian::find($user->guardian_id);
        }
        abort_unless($guardian, 403, 'No parent profile is linked to this account.');

        return $guardian;
    }

    /**
     * The authenticated parent's own children only. A ?child=ID for any other
     * learner is rejected (ownership enforced through the guardian relationship).
     */
    private function ownedChild($guardian, ?int $childId = null)
    {
        $children = $guardian->students()->with(['currentClass.gradeLevel'])->get();
        abort_if($children->isEmpty(), 403, 'No learners are linked to this parent.');

        if ($childId) {
            $child = $children->firstWhere('id', $childId);
            abort_unless($child, 403, 'This learner is not linked to your account.');

            return [$child, $children];
        }

        return [$children->first(), $children];
    }

    public function dashboard(Request $request, FinanceService $finance)
    {
        $guardian = $this->guardian();
        [$child, $children] = $this->ownedChild($guardian, $request->integer('child') ?: null);

        $attendance = AttendanceRecord::where('student_id', $child->id)
            ->with('session')->latest('id')->limit(8)->get();
        $attTotal = AttendanceRecord::where('student_id', $child->id)->count();
        $attPresent = AttendanceRecord::where('student_id', $child->id)->whereIn('status', ['present', 'late'])->count();
        $attPct = $attTotal ? (int) round($attPresent / $attTotal * 100) : 0;

        $reportCard = ReportCard::with('subjects')->where('student_id', $child->id)->latest('id')->first();
        $invoices = Invoice::where('student_id', $child->id)->latest('id')->limit(6)->get();
        $balance = $finance->studentBalance($child->id);

        $messages = Message::where(function ($q) use ($guardian, $child) {
            $q->where('guardian_id', $guardian->id)->orWhere('student_id', $child->id);
        })->latest('id')->limit(5)->get();

        $teachers = $child->current_class_id
            ? ClassSubject::with('teacher')->where('class_id', $child->current_class_id)->get()->pluck('teacher')->filter()->unique('id')
            : collect();

        return view('parent.dashboard', compact(
            'guardian', 'children', 'child', 'attendance', 'attTotal', 'attPresent', 'attPct',
            'reportCard', 'invoices', 'balance', 'messages', 'teachers'
        ));
    }

    public function messages(Request $request)
    {
        $guardian = $this->guardian();
        [$child, $children] = $this->ownedChild($guardian, $request->integer('child') ?: null);

        $messages = Message::where('guardian_id', $guardian->id)
            ->orWhereIn('student_id', $children->pluck('id'))
            ->latest('id')->get();

        $teachers = $child->current_class_id
            ? ClassSubject::with('teacher')->where('class_id', $child->current_class_id)->get()->pluck('teacher')->filter()->unique('id')
            : collect();

        return view('parent.messages', compact('guardian', 'children', 'child', 'messages', 'teachers'));
    }

    public function sendMessage(Request $request)
    {
        $guardian = $this->guardian();
        [$child] = $this->ownedChild($guardian, $request->integer('child_id') ?: null);

        $data = $request->validate([
            'teacher_id' => ['nullable', 'integer'],
            'subject' => ['nullable', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'school_id' => $guardian->school_id,
            'student_id' => $child->id,
            'guardian_id' => $guardian->id,
            'teacher_id' => $data['teacher_id'] ?? null,
            'sender_id' => auth()->id(),
            'sender_role' => 'parent',
            'recipient_role' => 'teacher',
            'subject' => $data['subject'] ?? 'Message from parent',
            'body' => $data['body'],
        ]);

        return back()->with('success', 'Message sent to the teacher.');
    }

    /**
     * Sandbox "Pay Now": posts a C2B-shaped confirmation through the same
     * idempotent reconciliation pipeline used by real Safaricom callbacks.
     * In production this is replaced by an STK Push + async callback.
     */
    public function payNow(Request $request, MpesaService $mpesa)
    {
        $guardian = $this->guardian();
        [$child] = $this->ownedChild($guardian, $request->integer('child_id') ?: null);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'phone' => ['nullable', 'string', 'max:20'],
            'invoice_id' => ['nullable', 'integer'],
        ]);

        $invoice = null;
        if (! empty($data['invoice_id'])) {
            $invoice = Invoice::where('student_id', $child->id)->findOrFail($data['invoice_id']);
        }

        $billRef = $invoice?->invoice_no ?? $child->admission_no;

        $tx = $mpesa->handleC2B([
            'TransID' => 'PAY' . strtoupper(Str::random(10)),
            'TransTime' => now()->format('YmdHis'),
            'TransAmount' => $data['amount'],
            'BillRefNumber' => $billRef,
            'MSISDN' => $mpesa->normalizePhone($data['phone'] ?? auth()->user()->phone ?? '0712345678'),
            'FirstName' => $guardian->first_name,
            'MiddleName' => $guardian->middle_name,
            'LastName' => $guardian->last_name,
        ], $guardian->school_id);

        $payment = $tx->payment_id ? Payment::find($tx->payment_id) : null;

        return redirect()->route('parent.dashboard', ['child' => $child->id])
            ->with('success', $payment
                ? "Payment of KSh " . number_format((float) $data['amount'], 2) . " received — receipt {$payment->receipt_no}."
                : 'Payment received and queued for bursar reconciliation.');
    }
}
