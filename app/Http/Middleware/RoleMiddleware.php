<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $allowedRoles = [];
        foreach ($roles as $role) {
            foreach (explode(',', $role) as $part) {
                $trimmed = trim($part);
                if ($trimmed !== '') {
                    $allowedRoles[] = $trimmed;
                }
            }
        }

        if (Auth::check() && in_array(Auth::user()->role, $allowedRoles, true)) {
            return $next($request);
        }

        abort(403, 'Unauthorized action. Check your role.');
    }
}
