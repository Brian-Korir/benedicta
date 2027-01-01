<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class AttendanceSession extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'academic_year_id', 'term_id', 'class_id', 'date',
        'session_type', 'taken_by', 'taken_at', 'is_locked', 'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'taken_at' => 'datetime',
        'is_locked' => 'boolean',
    ];

    public function records()
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}
