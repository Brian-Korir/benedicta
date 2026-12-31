<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Transfer;
use Illuminate\Support\Facades\DB;

class TransferService
{
    /**
     * Record a learner transfer and apply its effect on the student record.
     *
     * type = internal  : move to another class/stream (current_class_id changes)
     * type = outgoing  : leave the school (status -> transferred_out)
     * type = incoming  : already admitted from another school (record only)
     *
     * @param  array<string, mixed>  $data
     */
    public function process(Student $student, array $data): Transfer
    {
        return DB::transaction(function () use ($student, $data) {
            $type = $data['type'] ?? 'internal';
            $fromClassId = $student->current_class_id;

            $transfer = Transfer::create([
                'school_id' => $student->school_id,
                'student_id' => $student->id,
                'type' => $type,
                'transfer_date' => $data['transfer_date'] ?? now()->toDateString(),
                'from_class_id' => $fromClassId,
                'to_class_id' => $data['to_class_id'] ?? null,
                'from_school_name' => $data['from_school_name'] ?? null,
                'to_school_name' => $data['to_school_name'] ?? null,
                'reason' => $data['reason'] ?? null,
                'reference_no' => $data['reference_no'] ?? null,
                'status' => $data['status'] ?? 'completed',
                'notes' => $data['notes'] ?? null,
            ]);

            if ($type === 'internal' && ! empty($data['to_class_id'])) {
                $student->forceFill([
                    'current_class_id' => $data['to_class_id'],
                    'status' => 'active',
                    'status_reason' => null,
                ])->save();
            }

            if ($type === 'outgoing') {
                $student->forceFill([
                    'status' => 'transferred_out',
                    'status_reason' => $data['reason'] ?? 'Transferred to another school',
                ])->save();
            }

            if ($type === 'incoming') {
                $student->forceFill([
                    'status' => 'active',
                    'previous_school' => $data['from_school_name'] ?? $student->previous_school,
                ])->save();
            }

            return $transfer;
        });
    }
}
