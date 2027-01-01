<?php

namespace App\Support;

use App\Models\Teacher;

/**
 * Resolves the active teacher for the teacher portal.
 * Auth arrives later; for now the seeded default teacher (Mr. Kiprop) is used,
 * with an optional ?teacher=ID override for demos.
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
                $id = request()?->query('teacher') ?? session('teacher_id');
                $this->teacher = $id
                    ? Teacher::query()->find($id)
                    : Teacher::query()->where('status', 'active')->orderBy('id')->first();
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
