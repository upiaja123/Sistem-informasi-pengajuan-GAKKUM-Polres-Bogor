<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger
    ) {}

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols()->uncompromised(),
            ],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => 'Anda harus menyetujui pernyataan tujuan pemrosesan data pribadi (UU No. 27 Tahun 2022).',
            'password.min' => 'Kata sandi minimal 12 karakter.',
        ]);

        // Role is strictly assigned on the server; never accepted from user input.
        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'password' => Hash::make($data['password']),
            'consent_at' => now(),
        ]);
        $user->role = User::ROLE_PEMOHON;
        $user->is_active = true;
        $user->save();

        event(new Registered($user));

        $this->auditLogger->log('user_registered', $user, $user, [
            'role' => User::ROLE_PEMOHON,
            'consent_recorded' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('verification.notice');
    }
}
