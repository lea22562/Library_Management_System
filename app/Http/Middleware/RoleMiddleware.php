<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        

        // Convert "admin,librarian" into separate roles
        $allowedRoles = [];

        foreach ($roles as $role) {
            $allowedRoles = array_merge(
                $allowedRoles,
                explode(',', $role)
            );
        }

        // Remove unnecessary spaces
        $allowedRoles = array_map('trim', $allowedRoles);

        // Check login and permission
        if (
            !$request->user() ||
            !in_array($request->user()->role, $allowedRoles)
        ) {
            abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
