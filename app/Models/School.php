<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class School extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid', 'code', 'name', 'motto', 'logo_path', 'primary_color',
        'email', 'phone', 'website', 'postal_address', 'physical_address',
        'county', 'sub_county', 'ward', 'registration_no',
        'curriculum', 'school_type', 'gender_policy',
        'principal_name', 'principal_phone',
        'status', 'timezone', 'locale', 'currency', 'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (School $school) {
            if (empty($school->uuid)) {
                $school->uuid = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }
}
