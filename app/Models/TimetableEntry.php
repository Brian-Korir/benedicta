<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class TimetableEntry extends Model
{
    use BelongsToSchool;

    protected $table = 'timetable_entries';

    protected $fillable = [
        'school_id', 'class_id', 'subject_id', 'teacher_id',
        'day_of_week', 'start_time', 'end_time', 'room', 'type',
    ];

    protected $casts = ['day_of_week' => 'integer'];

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
