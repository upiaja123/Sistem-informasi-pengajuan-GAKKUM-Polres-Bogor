<?php

namespace App\Http\Controllers\Auth;

use App\Contracts\WhatsappSender;
use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
        private readonly WhatsappSender $whatsappSender
    ) {}

    public function notice(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route(
                $request->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard'
            );
        }

        return view('auth.verify-email', [
            'user' => $request->user(),
        ]);
    }

    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route(
                $request->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard'
            );
        }

        $request->fulfill();
        $request->session()->forget('url.intended');

        $this->auditLogger->log('email_verified', $request->user(), $request->user());

        return redirect()->route(
            $request->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard'
        )->with('success', 'Email Anda berhasil diverifikasi.');
    }

    public function resend(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route(
                $request->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard'
            );
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'Tautan dan kode verifikasi baru telah dikirim ke email Anda.');
    }

    public function verifyEmailCode(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
        }

        $request->validate([
            'email_code' => ['required', 'digits:6'],
        ]);

        $cacheKey = 'email_verify_otp:'.$user->id;
        $record = Cache::get($cacheKey);

        if (! is_array($record) || empty($record['hash'])) {
            return back()->withErrors(['email_code' => 'Kode verifikasi email sudah kedaluwarsa. Silakan kirim ulang.']);
        }

        if (($record['attempts'] ?? 0) >= 5) {
            Cache::forget($cacheKey);

            return back()->withErrors(['email_code' => 'Terlalu banyak percobaan salah. Silakan kirim ulang kode baru.']);
        }

        if (! Hash::check((string) $request->input('email_code'), (string) $record['hash'])) {
            $record['attempts'] = ($record['attempts'] ?? 0) + 1;
            Cache::put($cacheKey, $record, now()->addMinutes(15));

            return back()->withErrors(['email_code' => 'Kode verifikasi email tidak sesuai.']);
        }

        Cache::forget($cacheKey);
        $user->markEmailAsVerified();
        $request->session()->forget('url.intended');

        $this->auditLogger->log('email_verified_via_code', $user, $user);

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard')
            ->with('success', 'Email Anda berhasil diverifikasi.');
    }

    public function sendWhatsappOtp(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
        }

        $data = $request->validate([
            'no_hp' => ['required', 'string', 'min:10', 'max:20'],
        ]);

        $phone = trim($data['no_hp']);
        if ($user->no_hp !== $phone) {
            $user->no_hp = $phone;
            $user->save();
        }

        $otp = (string) random_int(100000, 999999);
        $cacheKey = 'wa_verify_otp:'.$user->id;
        Cache::put($cacheKey, [
            'hash' => Hash::make($otp),
            'attempts' => 0,
        ], now()->addMinutes(15));

        $message = "Kode verifikasi akun Unit Gakkum Satlantas Polres Bogor Anda adalah: {$otp}. Berlaku 15 menit. Jangan bagikan kode ini kepada siapa pun.";
        $sent = $this->whatsappSender->send($phone, $message);

        if (! $sent) {
            return back()->with('error', 'Gagal mengirim kode ke WhatsApp. Pastikan gateway WhatsApp aktif atau gunakan verifikasi email.');
        }

        $this->auditLogger->log('whatsapp_otp_sent', $user, $user);

        return back()->with('success', 'Kode verifikasi 6 digit telah dikirim ke WhatsApp Anda.');
    }

    public function verifyWhatsappOtp(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
        }

        $request->validate([
            'otp_code' => ['required', 'digits:6'],
        ]);

        $cacheKey = 'wa_verify_otp:'.$user->id;
        $record = Cache::get($cacheKey);

        if (! is_array($record) || empty($record['hash'])) {
            return back()->withErrors(['otp_code' => 'Kode verifikasi WhatsApp sudah kedaluwarsa. Silakan kirim ulang.']);
        }

        if (($record['attempts'] ?? 0) >= 5) {
            Cache::forget($cacheKey);

            return back()->withErrors(['otp_code' => 'Terlalu banyak percobaan salah. Silakan minta kode baru.']);
        }

        if (! Hash::check((string) $request->input('otp_code'), (string) $record['hash'])) {
            $record['attempts'] = ($record['attempts'] ?? 0) + 1;
            Cache::put($cacheKey, $record, now()->addMinutes(15));

            return back()->withErrors(['otp_code' => 'Kode verifikasi WhatsApp tidak sesuai.']);
        }

        Cache::forget($cacheKey);
        $user->markEmailAsVerified();
        $request->session()->forget('url.intended');

        $this->auditLogger->log('account_verified_via_whatsapp', $user, $user);

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard')
            ->with('success', 'Akun Anda berhasil diverifikasi melalui WhatsApp.');
    }
}
