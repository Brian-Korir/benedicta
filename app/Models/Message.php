<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'student_id', 'guardian_id', 'teacher_id',
        'sender_id', 'sender_role', 'recipient_id', 'recipient_role',
        'subject', 'body', 'read_at',
    ];

    protected $casts = ['read_at' => 'datetime'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function guardian()
    {
        return $this->belongsTo(Guardian::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
