<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class AssessmentScore extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'assessment_id', 'student_id', 'score', 'level', 'comment', 'assessed_by',
    ];

    protected $casts = ['score' => 'decimal:2'];

    public function assessment()
    {
        return $this->belongsTo(Assessment::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
