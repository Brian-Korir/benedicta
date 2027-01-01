<?php

namespace App\Http\Middleware;

use App\Support\SchoolContext;
use Closure;
use Illuminate\Http\Request;

class SetSchoolContext
{
    public function __construct(public SchoolContext $context)
    {
    }

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Every authenticated user is bound to exactly one school/tenant.
        if ($user && $user->school_id) {
            $school = \App\Models\School::query()->find($user->school_id);
            if ($school) {
                $this->context->setSchool($school);
            }
        }

        return $next($request);
    }
}
