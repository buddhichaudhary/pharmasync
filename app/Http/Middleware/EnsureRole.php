<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Usage in routes:  ->middleware('role:admin,pharmacist')  (FR-03). */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null || !in_array($user->role, $roles, true)) {
            abort(403, 'Your role cannot open this page.');
        }

        return $next($request);
    }
}
