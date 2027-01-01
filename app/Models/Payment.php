<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'receipt_no', 'invoice_id', 'student_id',
        'academic_year_id', 'term_id', 'amount', 'payment_date',
        'method', 'reference', 'mpesa_transaction_id', 'cheque_no',
        'payer_name', 'payer_phone', 'account_id',
        'status', 'reversed_at', 'reversal_reason', 'notes', 'received_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'reversed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function allocations()
    {
        return $this->hasMany(PaymentAllocation::class);
    }

    public function mpesaTransaction()
    {
        return $this->belongsTo(MpesaTransaction::class);
    }
}
