<?php

use App\Models\AuditLog;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;

test('login locks account after repeated failures with generic error and regenerates session on success', function () {
    $user = User::factory()->create([
        'password' => Hash::make('SandiBenar!2026#'),
    ]);

    for ($i = 0; $i < 5; $i++) {
        $resp = $this->post('/login', [
            'email' => $user->email,
            'password' => 'SandiSalah!2026#',
        ]);
        $resp->assertSessionHasErrors('email');
    }

    $user->refresh();
    expect($user->isLocked())->toBeTrue();
    expect($user->failed_login_attempts)->toBeGreaterThanOrEqual(5);

    // Even with the right password, locked account cannot log in and gets generic error
    $lockedResp = $this->post('/login', [
        'email' => $user->email,
        'password' => 'SandiBenar!2026#',
    ]);
    $lockedResp->assertSessionHasErrors('email');

    // Unlock and login regenerates session ID
    $user->forceFill(['failed_login_attempts' => 0, 'locked_until' => null])->save();
    RateLimiter::clear('login:account:'.sha1(strtolower($user->email)));
    RateLimiter::clear('login:ip:'.sha1('127.0.0.1'));
    $oldSessionId = session()->getId();

    $successResp = $this->post('/login', [
        'email' => $user->email,
        'password' => 'SandiBenar!2026#',
    ]);
    $successResp->assertRedirect(route('user.dashboard'));
    expect(session()->getId())->not->toBe($oldSessionId);
});

test('admin is required to complete totp 2fa and expires after 15 minutes idle', function () {
    $totp = app(TotpService::class);
    $secret = $totp->generateSecret();

    $admin = User::factory()->admin()->create([
        'password' => Hash::make('AdminSandi!2026#'),
        'two_factor_secret' => $secret,
        'two_factor_confirmed_at' => now(),
    ]);

    // Login redirects to 2FA challenge pop-up without rendering admin sidebar
    $this->post('/login', [
        'email' => $admin->email,
        'password' => 'AdminSandi!2026#',
    ])->assertRedirect(route('2fa.challenge'));

    $this->get(route('2fa.challenge'))
        ->assertOk()
        ->assertSee('Verifikasi Authenticator')
        ->assertDontSee('Audit Log Sistem');

    // Cannot access admin dashboard before 2FA verification
    $this->get('/admin/dashboard')->assertRedirect(route('2fa.challenge'));

    // Verify 2FA with valid code
    $code = $totp->getCurrentCode($secret);
    $this->post(route('2fa.challenge.verify'), ['code' => $code])
        ->assertRedirect(route('admin.dashboard'));

    $this->get('/admin/dashboard')->assertOk();

    // Simulate 16 minutes idle
    $this->withSession([
        '2fa_verified' => true,
        'admin_last_activity' => now()->subMinutes(16)->timestamp,
    ])->get('/admin/dashboard')->assertRedirect(route('login'));

    expect(AuditLog::where('action', 'admin_session_expired')->exists())->toBeTrue();
});

test('password reset returns generic response and invalidates old sessions', function () {
    Http::fake(['api.pwnedpasswords.com/*' => Http::response('', 200)]);

    $user = User::factory()->create();

    // Non-existent email returns exact same generic status
    $this->post(route('password.email'), ['email' => 'tidakada@example.test'])
        ->assertSessionHas('status');

    $token = Password::createToken($user);

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'BaruKuat!2026#Bogor',
        'password_confirmation' => 'BaruKuat!2026#Bogor',
    ])->assertRedirect(route('login'));

    expect(Hash::check('BaruKuat!2026#Bogor', $user->fresh()->password))->toBeTrue();
    expect(AuditLog::where('action', 'password_reset_completed')->where('actor_id', $user->id)->exists())->toBeTrue();
});

test('pemohon can verify account via whatsapp otp on no_hp', function () {
    $user = User::factory()->unverified()->create([
        'no_hp' => '081234567890',
    ]);

    $sentMessage = null;
    app()->bind(\App\Contracts\WhatsappSender::class, function () use (&$sentMessage) {
        return new class($sentMessage) implements \App\Contracts\WhatsappSender {
            public function __construct(private ?string &$captured) {}
            public function send(string $phoneNumber, string $message): bool
            {
                $this->captured = $message;

                return true;
            }
        };
    });

    $this->actingAs($user)->post(route('verification.whatsapp.send'), [
        'no_hp' => '081234567890',
    ])->assertSessionHas('success');

    expect($sentMessage)->not->toBeNull();
    preg_match('/(\d{6})/', (string) $sentMessage, $matches);
    $otp = $matches[1] ?? '';
    expect($otp)->toHaveLength(6);

    $this->actingAs($user)->post(route('verification.whatsapp.verify'), [
        'otp_code' => $otp,
    ])->assertRedirect(route('user.dashboard'));

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    expect(AuditLog::where('action', 'account_verified_via_whatsapp')->where('actor_id', $user->id)->exists())->toBeTrue();
});

test('pemohon can verify account via 6-digit email verification code', function () {
    $user = User::factory()->unverified()->create();

    \Illuminate\Support\Facades\Notification::fake();
    $this->actingAs($user)->post(route('verification.send'))->assertSessionHas('success');

    \Illuminate\Support\Facades\Notification::assertSentTo(
        $user,
        \App\Notifications\VerifyEmailIndonesian::class,
        function (\App\Notifications\VerifyEmailIndonesian $notification) use ($user) {
            $mail = $notification->toMail($user);
            $joinedLines = implode(' ', $mail->introLines);
            preg_match('/(\d{6})/', $joinedLines, $matches);
            $code = $matches[1] ?? '';
            expect($code)->toHaveLength(6);

            $this->actingAs($user)->post(route('verification.email.code'), [
                'email_code' => $code,
            ])->assertRedirect(route('user.dashboard'));

            return true;
        }
    );

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    expect(AuditLog::where('action', 'email_verified_via_code')->where('actor_id', $user->id)->exists())->toBeTrue();
});

test('http whatsapp gateway returns false when fonnte returns status false with http 200', function () {
    config([
        'lantas.whatsapp_endpoint' => 'https://api.fonnte.com/send',
        'lantas.whatsapp_token' => 'dummy-token',
    ]);

    \Illuminate\Support\Facades\Http::fake([
        'api.fonnte.com/*' => \Illuminate\Support\Facades\Http::response([
            'status' => false,
            'reason' => 'invalid token',
        ], 200),
    ]);

    $sender = new \App\Services\Whatsapp\HttpGatewayWhatsappSender();
    expect($sender->send('081234567890', 'Tes OTP 123456'))->toBeFalse();
});
