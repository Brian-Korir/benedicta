<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Bursary;
use App\Models\FeeStructure;
use App\Models\Invoice;
use App\Models\MpesaTransaction;
use App\Models\Payment;
use App\Models\Term;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index()
    {
        $outstanding = (float) Invoice::query()->whereIn('status', ['issued', 'partial', 'overdue'])->sum('balance');
        $collected = (float) Payment::query()->where('status', 'completed')->sum('amount');
        $bursaryTotal = (float) Bursary::query()->sum('amount');
        $mpesaMatched = (float) MpesaTransaction::query()->where('status', 'matched')->sum('amount');
        $unmatched = MpesaTransaction::query()->where('status', 'unmatched')->count();

        $recentPayments = Payment::with('student')->latest('id')->limit(8)->get();
        $recentInvoices = Invoice::with('student')->latest('id')->limit(8)->get();
        $recentAudit = AuditLog::latest('id')->limit(8)->get();

        $topBalances = Invoice::query()
            ->selectRaw('student_id, SUM(balance) as balance_total')
            ->whereIn('status', ['issued', 'partial', 'overdue'])
            ->groupBy('student_id')
            ->with('student')
            ->orderByDesc('balance_total')
            ->limit(8)
            ->get();

        $structureCount = FeeStructure::count();
        $termCount = Term::count();

        return view('finance.index', compact(
            'outstanding', 'collected', 'bursaryTotal', 'mpesaMatched', 'unmatched',
            'recentPayments', 'recentInvoices', 'recentAudit', 'topBalances',
            'structureCount', 'termCount'
        ));
    }

    public function audit(Request $request)
    {
        $logs = AuditLog::query()
            ->when($action = trim((string) $request->input('action')), fn ($q) => $q->where('action', 'like', "%{$action}%"))
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        return view('finance.audit', compact('logs', 'action'));
    }
}
