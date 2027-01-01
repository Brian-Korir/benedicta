<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class ClassSubject extends Model
{
    use BelongsToSchool;

    protected $table = 'class_subjects';

    protected $fillable = [
        'school_id', 'class_id', 'subject_id', 'teacher_id', 'lessons_per_week',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
