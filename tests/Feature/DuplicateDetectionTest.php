<?php

use App\Models\AuditLog;
use App\Models\Pengajuan;
use App\Models\Surat;
use App\Models\User;
use App\Services\LetterIssuanceService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    Storage::fake('private');
});

test('duplicate detection warns and blocks issuance until admin confirms with reason', function () {
    $admin = createVerifiedAdmin();
    $pemohon = User::factory()->create();
    $signer = createActiveSigner();

    // Existing active submission with same plate
    createPengajuanWithDocs($pemohon, [
        'no_pol' => 'F2280FKO',
        'nomor_rangka' => 'RANGKA001',
        'nomor_mesin' => 'MESIN001',
        'status' => Pengajuan::STATUS_DITERBITKAN,
    ]);

    // Second submission with matching plate -> ready to issue
    $p2 = createPengajuanWithDocs($pemohon, [
        'no_pol' => 'F2280FKO',
        'nomor_rangka' => 'RANGKA002',
        'nomor_mesin' => 'MESIN002',
        'status' => Pengajuan::STATUS_SIAP_TERBIT,
    ]);

    $service = app(LetterIssuanceService::class);

    // Blocked without confirmation + reason
    expect(fn () => $service->issue($p2, $admin, [
        'tanggal_surat' => '2026-12-09',
    ], $signer))->toThrow(ValidationException::class);

    expect(Surat::count())->toBe(0);

    // Succeeds when confirmed with reason and writes audit_log
    $surat = $service->issue($p2, $admin, [
        'tanggal_surat' => '2026-12-09',
        'duplicate_confirmed' => true,
        'duplicate_reason' => 'Surat sebelumnya hilang kembali, pemohon sudah melampirkan tilang baru.',
    ], $signer);

    expect($surat->nomor_surat)->toBe('B/975/XII/2026/Lantas');
    expect(AuditLog::where('action', 'duplicate_warnings_confirmed')->exists())->toBeTrue();
});
