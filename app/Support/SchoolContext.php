<?php

namespace App\Support;

use App\Models\School;

/**
 * Resolves the active school (tenant) for the current request/job.
 *
 * The UI prototype runs a single seeded school; with auth + memberships (M1)
 * this becomes the school chosen in the switcher / derived from the route.
 */
class SchoolContext
{
    protected ?School $school = null;

    protected bool $resolved = false;

    public function school(): ?School
    {
        if (! $this->resolved) {
            $this->resolved = true;
            try {
                // Prefer the authenticated user's tenant (works even when model
                // binding runs before the context middleware).
                $userSchoolId = auth()->check() ? auth()->user()?->school_id : null;

                if ($userSchoolId) {
                    $this->school = School::query()->find($userSchoolId);
                }

                if (! $this->school) {
                    $this->school = School::query()->where('status', 'active')->first()
                        ?? School::query()->first();
                }
            } catch (\Throwable $e) {
                $this->school = null; // table not migrated yet
            }
        }

        return $this->school;
    }

    public function id(): ?int
    {
        return $this->school()?->id;
    }

    public function setSchool(School $school): void
    {
        $this->school = $school;
        $this->resolved = true;
    }
}
