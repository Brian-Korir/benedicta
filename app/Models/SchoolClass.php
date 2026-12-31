<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolClass extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $table = 'classes';

    protected $fillable = [
        'school_id', 'academic_year_id', 'grade_level_id', 'stream_id',
        'name', 'class_teacher_name', 'room', 'capacity', 'sort_order', 'status',
    ];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function gradeLevel()
    {
        return $this->belongsTo(GradeLevel::class);
    }

    public function stream()
    {
        return $this->belongsTo(Stream::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'current_class_id');
    }

    public function getLearnersCountAttribute(): int
    {
        return $this->students()->count();
    }
}
