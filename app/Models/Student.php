<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Student extends Model
{
    use BelongsToSchool, SoftDeletes;

    protected $fillable = [
        'school_id', 'user_id', 'uuid', 'admission_no', 'upi_no',
        'first_name', 'middle_name', 'last_name', 'gender', 'date_of_birth',
        'birth_certificate_no', 'nationality', 'county', 'address', 'photo_path',
        'blood_group', 'allergies', 'medical_notes',
        'has_special_needs', 'special_needs_note',
        'admission_date', 'admission_grade_id', 'current_class_id',
        'boarding_status', 'previous_school', 'status', 'status_reason',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'admission_date' => 'date',
        'has_special_needs' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Student $student) {
            if (empty($student->uuid)) {
                $student->uuid = (string) Str::uuid();
            }
        });
    }

    public function guardians()
    {
        return $this->belongsToMany(Guardian::class, 'student_guardian')
            ->withPivot([
                'relationship', 'is_primary_contact', 'is_emergency_contact',
                'can_pickup', 'can_view_academics', 'can_view_finance',
                'receives_sms', 'receives_email',
            ])
            ->withTimestamps();
    }

    public function primaryGuardian()
    {
        return $this->guardians()->wherePivot('is_primary_contact', true);
    }

    public function currentClass()
    {
        return $this->belongsTo(SchoolClass::class, 'current_class_id');
    }

    public function admissionGrade()
    {
        return $this->belongsTo(GradeLevel::class, 'admission_grade_id');
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class)->latest('transfer_date');
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->full_name;
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }

    /**
     * Generate the next admission number for a school/year, e.g. BEN/2026/0042.
     */
    public static function nextAdmissionNo(int $schoolId, ?int $year = null): string
    {
        $year = $year ?? now()->year;
        $school = School::withoutGlobalScopes()->find($schoolId);
        $prefix = ($school?->code ?: 'BEN') . '/' . $year . '/';

        $last = static::withoutGlobalScopes()
            ->where('school_id', $schoolId)
            ->where('admission_no', 'like', $prefix . '%')
            ->orderByDesc('admission_no')
            ->value('admission_no');

        $next = 1;
        if ($last && preg_match('/(\d+)$/', $last, $m)) {
            $next = (int) $m[1] + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
