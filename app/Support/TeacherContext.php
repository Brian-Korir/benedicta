<?php

namespace App\Support;

use App\Models\Teacher;

/**
 * Resolves the active teacher for the teacher portal.
 * Prefers the logged-in user's linked teacher_id, then the seeded default.
 */
class TeacherContext
{
    protected ?Teacher $teacher = null;

    protected bool $resolved = false;

    public function teacher(): ?Teacher
    {
        if (! $this->resolved) {
            $this->resolved = true;
            try {
                $user = auth()->user();

                if ($user?->teacher_id) {
                    $linked = Teacher::query()->find($user->teacher_id);
                    if ($linked) {
                        return $this->teacher = $linked;
                    }
                }

                $this->teacher = Teacher::query()->where('status', 'active')->orderBy('id')->first();
            } catch (\Throwable $e) {
                $this->teacher = null;
            }
        }

        return $this->teacher;
    }

    public function id(): ?int
    {
        return $this->teacher()?->id;
    }

    public function setTeacher(Teacher $teacher): void
    {
        $this->teacher = $teacher;
        $this->resolved = true;
    }
}
