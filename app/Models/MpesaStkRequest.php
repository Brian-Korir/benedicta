<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class MpesaStkRequest extends Model
{
    use BelongsToSchool;

    protected $table = 'mpesa_stk_requests';

    protected $fillable = [
        'school_id', 'checkout_request_id', 'merchant_request_id', 'phone', 'amount',
        'account_ref', 'student_id', 'invoice_id', 'status',
        'result_code', 'result_desc', 'mpesa_receipt', 'payment_id', 'raw',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'raw' => 'array',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
