<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Dynamic role middleware (RBAC "Option A").
 *
 * Usage:  ->middleware('role:admin')
 *         ->middleware('role:admin,member')   // any one of the listed roles
 *
 * - Guests are redirected to the login page (401 for JSON requests).
 * - Authenticated users without one of the required roles get 403 Forbidden.
 * - If no role is supplied the middleware denies access (fail closed).
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                abort(401, 'Unauthenticated.');
            }

            return redirect()->guest(route('login'));
        }

        if ($roles === [] || ! $user->hasRole(...$roles)) {
            abort(403, 'Access denied. Your account role is not allowed to access this page or perform this action.');
        }

        return $next($request);
    }
}
