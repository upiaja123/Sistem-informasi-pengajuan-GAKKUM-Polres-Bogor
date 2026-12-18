<?php

use App\Http\Controllers\Admin\AdminAccountController as AdminAccountController;
use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PenandatanganController as AdminPenandatanganController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\SecurityController as AdminSecurityController;
use App\Http\Controllers\Admin\SuratIssuanceController as AdminSuratIssuanceController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\PublicVerificationController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\PengajuanController as UserPengajuanController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\SuratController as UserSuratController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/style-guide', function () {
    abort_unless(app()->isLocal(), 404);

    return view('style-guide');
})->name('style-guide');

// Guest / Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,1');

    Route::get('/forgot-password', [PasswordResetController::class, 'createForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'storeForgot'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'createReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'storeReset'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

// Authenticated session & security routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        $user = request()->user();

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
    })->name('dashboard');

    // Email verification
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/code', fn () => redirect()->route('verification.notice'));
    Route::post('/email/verify/code', [EmailVerificationController::class, 'verifyEmailCode'])
        ->middleware('throttle:10,1')
        ->name('verification.email.code');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    Route::post('/email/verify/whatsapp-send', [EmailVerificationController::class, 'sendWhatsappOtp'])
        ->middleware('throttle:6,1')
        ->name('verification.whatsapp.send');
    Route::post('/email/verify/whatsapp-check', [EmailVerificationController::class, 'verifyWhatsappOtp'])
        ->middleware('throttle:10,1')
        ->name('verification.whatsapp.verify');

    // Two-Factor Authentication (TOTP)
    Route::get('/2fa/setup', [TwoFactorController::class, 'showSetup'])->name('2fa.setup');
    Route::post('/2fa/setup', [TwoFactorController::class, 'storeSetup'])->middleware('throttle:10,1')->name('2fa.setup.store');
    Route::get('/2fa/challenge', [TwoFactorController::class, 'showChallenge'])->name('2fa.challenge');
    Route::post('/2fa/challenge', [TwoFactorController::class, 'verifyChallenge'])->middleware('throttle:10,1')->name('2fa.challenge.verify');
    Route::post('/2fa/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');

    Route::get('/berkas/{berkas}/download', [BerkasController::class, 'download'])->name('berkas.download');
    Route::get('/surat/{surat}/download', [SuratController::class, 'download'])->name('surat.download');
});

// Public verification endpoint (QR code target)
Route::get('/verifikasi/{qrToken}', [PublicVerificationController::class, 'show'])
    ->middleware('throttle:60,1')
    ->name('verifikasi.show');

