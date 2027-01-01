<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'invoice_id', 'fee_item_id',
        'description', 'quantity', 'unit_amount', 'discount_amount', 'tax_amount',
        'line_total', 'sort_order',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
