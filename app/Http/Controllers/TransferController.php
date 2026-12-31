<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Transfer;
use App\Services\TransferService;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index()
    {
        $transfers = Transfer::query()
            ->with(['student', 'fromClass', 'toClass'])
            ->orderByDesc('transfer_date')
            ->orderByDesc('id')
            ->paginate(20);

        $students = Student::query()
            ->with('currentClass')
            ->where('status', 'active')
            ->orderBy('last_name')
            ->get();

        $classes = SchoolClass::with(['gradeLevel', 'stream'])->orderBy('name')->get();

        return view('transfers.index', compact('transfers', 'students', 'classes'));
    }

    public function store(Request $request, TransferService $transfers)
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'type' => ['required', 'in:internal,outgoing,incoming'],
            'transfer_date' => ['required', 'date'],
            'to_class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'to_school_name' => ['nullable', 'string', 'max:160'],
            'from_school_name' => ['nullable', 'string', 'max:160'],
            'reason' => ['nullable', 'string', 'max:255'],
            'reference_no' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $student = Student::findOrFail($data['student_id']);

        if ($data['type'] === 'internal' && empty($data['to_class_id'])) {
            return back()->withInput()->with('error', 'Choose the destination class for an internal transfer.');
        }
        if ($data['type'] === 'outgoing' && empty($data['to_school_name'])) {
            return back()->withInput()->with('error', 'Enter the destination school for an outgoing transfer.');
        }

        $transfer = $transfers->process($student, $data);

        return redirect()->route('transfers.index')
            ->with('success', "Transfer recorded for {$student->full_name} ({$transfer->type}).");
    }
}
