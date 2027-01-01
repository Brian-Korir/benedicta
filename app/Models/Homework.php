<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Homework extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $table = 'homework';

    protected $fillable = [
        'school_id', 'class_id', 'subject_id', 'teacher_id',
        'title', 'instructions', 'assigned_date', 'due_date', 'attachment_path',
    ];

    protected $casts = [
        'assigned_date' => 'date',
        'due_date' => 'date',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
