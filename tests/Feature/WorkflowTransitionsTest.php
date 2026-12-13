<?php

use App\Models\AuditLog;
use App\Models\PemeriksaanRegister;
use App\Models\Pengajuan;
use App\Models\User;
use App\Services\PengajuanWorkflowService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    Storage::fake('private');
});

test('workflow service enforces valid transitions and records audit log', function () {
    $pemohon = User::factory()->create();
    $admin = createVerifiedAdmin();
    $workflow = app(PengajuanWorkflowService::class);

    $pengajuan = createPengajuanWithDocs($pemohon);

    // diajukan -> perbaikan_berkas (admin, reason required)
    $workflow->requestRevision($pengajuan, $admin, 'Foto KTP buram');
    expect($pengajuan->fresh()->status)->toBe(Pengajuan::STATUS_PERBAIKAN_BERKAS);

    // perbaikan_berkas -> diajukan (pemohon resubmit)
    $workflow->resubmit($pengajuan->fresh(), $pemohon);
    expect($pengajuan->fresh()->status)->toBe(Pengajuan::STATUS_DIAJUKAN);

    // diajukan -> dalam_verifikasi (admin)
    $workflow->markInVerification($pengajuan->fresh(), $admin);
    expect($pengajuan->fresh()->status)->toBe(Pengajuan::STATUS_DALAM_VERIFIKASI);

    // dalam_verifikasi -> siap_terbit (register tidak_terdaftar)
    $workflow->recordRegisterCheck($pengajuan->fresh(), $admin, [
        'hasil' => PemeriksaanRegister::HASIL_TIDAK_TERDAFTAR,
        'sistem_diperiksa' => 'IRSMS',
        'tanggal_pemeriksaan' => now()->toDateString(),
        'catatan' => 'Bersih',
    ], makeFakeValidPdf('bukti.pdf'));

    expect($pengajuan->fresh()->status)->toBe(Pengajuan::STATUS_SIAP_TERBIT);
    expect(AuditLog::where('action', 'workflow_request_revision')->exists())->toBeTrue();
    expect(AuditLog::where('action', 'workflow_resubmit')->exists())->toBeTrue();
    expect(AuditLog::where('action', 'workflow_start_verification')->exists())->toBeTrue();
    expect(AuditLog::where('action', 'workflow_register_tidak_terdaftar')->exists())->toBeTrue();
});

test('workflow rejects invalid transitions and unauthorized actors', function () {
    $pemohon = User::factory()->create();
    $admin = createVerifiedAdmin();
    $workflow = app(PengajuanWorkflowService::class);

    $pengajuan = createPengajuanWithDocs($pemohon);

    // Pemohon cannot start verification (403)
    expect(fn () => $workflow->markInVerification($pengajuan, $pemohon))
        ->toThrow(AuthorizationException::class);

    // Cannot record register check while still diajukan (422)
    expect(fn () => $workflow->recordRegisterCheck($pengajuan, $admin, [
        'hasil' => PemeriksaanRegister::HASIL_TIDAK_TERDAFTAR,
        'sistem_diperiksa' => 'IRSMS',
        'tanggal_pemeriksaan' => now()->toDateString(),
    ]))->toThrow(ValidationException::class);

    // HTTP endpoint returns 422 on disallowed transition
    actingAsVerifiedAdmin($admin);
    $this->postJson(route('admin.pengajuan.register-check', $pengajuan), [
        'hasil' => 'tidak_terdaftar',
        'sistem_diperiksa' => 'IRSMS',
        'tanggal_pemeriksaan' => now()->toDateString(),
    ])->assertStatus(422);
});
