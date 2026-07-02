<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        // Admin panel always accessible (including /admin/login)
        if ($request->is('admin') || $request->is('admin/*')) {
            return $next($request);
        }

        if (! setting('maintenance_mode')) {
            return $next($request);
        }

        // Logged-in admins can preview the live site
        $user = $request->user();
        if ($user && $user->is_admin) {
            return $next($request);
        }

        return response()->view('maintenance', [], 503);
    }
}
