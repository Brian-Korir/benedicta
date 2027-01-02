<?php

namespace App\Http\Controllers;

use App\Services\DashboardMetricsService;

/**
 * Role dashboard entry points. The admin/bursar/teacher dashboards are
 * rendered with live, school-scoped metrics from DashboardMetricsService.
 * Parent and student portals have their own controllers/routes.
 */
class DashboardController extends Controller
{
    private const ROLES = ['admin', 'bursar', 'teacher'];

    public function show(string $role, DashboardMetricsService $metrics)
    {
        abort_unless(in_array($role, self::ROLES, true), 404);

        return view("dashboards.{$role}", [
            'role' => $role,
            'm' => $metrics->for($role),
        ]);
    }

    public function showcase()
    {
        return view('design.showcase');
    }
}
