<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const GENERIC_LOGIN_ERROR = 'Kredensial tidak sesuai atau akses sementara dibatasi.';

    public function __construct(
        private readonly AuditLogger $auditLogger
    ) {}

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower(trim($credentials['email']));
        $ip = (string) $request->ip();
        $accountKey = 'login:account:'.sha1($email);
        $ipKey = 'login:ip:'.sha1($ip);
        $maxAttempts = (int) config('lantas.max_login_attempts', 5);
        $lockoutMinutes = (int) config('lantas.lockout_minutes', 15);

        if (RateLimiter::tooManyAttempts($accountKey, $maxAttempts) || RateLimiter::tooManyAttempts($ipKey, $maxAttempts * 3)) {
            $this->auditLogger->log('login_rate_limited', null, null, [
                'email_hash' => hash('sha256', $email),
            ], $ip);

            return back()->withErrors(['email' => self::GENERIC_LOGIN_ERROR])->onlyInput('email');
        }

        $user = User::where('email', $email)->first();

        if (! $user || ! $user->is_active || $user->isLocked() || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($accountKey, $lockoutMinutes * 60);
            RateLimiter::hit($ipKey, $lockoutMinutes * 60);

            if ($user) {
                $user->failed_login_attempts = ($user->failed_login_attempts ?? 0) + 1;
                if ($user->failed_login_attempts >= $maxAttempts) {
                    $user->locked_until = now()->addMinutes($lockoutMinutes);
                }
                $user->save();

                if ($user->failed_login_attempts >= 3) {
                    $this->auditLogger->log('login_failure_spike', null, $user, [
                        'attempts' => $user->failed_login_attempts,
                        'locked' => $user->isLocked(),
                    ], $ip);
                }
            }

            $this->auditLogger->log('login_failed', null, $user, [
                'email_hash' => hash('sha256', $email),
            ], $ip);

            return back()->withErrors(['email' => self::GENERIC_LOGIN_ERROR])->onlyInput('email');
        }

        RateLimiter::clear($accountKey);
        RateLimiter::clear($ipKey);

        $user->failed_login_attempts = 0;
        $user->locked_until = null;
        $user->save();

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $request->session()->forget(['2fa_verified', 'url.intended']);

        if ($user->isAdmin()) {
            $request->session()->put('admin_last_activity', now()->timestamp);
        }

        $this->auditLogger->log('login_success', $user, $user, [
            'role' => $user->role,
        ], $ip);

        if ($user->isAdmin() && ! $user->hasTwoFactorEnabled()) {
            return redirect()->route('2fa.setup');
        }

        if ($user->hasTwoFactorEnabled()) {
            return redirect()->route('2fa.challenge');
        }

        // Always land on the account owner's default dashboard. Deep links copied by
        // another role/account must never leave the user on a forbidden or missing page.
        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user) {
            $this->auditLogger->log('logout', $user, $user);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
