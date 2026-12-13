<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Admin is required to configure and verify TOTP 2FA.
        if ($user->isAdmin() && ! $user->hasTwoFactorEnabled()) {
            if (! $request->routeIs('2fa.setup*')) {
                return redirect()->route('2fa.setup')
                    ->with('warning', 'Autentikasi dua faktor (TOTP) wajib diaktifkan untuk akun admin.');
            }

            return $next($request);
        }

        // Any user with 2FA enabled must pass the 2FA challenge in the current session.
        if ($user->hasTwoFactorEnabled() && $request->session()->get('2fa_verified') !== true) {
            if (! $request->routeIs('2fa.challenge*')) {
                return redirect()->route('2fa.challenge');
            }
        }

        return $next($request);
    }
}
