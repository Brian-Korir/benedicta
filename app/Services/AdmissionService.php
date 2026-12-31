<?php

namespace App\Services;

use App\Models\Guardian;
use App\Models\Student;
use App\Support\SchoolContext;
use Illuminate\Support\Facades\DB;

class AdmissionService
{
    public function __construct(public AcademicStructureService $structure)
    {
    }

    /**
     * Admit a learner and link a parent/guardian. Re-using a guardian phone
     * links several siblings to the same guardian record.
     *
     * @param  array<string, mixed>  $data
     */
    public function admit(array $data, ?Guardian $guardian = null): Student
    {
        return DB::transaction(function () use ($data, $guardian) {
            $schoolId = (int) ($data['school_id'] ?? app(SchoolContext::class)->id());

            $class = $this->structure->resolveClass(
                $schoolId,
                isset($data['current_class_id']) ? (int) $data['current_class_id'] : null,
                $data['grade_label'] ?? ($data['grade'] ?? null),
                $data['stream_name'] ?? ($data['stream'] ?? null)
            );

            $gradeId = $data['admission_grade_id'] ?? $class?->grade_level_id
                ?? $this->structure->resolveGrade($data['grade_label'] ?? ($data['grade'] ?? null))?->id;

            $admissionNo = ! empty($data['admission_no'])
                ? trim($data['admission_no'])
                : Student::nextAdmissionNo($schoolId);

            $student = Student::create([
                'school_id' => $schoolId,
                'admission_no' => $admissionNo,
                'upi_no' => $data['upi_no'] ?? null,
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'] ?? null,
                'last_name' => $data['last_name'],
                'gender' => $data['gender'],
                'date_of_birth' => $data['date_of_birth'],
                'birth_certificate_no' => $data['birth_certificate_no'] ?? null,
                'nationality' => $data['nationality'] ?? 'Kenyan',
                'county' => $data['county'] ?? null,
                'address' => $data['address'] ?? null,
                'blood_group' => $data['blood_group'] ?? null,
                'allergies' => $data['allergies'] ?? null,
                'medical_notes' => $data['medical_notes'] ?? null,
                'has_special_needs' => ! empty($data['has_special_needs']),
                'special_needs_note' => $data['special_needs_note'] ?? null,
                'admission_date' => $data['admission_date'] ?? now()->toDateString(),
                'admission_grade_id' => $gradeId,
                'current_class_id' => $class?->id,
                'boarding_status' => $data['boarding_status'] ?? 'day',
                'previous_school' => $data['previous_school'] ?? null,
                'status' => 'active',
            ]);

            $guardian = $guardian ?? $this->guardianFromData($schoolId, $data);

            if ($guardian) {
                $student->guardians()->syncWithoutDetaching([
                    $guardian->id => [
                        'school_id' => $schoolId,
                        'relationship' => $data['guardian_relationship'] ?? ($guardian->relationship ?: 'Parent'),
                        'is_primary_contact' => true,
                        'is_emergency_contact' => true,
                        'can_pickup' => true,
                        'can_view_academics' => true,
                        'can_view_finance' => true,
                        'receives_sms' => true,
                        'receives_email' => true,
                    ],
                ]);
            }

            return $student->load(['guardians', 'currentClass.gradeLevel', 'currentClass.stream']);
        });
    }

    /**
     * Find an existing guardian by school + phone, otherwise create one.
     * Returns null when no guardian identity was supplied.
     *
     * @param  array<string, mixed>  $data
     */
    public function guardianFromData(int $schoolId, array $data): ?Guardian
    {
        $hasIdentity = ! empty($data['guardian_phone'])
            || ! empty($data['guardian_first_name'])
            || ! empty($data['guardian_last_name']);

        if (! $hasIdentity) {
            return null;
        }

        $phone = ! empty($data['guardian_phone'])
            ? preg_replace('/\s+/', '', (string) $data['guardian_phone'])
            : null;

        $attributes = [
            'first_name' => $data['guardian_first_name'] ?? ($data['first_name'] ?? 'Parent'),
            'middle_name' => $data['guardian_middle_name'] ?? null,
            'last_name' => $data['guardian_last_name'] ?? ($data['last_name'] ?? ''),
            'alt_phone' => $data['guardian_alt_phone'] ?? null,
            'email' => $data['guardian_email'] ?? null,
            'national_id' => $data['guardian_national_id'] ?? null,
            'relationship' => $data['guardian_relationship'] ?? 'Parent',
            'address' => $data['guardian_address'] ?? ($data['address'] ?? null),
            'is_primary' => true,
        ];

        if ($phone) {
            return Guardian::query()->firstOrCreate(
                ['school_id' => $schoolId, 'phone' => $phone],
                array_merge(['phone' => $phone], $attributes)
            );
        }

        return Guardian::create(array_merge(['school_id' => $schoolId, 'phone' => null], $attributes));
    }

    /**
     * Link an existing guardian to an existing student (sibling/family linking).
     */
    public function linkGuardian(Student $student, Guardian $guardian, array $pivot = []): void
    {
        $student->guardians()->syncWithoutDetaching([
            $guardian->id => array_merge([
                'school_id' => $student->school_id,
                'relationship' => $guardian->relationship ?: 'Parent',
                'is_primary_contact' => false,
                'is_emergency_contact' => true,
                'can_pickup' => true,
                'can_view_academics' => true,
                'can_view_finance' => true,
                'receives_sms' => true,
                'receives_email' => true,
            ], $pivot),
        ]);
    }
}
