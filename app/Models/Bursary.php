<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Bursary extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'student_id', 'academic_year_id', 'term_id',
        'provider', 'reference_no', 'amount', 'awarded_date',
        'status', 'notes', 'created_by', 'applied_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'awarded_date' => 'date',
        'applied_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
