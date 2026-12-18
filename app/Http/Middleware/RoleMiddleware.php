<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->role !== $role) {
            if ($request->expectsJson()) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }

            return redirect()
                ->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard')
                ->with('error', 'Anda tidak memiliki akses ke halaman tersebut. Anda diarahkan ke dashboard akun Anda.');
        }

        return $next($request);
    }
}
