<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Services\TotpService;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    public function __construct(
        private readonly TotpService $totpService,
        private readonly AuditLogger $auditLogger
    ) {}

    public function showSetup(Request $request): View
    {
        $user = $request->user();
        $secret = $request->session()->get('2fa_pending_secret');

        if (! $secret) {
            $secret = $this->totpService->generateSecret();
            $request->session()->put('2fa_pending_secret', $secret);
        }

        $otpAuthUri = $this->totpService->getOtpAuthUri(
            'Satlantas Polres Bogor - Gakkum',
            $user->email,
            $secret
        );

        $qrDataUri = (new QRCode(new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel' => EccLevel::M,
            'outputBase64' => true,
        ])))->render($otpAuthUri);

        return view('auth.two-factor-setup', [
            'secret' => $secret,
            'otpAuthUri' => $otpAuthUri,
            'qrDataUri' => $qrDataUri,
            'isEnabled' => $user->hasTwoFactorEnabled(),
            'isMandatory' => $user->isAdmin(),
        ]);
    }

    public function storeSetup(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'digits:6'],
        ]);

        $user = $request->user();
        $secret = $request->session()->get('2fa_pending_secret');

        if (! $secret || ! $this->totpService->verifyCode($secret, (string) $request->input('code'))) {
            return back()->withErrors(['code' => 'Kode TOTP tidak valid. Periksa waktu perangkat Anda dan coba lagi.']);
        }

        $user->two_factor_secret = $secret;
        $user->two_factor_confirmed_at = now();
        $user->save();

        $request->session()->forget('2fa_pending_secret');
        $request->session()->put('2fa_verified', true);

        $this->auditLogger->log('two_factor_enabled', $user, $user);

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard')
            ->with('success', 'Autentikasi dua faktor (TOTP) berhasil diaktifkan.');
    }

    public function showChallenge(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasTwoFactorEnabled()) {
            return redirect()->route($user->isAdmin() ? '2fa.setup' : 'user.dashboard');
        }

        if ($request->session()->get('2fa_verified') === true) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
        }

        return view('auth.two-factor-challenge');
    }

    public function verifyChallenge(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'digits:6'],
        ]);

        $user = $request->user();
        $secret = $user->two_factor_secret;

        if (! $secret || ! $this->totpService->verifyCode($secret, (string) $request->input('code'))) {
            $this->auditLogger->log('two_factor_failed', $user, $user);

            return back()->withErrors(['code' => 'Kode autentikasi tidak valid.']);
        }

        $request->session()->regenerate();
        $request->session()->put('2fa_verified', true);
        $request->session()->forget('url.intended');

        if ($user->isAdmin()) {
            $request->session()->put('admin_last_activity', now()->timestamp);
        }

        $this->auditLogger->log('two_factor_verified', $user, $user);

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
    }

    public function disable(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            abort(403, 'Admin wajib mengaktifkan autentikasi dua faktor.');
        }

        $user->two_factor_secret = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        $request->session()->forget('2fa_verified');

        $this->auditLogger->log('two_factor_disabled', $user, $user);

        return back()->with('success', 'Autentikasi dua faktor dinonaktifkan.');
    }
}
