<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class FeeItem extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'fee_structure_id', 'account_id',
        'name', 'code', 'amount', 'frequency', 'is_optional', 'sort_order',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_optional' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function structure()
    {
        return $this->belongsTo(FeeStructure::class, 'fee_structure_id');
    }
}
