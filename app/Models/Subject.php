<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'code', 'name', 'short_name', 'is_learning_area',
        'category', 'pathway', 'color', 'is_active',
    ];

    protected $casts = [
        'is_learning_area' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function strands()
    {
        return $this->hasMany(Strand::class)->orderBy('sequence');
    }

    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class);
    }
}
