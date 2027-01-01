<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class FinanceAccount extends Model
{
    use BelongsToSchool;

    protected $table = 'finance_accounts';

    protected $fillable = [
        'school_id', 'code', 'name', 'type', 'parent_id', 'is_system', 'is_active',
    ];

    protected $casts = [
        'is_system' => 'boolean',
        'is_active' => 'boolean',
    ];
}
