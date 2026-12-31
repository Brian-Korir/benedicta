<?php

namespace App\Services;

use App\Models\Student;

/**
 * Builds a flat learner register aligned to the KEMIS/NEMIS data set,
 * including data-quality flags used when checking records against KEMIS.
 */
class LearnerExportService
{
    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'KEMIS_UPI', 'Admission_No', 'First_Name', 'Middle_Name', 'Last_Name',
            'Gender', 'Date_of_Birth', 'Age', 'Birth_Certificate_No',
            'Nationality', 'County', 'Address',
            'Grade', 'Stream', 'Class', 'Boarding_Status',
            'Admission_Date', 'Previous_School', 'Status',
            'Guardian_Name', 'Guardian_Relationship', 'Guardian_Phone', 'Guardian_Email',
            'KEMIS_Check_Flags',
        ];
    }

    /**
     * @return array<int, array<int, mixed>>
     */
    public function rows(?int $schoolId = null): array
    {
        $query = Student::query()
            ->with(['currentClass.gradeLevel', 'currentClass.stream', 'guardians'])
            ->orderBy('last_name')->orderBy('first_name');

        if ($schoolId) {
            $query->where('school_id', $schoolId);
        }

        $students = $query->get();

        $upiDuplicates = Student::query()
            ->when($schoolId, fn ($q) => $q->where('school_id', $schoolId))
            ->whereNotNull('upi_no')
            ->select('upi_no')
            ->groupBy('upi_no')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('upi_no')
            ->flip();

        $admDuplicates = Student::query()
            ->when($schoolId, fn ($q) => $q->where('school_id', $schoolId))
            ->select('admission_no')
            ->groupBy('admission_no')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('admission_no')
            ->flip();

        $rows = [];
        foreach ($students as $s) {
            $guardian = $s->guardians->first();
            $class = $s->currentClass;
            $grade = $class?->gradeLevel;
            $stream = $class?->stream;

            $flags = [];
            if (! $s->upi_no) {
                $flags[] = 'MISSING_UPI';
            } elseif (isset($upiDuplicates[$s->upi_no])) {
                $flags[] = 'DUPLICATE_UPI';
            }
            if (! $s->birth_certificate_no) {
                $flags[] = 'MISSING_BIRTH_CERT';
            }
            if (isset($admDuplicates[$s->admission_no])) {
                $flags[] = 'DUPLICATE_ADM_NO';
            }
            if (! $guardian || ! $guardian->phone) {
                $flags[] = 'MISSING_GUARDIAN_PHONE';
            }
            if (! $class) {
                $flags[] = 'NO_CLASS_ASSIGNED';
            }
            if (! in_array($s->gender, ['Male', 'Female'], true)) {
                $flags[] = 'INVALID_GENDER';
            }
            if ($s->date_of_birth && $s->date_of_birth->age < 3) {
                $flags[] = 'DOB_TOO_YOUNG';
            }

            $rows[] = [
                $s->upi_no,
                $s->admission_no,
                $s->first_name,
                $s->middle_name,
                $s->last_name,
                $s->gender,
                $s->date_of_birth?->format('Y-m-d'),
                $s->age,
                $s->birth_certificate_no,
                $s->nationality,
                $s->county,
                $s->address,
                $grade?->name,
                $stream?->name,
                $class?->name,
                $s->boarding_status,
                $s->admission_date?->format('Y-m-d'),
                $s->previous_school,
                $s->status,
                $guardian?->full_name,
                $guardian?->pivot?->relationship ?? $guardian?->relationship,
                $guardian?->phone,
                $guardian?->email,
                implode('; ', $flags),
            ];
        }

        return $rows;
    }

    /**
     * Two example rows for the downloadable import template.
     *
     * @return array<int, array<int, mixed>>
     */
    public function templateRows(): array
    {
        return [
            [
                'UPI1234567', 'BEN/2026/0001', 'Brian', 'Kip', 'Mwangi', 'Male', '2013-04-12',
                '712345678', 'Kenyan', 'Nakuru', 'Box 100 Nakuru', 'Grade 7', 'A', 'Grade 7A',
                'day', '2026-01-12', '', 'David Mwangi', 'Father', '0712345678', 'david@example.ke',
            ],
            [
                '', 'BEN/2026/0002', 'Mercy', 'Wanjiku', 'Mwangi', 'Female', '2020-08-02',
                '', 'Kenyan', 'Nakuru', 'Box 100 Nakuru', 'PP2', 'A', 'PP2 A',
                'day', '2026-01-12', '', 'David Mwangi', 'Father', '0712345678', 'david@example.ke',
            ],
        ];
    }

    /**
     * @return array<int, string>
     */
    public function templateHeadings(): array
    {
        return [
            'UPI_No', 'Admission_No', 'First_Name', 'Middle_Name', 'Last_Name', 'Gender',
            'Date_of_Birth', 'Birth_Certificate_No', 'Nationality', 'County', 'Address',
            'Grade', 'Stream', 'Class_Name', 'Boarding_Status', 'Admission_Date', 'Previous_School',
            'Guardian_First_Name', 'Guardian_Last_Name', 'Guardian_Phone', 'Guardian_Email',
            'Guardian_Relationship',
        ];
    }
}
