<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SecurityController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $sessions = collect();

        if (config('session.driver') === 'database') {
            $sessions = DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->orderByDesc('last_activity')
                ->get()
                ->map(fn ($s) => [
                    'id' => $s->id,
                    'ip_address' => $s->ip_address,
                    'user_agent' => $s->user_agent,
                    'last_activity' => \Carbon\Carbon::createFromTimestamp($s->last_activity),
                    'is_current' => $s->id === $request->session()->getId(),
                ]);
        }

        return view('admin.security.index', compact('user', 'sessions'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols()->uncompromised(),
            ],
        ]);

        $user->forceFill([
            'password' => Hash::make($data['password']),
        ])->save();

        $this->auditLogger->log('admin_password_changed', $user, $user);

        return back()->with('success', 'Kata sandi admin berhasil diperbarui.');
    }

    public function revokeOtherSessions(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        $this->auditLogger->log('admin_other_sessions_revoked', $user, $user);

        return back()->with('success', 'Seluruh sesi lain berhasil dihentikan.');
    }
}
