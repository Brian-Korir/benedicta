<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class MpesaTransaction extends Model
{
    use BelongsToSchool;

    public const STATUS_RECEIVED = 'received';
    public const STATUS_MATCHED = 'matched';
    public const STATUS_UNMATCHED = 'unmatched';
    public const STATUS_IGNORED = 'ignored';
    public const STATUS_DUPLICATE = 'duplicate';

    protected $fillable = [
        'school_id', 'trans_id', 'idempotency_key', 'trans_time', 'amount',
        'msisdn', 'bill_ref', 'first_name', 'middle_name', 'last_name', 'org_balance',
        'invoice_no', 'status', 'matched_invoice_id', 'payment_id', 'raw',
    ];

    protected $casts = [
        'trans_time' => 'datetime',
        'amount' => 'decimal:2',
        'org_balance' => 'decimal:2',
        'raw' => 'array',
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function matchedInvoice()
    {
        return $this->belongsTo(Invoice::class, 'matched_invoice_id');
    }

    public function getPayerNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}") ?: 'M-Pesa payer';
    }
}
