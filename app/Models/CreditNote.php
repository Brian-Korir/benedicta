<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class CreditNote extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'credit_no', 'student_id', 'invoice_id', 'bursary_id',
        'type', 'amount', 'reason', 'status',
        'created_by', 'approved_by', 'applied_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'applied_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
