<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'student_id', 'type', 'transfer_date',
        'from_class_id', 'to_class_id', 'from_school_name', 'to_school_name',
        'reason', 'reference_no', 'status', 'processed_by', 'notes',
    ];

    protected $casts = [
        'transfer_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function fromClass()
    {
        return $this->belongsTo(SchoolClass::class, 'from_class_id');
    }

    public function toClass()
    {
        return $this->belongsTo(SchoolClass::class, 'to_class_id');
    }
}
