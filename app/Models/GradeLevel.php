<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Global CBC/CBE grade catalogue (not tenant-scoped reference data).
 */
class GradeLevel extends Model
{
    protected $fillable = [
        'code', 'name', 'stage', 'sequence', 'curriculum',
        'min_age', 'max_age', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'min_age' => 'integer',
        'max_age' => 'integer',
        'sequence' => 'integer',
    ];

    public function classes()
    {
        return $this->hasMany(SchoolClass::class);
    }
}
