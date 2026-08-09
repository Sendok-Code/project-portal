<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gates the handful of screens legacy restricted to LevelID=1 (`sysusr.php`
 * — managing other staff accounts and their levels). Everything else in
 * the admin area only requires being a logged-in staff member (see
 * `auth:karyawan` on the route group) — legacy's own access control for
 * those screens was scattered per-file LevelID checks with no centralized
 * permission table, so replicating that here would be fabricated, not
 * ported.
 */
class EnsureStaffIsSuperuser
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user('karyawan')?->isSuperuser(), 403, 'Halaman ini hanya untuk Superuser.');

        return $next($request);
    }
}
