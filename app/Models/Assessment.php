<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assessment extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $fillable = [
        'school_id', 'class_id', 'subject_id', 'teacher_id', 'term_id', 'academic_year_id',
        'strand_id', 'sub_strand_id', 'title', 'type', 'assessment_date', 'max_score', 'status',
    ];

    protected $casts = [
        'assessment_date' => 'date',
        'max_score' => 'decimal:2',
    ];

    public function scores()
    {
        return $this->hasMany(AssessmentScore::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function strand()
    {
        return $this->belongsTo(Strand::class);
    }

    public function subStrand()
    {
        return $this->belongsTo(SubStrand::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}
