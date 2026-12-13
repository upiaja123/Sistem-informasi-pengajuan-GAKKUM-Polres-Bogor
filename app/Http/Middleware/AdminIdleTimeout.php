<?php

namespace App\Http\Middleware;

use App\Services\AuditLogger;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminIdleTimeout
{
    public function __construct(
        private readonly AuditLogger $auditLogger
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isAdmin()) {
            $timeoutSeconds = config('lantas.admin_idle_timeout_minutes', 15) * 60;
            $lastActivity = $request->session()->get('admin_last_activity');
            $now = now()->timestamp;

            if ($lastActivity !== null && ($now - (int) $lastActivity) > $timeoutSeconds) {
                $this->auditLogger->log('admin_session_expired', $user, $user);

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    abort(401, 'Sesi admin telah kedaluwarsa karena tidak aktif.');
                }

                return redirect()->route('login')->withErrors([
                    'email' => 'Sesi admin Anda berakhir karena tidak aktif selama 15 menit. Silakan masuk kembali.',
                ]);
            }

            $request->session()->put('admin_last_activity', $now);
        }

        return $next($request);
    }
}
