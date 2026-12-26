<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Usage in routes:  ->middleware('permission:medicines.manage')  (see config/rbac.php). */
class EnsurePermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if ($user === null || !$user->hasPermission($permission)) {
            abort(403, 'Your role cannot open this page.');
        }

        return $next($request);
    }
}
