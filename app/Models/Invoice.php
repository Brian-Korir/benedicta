<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $fillable = [
        'school_id', 'invoice_no', 'student_id', 'academic_year_id', 'term_id', 'class_id',
        'issue_date', 'due_date',
        'subtotal', 'discount_total', 'tax_total', 'total',
        'amount_paid', 'credit_amount', 'balance',
        'status', 'notes', 'created_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'total' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'credit_amount' => 'decimal:2',
        'balance' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function creditNotes()
    {
        return $this->hasMany(CreditNote::class);
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function getIsOverdueAttribute(): bool
    {
        return in_array($this->status, ['issued', 'partial'], true)
            && $this->due_date
            && $this->due_date->isPast();
    }
}
