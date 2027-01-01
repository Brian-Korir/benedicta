<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class ReportCard extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'student_id', 'academic_year_id', 'term_id', 'class_id', 'generated_by',
        'mean_score', 'overall_level', 'attendance_present', 'attendance_total',
        'teacher_comment', 'head_comment', 'status', 'published_at',
    ];

    protected $casts = [
        'mean_score' => 'decimal:2',
        'published_at' => 'datetime',
        'attendance_present' => 'integer',
        'attendance_total' => 'integer',
    ];

    public function subjects()
    {
        return $this->hasMany(ReportCardSubject::class)->orderBy('id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }
}
