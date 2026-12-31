<?php

namespace App\Http\Controllers;

/**
 * UI prototype controller.
 *
 * The dashboards currently render clearly-marked SAMPLE data that mirrors the
 * proposed schema. Once the migrations/models are approved, each array is
 * replaced by a dedicated Service / Action + Eloquent query.
 */
class DashboardController extends Controller
{
    private const ROLES = ['admin', 'bursar', 'teacher', 'parent', 'student'];

    public function show(string $role)
    {
        abort_unless(in_array($role, self::ROLES, true), 404);

        return view("dashboards.{$role}", ['role' => $role]);
    }

    public function showcase()
    {
        return view('design.showcase');
    }
}
