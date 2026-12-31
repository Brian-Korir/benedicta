<?php

namespace App\Models\Concerns;

use App\Models\School;
use App\Support\SchoolContext;
use Illuminate\Database\Eloquent\Builder;

/**
 * Applies strict tenant scoping:
 *  - auto-fills school_id on create from the active SchoolContext
 *  - adds a global WHERE school_id = current school to every query
 *
 * Cross-tenant access must explicitly call withoutGlobalScope('school')
 * and is reserved for platform admins / audited actions.
 */
trait BelongsToSchool
{
    public static function bootBelongsToSchool(): void
    {
        static::creating(function ($model) {
            if (empty($model->school_id)) {
                $id = app(SchoolContext::class)->id();
                if ($id) {
                    $model->school_id = $id;
                }
            }
        });

        static::addGlobalScope('school', function (Builder $builder) {
            $id = app(SchoolContext::class)->id();
            if ($id) {
                $builder->where($builder->getModel()->getTable().'.school_id', $id);
            }
        });
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