// Area Pemohon
Route::middleware(['auth', 'active', 'verified', '2fa', 'role:pemohon'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/', fn () => redirect()->route('user.dashboard'));

    Route::get('/pengajuan', [UserPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/create', [UserPengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [UserPengajuanController::class, 'store'])->middleware('throttle:20,1')->name('pengajuan.store');
    Route::get('/pengajuan/{pengajuan}', [UserPengajuanController::class, 'show'])->name('pengajuan.show');
    Route::get('/pengajuan/{pengajuan}/edit', [UserPengajuanController::class, 'edit'])->name('pengajuan.edit');
    Route::put('/pengajuan/{pengajuan}', [UserPengajuanController::class, 'update'])->middleware('throttle:20,1')->name('pengajuan.update');
    Route::post('/pengajuan/{pengajuan}/upload-berkas', [UserPengajuanController::class, 'uploadBerkas'])->middleware('throttle:20,1')->name('pengajuan.upload-berkas');

    Route::get('/surat', [UserSuratController::class, 'index'])->name('surat.index');
    Route::get('/profil', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [UserProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [UserProfileController::class, 'updatePassword'])->name('profile.password');

    // Catch copied/outdated deep links and return pemohon safely to their dashboard.
    Route::get('/{any}', function () {
        return redirect()->route('user.dashboard')
            ->with('error', 'Halaman yang Anda buka tidak tersedia. Anda diarahkan ke dashboard akun Anda.');
    })->where('any', '.*')->name('fallback');
});

// Area Admin
Route::middleware(['auth', 'active', '2fa', 'admin.idle', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/rekap/cetak', [AdminDashboardController::class, 'cetakReport'])->name('rekap.cetak');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/deactivate', [AdminUserController::class, 'deactivate'])->name('users.deactivate');
    Route::post('/users/{user}/activate', [AdminUserController::class, 'activate'])->name('users.activate');
    Route::post('/users/{user}/unlock', [AdminUserController::class, 'unlock'])->name('users.unlock');

    // Admin account management (separated from pemohon)
    Route::get('/admins', [AdminAccountController::class, 'index'])->name('admins.index');
    Route::get('/admins/create', [AdminAccountController::class, 'create'])->name('admins.create');
    Route::post('/admins', [AdminAccountController::class, 'store'])->name('admins.store');
    Route::get('/admins/{adminAccount}', [AdminAccountController::class, 'show'])->name('admins.show');
    Route::get('/admins/{adminAccount}/edit', [AdminAccountController::class, 'edit'])->name('admins.edit');
    Route::put('/admins/{adminAccount}', [AdminAccountController::class, 'update'])->name('admins.update');
    Route::delete('/admins/{adminAccount}', [AdminAccountController::class, 'destroy'])->name('admins.destroy');
    Route::post('/admins/{adminAccount}/deactivate', [AdminAccountController::class, 'deactivate'])->name('admins.deactivate');
    Route::post('/admins/{adminAccount}/activate', [AdminAccountController::class, 'activate'])->name('admins.activate');
    Route::post('/admins/{adminAccount}/unlock', [AdminAccountController::class, 'unlock'])->name('admins.unlock');

    Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{pengajuan}', [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
    Route::post('/pengajuan/{pengajuan}/request-revision', [AdminPengajuanController::class, 'requestRevision'])->name('pengajuan.request-revision');
    Route::post('/pengajuan/{pengajuan}/start-verification', [AdminPengajuanController::class, 'startVerification'])->name('pengajuan.start-verification');
    Route::post('/pengajuan/{pengajuan}/register-check', [AdminPengajuanController::class, 'storeRegisterCheck'])->name('pengajuan.register-check');
    Route::get('/register-evidence/{pemeriksaanRegister}/download', [AdminPengajuanController::class, 'downloadRegisterEvidence'])->name('register-evidence.download');

    Route::get('/surat', [AdminSuratIssuanceController::class, 'index'])->name('surat.index');
    Route::get('/pengajuan/{pengajuan}/surat/create', [AdminSuratIssuanceController::class, 'create'])->name('surat.create');
    Route::post('/pengajuan/{pengajuan}/surat/preview', [AdminSuratIssuanceController::class, 'preview'])->name('surat.preview');
    Route::post('/pengajuan/{pengajuan}/surat', [AdminSuratIssuanceController::class, 'store'])->name('surat.store');
    Route::post('/surat/{surat}/revoke', [AdminSuratIssuanceController::class, 'revoke'])->name('surat.revoke');
    Route::delete('/surat/{surat}', [AdminSuratIssuanceController::class, 'destroy'])->name('surat.destroy');

    Route::get('/penandatangan', [AdminPenandatanganController::class, 'index'])->name('penandatangan.index');
    Route::get('/penandatangan/create', [AdminPenandatanganController::class, 'create'])->name('penandatangan.create');
    Route::post('/penandatangan', [AdminPenandatanganController::class, 'store'])->name('penandatangan.store');
    Route::get('/penandatangan/{penandatangan}', [AdminPenandatanganController::class, 'show'])->name('penandatangan.show');
    Route::get('/penandatangan/{penandatangan}/edit', [AdminPenandatanganController::class, 'edit'])->name('penandatangan.edit');
    Route::put('/penandatangan/{penandatangan}', [AdminPenandatanganController::class, 'update'])->name('penandatangan.update');
    Route::post('/penandatangan/{penandatangan}/activate', [AdminPenandatanganController::class, 'activate'])->name('penandatangan.activate');
    Route::delete('/penandatangan/{penandatangan}', [AdminPenandatanganController::class, 'destroy'])->name('penandatangan.destroy');
    Route::get('/penandatangan/{penandatangan}/signature', [AdminPenandatanganController::class, 'showSignature'])->name('penandatangan.signature');

    Route::get('/audit-log', [AdminAuditLogController::class, 'index'])->name('audit-log.index');
    Route::get('/keamanan', [AdminSecurityController::class, 'index'])->name('security.index');
    Route::put('/keamanan/password', [AdminSecurityController::class, 'updatePassword'])->name('security.password');
    Route::post('/keamanan/revoke-sessions', [AdminSecurityController::class, 'revokeOtherSessions'])->name('security.revoke-sessions');

    // Real-time pending submission check
    Route::get('/notifications/check', function () {
        $countStnk = \App\Models\Pengajuan::where('status', \App\Models\Pengajuan::STATUS_DIAJUKAN)->count();

        $items = [];
        foreach (\App\Models\Pengajuan::with('user')->where('status', \App\Models\Pengajuan::STATUS_DIAJUKAN)->latest()->take(5)->get() as $item) {
            $items[] = [
                'type' => 'stnk',
                'title' => $item->jenis.' / '.$item->merk.' '.$item->tipe,
                'plat' => $item->formatted_no_pol,
                'user' => $item->nama_pemilik,
                'time' => $item->created_at->diffForHumans(),
                'url' => route('admin.pengajuan.show', $item),
            ];
        }

        return response()->json([
            'total' => $countStnk,
            'count_stnk' => $countStnk,
            'items' => $items,
        ]);
    })->name('notifications.check');

    // Catch copied/outdated deep links and return admin safely to the admin dashboard.
    Route::get('/{any}', function () {
        return redirect()->route('admin.dashboard')
            ->with('error', 'Halaman yang Anda buka tidak tersedia. Anda diarahkan ke dashboard admin.');
    })->where('any', '.*')->name('fallback');
});
