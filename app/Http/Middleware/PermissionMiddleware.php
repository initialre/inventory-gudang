<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Cek apakah user punya salah satu dari permission yang diminta.
     * Contoh pemakaian di route: middleware('permission:input_stock')
     *                        atau: middleware('permission:approve_stock,manage_users')
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = auth()->user();

        if (!$user) {
            abort(403);
        }

        foreach ($permissions as $permission) {
            if ($user->can($permission)) {
                return $next($request);
            }
        }

        abort(403, 'Anda tidak memiliki akses untuk halaman ini.');
    }
}
