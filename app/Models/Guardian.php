<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guardian extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $fillable = [
        'school_id', 'user_id', 'first_name', 'middle_name', 'last_name',
        'phone', 'alt_phone', 'email', 'national_id',
        'relationship', 'occupation', 'employer', 'address',
        'is_primary', 'receives_sms', 'receives_email', 'status',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'receives_sms' => 'boolean',
        'receives_email' => 'boolean',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_guardian')
            ->withPivot([
                'relationship', 'is_primary_contact', 'is_emergency_contact',
                'can_pickup', 'can_view_academics', 'can_view_finance',
                'receives_sms', 'receives_email',
            ])
            ->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->full_name;
    }
}
