<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    use BelongsToSchool;

    public const STATUSES = ['present', 'absent', 'late', 'excused', 'sick'];

    protected $fillable = [
        'school_id', 'attendance_session_id', 'student_id', 'class_id',
        'status', 'note', 'recorded_by',
    ];

    public function session()
    {
        return $this->belongsTo(AttendanceSession::class, 'attendance_session_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
