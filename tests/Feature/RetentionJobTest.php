<?php

use App\Jobs\PurgeExpiredApplicantDocumentsJob;
use App\Models\AuditLog;
use App\Models\Pengajuan;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\LetterIssuanceService;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('private');
});

test('retention job purges applicant berkas after 365 days while preserving surat pdf and audit log', function () {
    $admin = createVerifiedAdmin();
    $pemohon = User::factory()->create();
    $signer = createActiveSigner();

    $pengajuan = createPengajuanWithDocs($pemohon, ['status' => Pengajuan::STATUS_SIAP_TERBIT]);
    $surat = app(LetterIssuanceService::class)->issue($pengajuan, $admin, ['tanggal_surat' => '2025-01-01'], $signer);

    // Backdate tanggal_terbit to 366 days ago
    $surat->tanggal_terbit = now()->subDays(366);
    $surat->save();

    $berkasPaths = $pengajuan->berkas->pluck('path')->all();
    foreach ($berkasPaths as $path) {
        Storage::disk('private')->assertExists($path);
    }
    Storage::disk('private')->assertExists($surat->pdf_path);

    // Run retention job
    (new PurgeExpiredApplicantDocumentsJob())->handle(app(AuditLogger::class));

    // Applicant documents deleted from private disk & marked deleted_at
    foreach ($pengajuan->berkas()->get() as $berkas) {
        expect($berkas->deleted_at)->not->toBeNull();
        Storage::disk('private')->assertMissing($berkas->path);
    }

    // Letter PDF, Surat record, and AuditLog remain intact
    Storage::disk('private')->assertExists($surat->pdf_path);
    expect($surat->fresh())->not->toBeNull();
    expect(AuditLog::where('action', 'berkas_purged_by_retention')->count())->toBe(4);
});
