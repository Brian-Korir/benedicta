<?php

namespace App\Services;

use App\Imports\LearnerRowsImport;
use App\Models\Guardian;
use App\Models\ImportBatch;
use App\Models\Student;
use App\Support\SchoolContext;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class LearnerImportService
{
    /**
     * Canonical field => accepted header variants (already normalized to a-z0-9).
     */
    private const HEADER_MAP = [
        'admission_no' => ['admissionno', 'admno', 'admissionnumber', 'adm', 'admission'],
        'upi_no' => ['upi', 'upino', 'nemisupi', 'kemisupi', 'uniqueidentifier', 'upinumber'],
        'first_name' => ['firstname', 'first', 'fname', 'christianname'],
        'middle_name' => ['middlename', 'middle', 'mname', 'othernames'],
        'last_name' => ['lastname', 'last', 'surname', 'lname', 'familyname'],
        'gender' => ['gender', 'sex'],
        'date_of_birth' => ['dateofbirth', 'dob', 'birthdate', 'dateborn'],
        'birth_certificate_no' => ['birthcertificateno', 'birthcertno', 'birthcertificate', 'certno', 'birthentryno'],
        'nationality' => ['nationality', 'country'],
        'county' => ['county', 'countyoforigin'],
        'address' => ['address', 'postaladdress', 'residence'],
        'grade' => ['grade', 'gradelevel', 'classgrade', 'level', 'gradecode'],
        'stream' => ['stream', 'classstream', 'streamname'],
        'class_name' => ['class', 'classname', 'classfullname', 'classsection'],
        'boarding_status' => ['boardingstatus', 'boarding', 'dayboarding'],
        'admission_date' => ['admissiondate', 'dateadmitted', 'dateofadmission', 'admittedon'],
        'previous_school' => ['previousschool', 'formerschool', 'lastschool'],
        'guardian_first_name' => ['guardianfirstname', 'parentfirstname', 'fatherfirstname', 'motherfirstname'],
        'guardian_last_name' => ['guardianlastname', 'parentlastname', 'fatherlastname', 'motherlastname', 'parentsurname'],
        'guardian_phone' => ['guardianphone', 'parentphone', 'fatherphone', 'motherphone', 'phone', 'phonenumber', 'contact', 'mobile', 'guardianmobile'],
        'guardian_email' => ['guardianemail', 'parentemail', 'email', 'emailaddress'],
        'guardian_relationship' => ['guardianrelationship', 'relationship', 'parenttype', 'guardianrelation'],
        'guardian_national_id' => ['guardiannationalid', 'parentid', 'parentnationalid', 'idnumber'],
    ];

    public function __construct(
        public AcademicStructureService $structure,
        public AdmissionService $admissions
    ) {
    }

    /**
     * Read an uploaded .xlsx/.csv and process every row. Returns the persisted batch.
     */
    public function import(UploadedFile $file, ?int $schoolId = null): ImportBatch
    {
        $schoolId = $schoolId ?? app(SchoolContext::class)->id();

        $batch = ImportBatch::create([
            'school_id' => $schoolId,
            'type' => 'learners',
            'original_name' => $file->getClientOriginalName(),
            'status' => 'processing',
        ]);

        try {
            $reader = new LearnerRowsImport();
            Excel::import($reader, $file);
            $rows = $reader->rows ?? collect();

            $result = $this->processRows($rows, $schoolId);

            $batch->update([
                'total_rows' => $result['total'],
                'created_count' => $result['created'],
                'updated_count' => $result['updated'],
                'linked_count' => $result['linked'],
                'skipped_count' => $result['skipped'],
                'error_count' => count($result['errors']),
                'errors' => array_slice($result['errors'], 0, 100),
                'summary' => [
                    'class_breakdown' => $result['class_breakdown'],
                ],
                'status' => 'completed',
            ]);
        } catch (\Throwable $e) {
            $batch->update([
                'status' => 'failed',
                'errors' => [['row' => 0, 'error' => $e->getMessage()]],
            ]);
        }

        return $batch->fresh();
    }

    /**
     * @param  Collection<int, Collection|array>  $rows
     * @return array<string, mixed>
     */
    public function processRows(Collection $rows, int $schoolId): array
    {
        $created = $updated = $linked = $skipped = 0;
        $errors = [];
        $classBreakdown = [];

        foreach ($rows as $index => $rawRow) {
            $rowNumber = $index + 2; // +1 heading, +1 1-based
            $row = $this->normalizeRow($rawRow->toArray());

            // Skip fully empty rows.
            if (trim(implode('', array_values($row))) === '') {
                continue;
            }

            $first = trim((string) ($row['first_name'] ?? ''));
            $last = trim((string) ($row['last_name'] ?? ''));
            $gender = $this->parseGender($row['gender'] ?? null);
            $dob = $this->parseDate($row['date_of_birth'] ?? null);

            if ($first === '' || $last === '') {
                $skipped++;
                $errors[] = ['row' => $rowNumber, 'error' => 'Missing first name or surname.'];
                continue;
            }
            if (! $gender) {
                $skipped++;
                $errors[] = ['row' => $rowNumber, 'error' => "Invalid/missing gender for {$first} {$last} (use Male/Female)."];
                continue;
            }
            if (! $dob) {
                $skipped++;
                $errors[] = ['row' => $rowNumber, 'error' => "Invalid/missing date of birth for {$first} {$last}."];
                continue;
            }

            try {
                DB::transaction(function () use (
                    $row, $schoolId, $first, $last, $gender, $dob, $rowNumber,
                    &$created, &$updated, &$linked, &$classBreakdown
                ) {
                    $admissionNo = trim((string) ($row['admission_no'] ?? '')) ?: null;
                    $upi = trim((string) ($row['upi_no'] ?? '')) ?: null;

                    $student = null;
                    if ($admissionNo) {
                        $student = Student::query()
                            ->where('school_id', $schoolId)
                            ->where('admission_no', $admissionNo)
                            ->first();
                    }
                    if (! $student && $upi) {
                        $student = Student::query()
                            ->where('school_id', $schoolId)
                            ->where('upi_no', $upi)
                            ->first();
                    }

                    $class = $this->structure->resolveClass(
                        $schoolId,
                        null,
                        $row['grade'] ?? null,
                        $row['stream'] ?? null
                    );
                    // An explicit class name wins when it matches.
                    if (! empty($row['class_name'])) {
                        $named = \App\Models\SchoolClass::query()
                            ->where('school_id', $schoolId)
                            ->where('name', trim($row['class_name']))
                            ->first();
                        if ($named) {
                            $class = $named;
                        }
                    }

                    $payload = [
                        'school_id' => $schoolId,
                        'upi_no' => $upi,
                        'first_name' => $first,
                        'middle_name' => trim((string) ($row['middle_name'] ?? '')) ?: null,
                        'last_name' => $last,
                        'gender' => $gender,
                        'date_of_birth' => $dob,
                        'birth_certificate_no' => trim((string) ($row['birth_certificate_no'] ?? '')) ?: null,
                        'nationality' => trim((string) ($row['nationality'] ?? '')) ?: 'Kenyan',
                        'county' => trim((string) ($row['county'] ?? '')) ?: null,
                        'address' => trim((string) ($row['address'] ?? '')) ?: null,
                        'admission_date' => $this->parseDate($row['admission_date'] ?? null) ?: now()->toDateString(),
                        'boarding_status' => $this->parseBoarding($row['boarding_status'] ?? null),
                        'previous_school' => trim((string) ($row['previous_school'] ?? '')) ?: null,
                    ];

                    // Only touch placement when a grade/stream/class actually resolved.
                    if ($class) {
                        $payload['current_class_id'] = $class->id;
                        $payload['admission_grade_id'] = $class->grade_level_id;
                    } elseif ($grade = $this->structure->resolveGrade($row['grade'] ?? null)) {
                        $payload['admission_grade_id'] = $grade->id;
                    }

                    if ($student) {
                        // Partial update: columns absent from the import row must be preserved,
                        // not reset to create-time defaults.
                        $provided = static function (string ...$keys) use ($row): bool {
                            foreach ($keys as $k) {
                                if (array_key_exists($k, $row) && trim((string) ($row[$k] ?? '')) !== '') {
                                    return true;
                                }
                            }
                            return false;
                        };

                        if (! $provided('upi_no')) {
                            unset($payload['upi_no']);
                        }
                        if (! $provided('middle_name')) {
                            unset($payload['middle_name']);
                        }
                        if (! $provided('birth_certificate_no')) {
                            unset($payload['birth_certificate_no']);
                        }
                        if (! $provided('nationality')) {
                            unset($payload['nationality']);
                        }
                        if (! $provided('county')) {
                            unset($payload['county']);
                        }
                        if (! $provided('address')) {
                            unset($payload['address']);
                        }
                        if (! $provided('admission_date')) {
                            unset($payload['admission_date']);
                        }
                        if (! $provided('boarding_status')) {
                            unset($payload['boarding_status']);
                        }
                        if (! $provided('previous_school')) {
                            unset($payload['previous_school']);
                        }

                        $student->fill($payload)->save();
                        $updated++;
                    } else {
                        $payload['status'] = 'active';
                        $payload['admission_no'] = $admissionNo ?: Student::nextAdmissionNo($schoolId);
                        $student = Student::create($payload);
                        $created++;
                    }

                    if ($class) {
                        $classBreakdown[$class->name] = ($classBreakdown[$class->name] ?? 0) + 1;
                    }

                    // Guardian / sibling linking by phone.
                    $guardian = $this->admissions->guardianFromData($schoolId, $row);
                    if ($guardian) {
                        $already = $student->guardians()->where('guardian_id', $guardian->id)->exists();
                        $this->admissions->linkGuardian($student, $guardian, [
                            'relationship' => $row['guardian_relationship'] ?? ($guardian->relationship ?: 'Parent'),
                            'is_primary_contact' => true,
                        ]);
                        if (! $already) {
                            $linked++;
                        }
                    }
                });
            } catch (\Throwable $e) {
                $skipped++;
                $errors[] = ['row' => $rowNumber, 'error' => $e->getMessage()];
            }
        }

        return [
            'total' => $rows->count(),
            'created' => $created,
            'updated' => $updated,
            'linked' => $linked,
            'skipped' => $skipped,
            'errors' => $errors,
            'class_breakdown' => $classBreakdown,
        ];
    }

    /**
     * Normalize arbitrary heading variants onto canonical keys.
     *
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function normalizeRow(array $row): array
    {
        $out = [];
        foreach ($row as $heading => $value) {
            $key = preg_replace('/[^a-z0-9]/', '', strtolower((string) $heading));
            $canonical = null;
            foreach (self::HEADER_MAP as $canon => $variants) {
                if (in_array($key, $variants, true)) {
                    $canonical = $canon;
                    break;
                }
            }
            if ($canonical) {
                $out[$canonical] = is_string($value) ? trim($value) : $value;
            }
        }

        return $out;
    }

    private function parseGender(mixed $value): ?string
    {
        $v = strtoupper(trim((string) $value));
        if ($v === '') {
            return null;
        }
        if (str_starts_with($v, 'M')) {
            return 'Male';
        }
        if (str_starts_with($v, 'F')) {
            return 'Female';
        }

        return null;
    }

    private function parseBoarding(mixed $value): string
    {
        $v = strtoupper(trim((string) $value));
        if (str_starts_with($v, 'B')) {
            return 'boarding';
        }

        return 'day';
    }

    private function parseDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }
        if (is_numeric($value) && (float) $value > 20000 && (float) $value < 80000) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
            } catch (\Throwable) {
                // fall through
            }
        }

        $s = trim((string) $value);
        foreach (['Y-m-d', 'd/m/Y', 'm/d/Y', 'd-m-Y', 'Y/m/d', 'd.m.Y'] as $format) {
            $d = \DateTime::createFromFormat($format, $s);
            if ($d && $d->format($format) === $s) {
                return $d->format('Y-m-d');
            }
        }

        try {
            return Carbon::parse($s)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }
}
