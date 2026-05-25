<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\Role;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $userRole = auth()->user()?->role->value ?? null;
        if (!auth()->check() || !in_array($userRole, $roles)) {
            abort(403, 'Unauthorized access for role: ' . implode(', ', $roles));
        }

        return $next($request);
    }
}

