<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\GradeLevel;
use App\Models\SchoolClass;
use App\Models\Stream;

class AcademicStructureService
{
    public function currentYear(int $schoolId): ?AcademicYear
    {
        return AcademicYear::query()->where('school_id', $schoolId)->where('is_current', true)->first()
            ?? AcademicYear::query()->where('school_id', $schoolId)->latest('id')->first();
    }

    /**
     * Resolve a CBC grade from a free-text label: "Grade 7", "G7", "7", "PP2", "Pre-Primary 1".
     */
    public function resolveGrade(?string $label): ?GradeLevel
    {
        $label = trim((string) $label);
        if ($label === '') {
            return null;
        }
        $upper = strtoupper($label);

        if (preg_match('/PP\s*([12])/', $upper, $m)) {
            return GradeLevel::query()->where('code', 'PP' . $m[1])->first();
        }
        if (preg_match('/(\d{1,2})/', $upper, $m)) {
            $n = (int) $m[1];
            if ($n >= 1 && $n <= 12) {
                return GradeLevel::query()->where('code', 'G' . $n)->first();
            }
        }

        return GradeLevel::query()->whereRaw('UPPER(name) = ?', [$upper])->first();
    }

    public function resolveStream(int $schoolId, ?string $name): ?Stream
    {
        $name = trim((string) $name);
        if ($name === '') {
            return null;
        }
        $upper = strtoupper($name);

        return Stream::query()
            ->where('school_id', $schoolId)
            ->where(function ($q) use ($upper) {
                $q->whereRaw('UPPER(name) = ?', [$upper])
                  ->orWhereRaw('UPPER(code) = ?', [$upper]);
            })
            ->first();
    }

    /**
     * Resolve the concrete class for a grade + stream in the current year.
     * A missing stream falls back to the first class of that grade (e.g. Grade 7A).
     */
    public function resolveClass(
        int $schoolId,
        ?int $classId = null,
        ?string $gradeLabel = null,
        ?string $streamName = null
    ): ?SchoolClass {
        if ($classId) {
            return SchoolClass::query()->where('school_id', $schoolId)->find($classId);
        }

        $grade = $this->resolveGrade($gradeLabel);
        if (! $grade) {
            return null;
        }

        $year = $this->currentYear($schoolId);
        $stream = $this->resolveStream($schoolId, $streamName);

        $query = SchoolClass::query()
            ->where('school_id', $schoolId)
            ->where('grade_level_id', $grade->id);

        if ($year) {
            $query->where('academic_year_id', $year->id);
        }
        if ($stream) {
            $query->where('stream_id', $stream->id);
        }

        return $query->orderBy('sort_order')->orderBy('name')->first();
    }
}
