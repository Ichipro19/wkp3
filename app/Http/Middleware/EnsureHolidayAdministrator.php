<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureHolidayAdministrator
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        abort_unless($user && $user->active && in_array($user->role, ['admin', 'sysuser'], true), 403);
        return $next($request);
    }
}