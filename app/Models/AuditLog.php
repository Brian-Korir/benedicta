<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id', 'user_id', 'actor_name', 'action',
        'subject_type', 'subject_id', 'properties', 'ip', 'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    public static function record(
        string $action,
        ?Model $subject = null,
        array $properties = [],
        ?string $actorName = null
    ): self {
        $request = app()->runningInConsole() ? null : request();

        return self::create([
            'school_id' => app(\App\Support\SchoolContext::class)->id(),
            'user_id' => $request?->user()?->id,
            'actor_name' => $actorName ?? ($request?->user()?->name ?? ($request ? 'System' : 'Console')),
            'action' => $action,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'properties' => $properties ?: null,
            'ip' => $request?->ip(),
            'user_agent' => $request?->userAgent() ? substr((string) $request->userAgent(), 0, 255) : null,
        ]);
    }
}
