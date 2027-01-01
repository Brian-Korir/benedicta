<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $fillable = [
        'school_id', 'user_id', 'staff_no', 'first_name', 'middle_name', 'last_name',
        'gender', 'phone', 'email', 'tsc_number', 'designation', 'status',
    ];

    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }
}
