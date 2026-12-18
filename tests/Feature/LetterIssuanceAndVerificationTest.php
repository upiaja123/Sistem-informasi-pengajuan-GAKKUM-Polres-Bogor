<?php

use App\Contracts\LetterRenderer;
use App\Models\AuditLog;
use App\Models\NomorSuratUrut;
use App\Models\Pengajuan;
use App\Models\Surat;
use App\Models\User;
use App\Services\LetterIssuanceService;
use App\Services\SignerProfileService;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('private');
});

test('first issued letter continues from 974 to 975 with correct roman month and pdf template', function () {
    $admin = actingAsVerifiedAdmin();
    $pemohon = User::factory()->create();
    $signer = createActiveSigner();
    $pengajuan = createPengajuanWithDocs($pemohon, ['status' => Pengajuan::STATUS_SIAP_TERBIT]);

    // Preview does not increment sequence
    $this->post(route('admin.surat.preview', $pengajuan), [
        'tanggal_surat' => '2026-12-09',
        'penandatangan_id' => $signer->id,
        'nama_pemilik' => $pengajuan->nama_pemilik,
        'alamat' => $pengajuan->alamat,
        'no_pol' => $pengajuan->formatted_no_pol,
        'jenis' => $pengajuan->jenis,
        'merk' => $pengajuan->merk,
        'tipe' => $pengajuan->tipe,
        'tahun' => $pengajuan->tahun,
        'warna' => $pengajuan->warna,
        'nomor_rangka' => $pengajuan->nomor_rangka,
        'nomor_mesin' => $pengajuan->nomor_mesin,
    ])->assertOk()->assertSee('B/975/XII/2026/Lantas');

    expect(NomorSuratUrut::count())->toBe(0);

    // Verify rendered HTML template contains exact official phrases and signature
    $html = view('pdf.surat-keterangan', [
        'letter' => [
            'nomor_surat' => 'B/975/XII/2026/Lantas',
            'no_pol' => 'F-2280-FKO',
            'jenis' => 'R2',
            'merk' => 'HONDA',
            'tipe' => 'VARIO 125',
            'tahun' => 2022,
            'warna' => 'HITAM',
            'nama_pemilik' => 'AHMAD WIJAYA',
            'alamat' => 'Jl. Tegar Beriman No. 1',
            'tanggal_surat' => '2026-12-09',
            'signer' => $signer->toSnapshotArray(),
        ],
        'signatureDataUri' => 'data:image/png;base64,iVBORw0KGgo=',
        'qrDataUri' => 'data:image/png;base64,iVBORw0KGgo=',
    ])->render();

    expect($html)
        ->toContain('KEPOLISIAN DAERAH JAWA BARAT')
        ->toContain('RESOR BOGOR')
        ->toContain('SATUAN LALU LINTAS')
        ->toContain('SURAT KETERANGAN')
        ->toContain('B/975/XII/2026/Lantas')
        ->toContain('TIDAK TERDAFTAR DALAM REGISTER KENDARAAN YANG TERLIBAT KECELAKAAN LALU LINTAS.')
        ->toContain('Demikian Surat Keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.')
        ->toContain($signer->nama)
        ->toContain($signer->pangkat.' NRP '.$signer->nrp);

    // Issue letter via POST
    $this->post(route('admin.surat.store', $pengajuan), [
        'tanggal_surat' => '2026-12-09',
        'penandatangan_id' => $signer->id,
        'nama_pemilik' => $pengajuan->nama_pemilik,
        'alamat' => $pengajuan->alamat,
        'no_pol' => $pengajuan->formatted_no_pol,
        'jenis' => $pengajuan->jenis,
        'merk' => $pengajuan->merk,
        'tipe' => $pengajuan->tipe,
        'tahun' => $pengajuan->tahun,
        'warna' => $pengajuan->warna,
        'nomor_rangka' => $pengajuan->nomor_rangka,
        'nomor_mesin' => $pengajuan->nomor_mesin,
    ])->assertRedirect(route('admin.pengajuan.show', $pengajuan));

    $surat = Surat::firstOrFail();
    expect($surat->nomor_surat)->toBe('B/975/XII/2026/Lantas');
    expect(strlen($surat->pdf_sha256))->toBe(64);
    Storage::disk('private')->assertExists($surat->pdf_path);
    expect($pengajuan->fresh()->status)->toBe(Pengajuan::STATUS_DITERBITKAN);
    expect(AuditLog::where('action', 'signature_image_used')->exists())->toBeTrue();

    // Pemohon can download own letter, other pemohon gets 403
    $otherPemohon = User::factory()->create();
    $this->actingAs($pemohon)->get(route('surat.download', $surat))->assertOk();
    $this->actingAs($otherPemohon)->get(route('surat.download', $surat))->assertForbidden();
});

test('failed pdf render rolls back letter sequence number', function () {
    $admin = createVerifiedAdmin();
    $pemohon = User::factory()->create();
    $signer = createActiveSigner();
    $pengajuan = createPengajuanWithDocs($pemohon, ['status' => Pengajuan::STATUS_SIAP_TERBIT]);

    app()->bind(LetterRenderer::class, fn () => new class implements LetterRenderer {
        public function render(array $letterData): string
        {
            throw new \RuntimeException('Simulated PDF render failure');
        }
    });

    $service = app(LetterIssuanceService::class);

    expect(fn () => $service->issue($pengajuan, $admin, [
        'tanggal_surat' => '2026-12-09',
    ], $signer))->toThrow(\RuntimeException::class);

    expect(Surat::count())->toBe(0);
    expect(NomorSuratUrut::count())->toBe(0);
    expect($pengajuan->fresh()->status)->toBe(Pengajuan::STATUS_SIAP_TERBIT);
});

test('signer replacement deactivates old profile while preserving old letter snapshots', function () {
    $admin = createVerifiedAdmin();
    $pemohon1 = User::factory()->create();
    $pemohon2 = User::factory()->create();

    $signer1 = createActiveSigner(['nama' => 'PEJABAT LAMA', 'nrp' => '11111111']);
    $p1 = createPengajuanWithDocs($pemohon1, ['status' => Pengajuan::STATUS_SIAP_TERBIT]);

    $service = app(LetterIssuanceService::class);
    $surat1 = $service->issue($p1, $admin, ['tanggal_surat' => '2026-12-09'], $signer1);

    // Replace signer
    $signerService = app(SignerProfileService::class);
    $signer2 = $signerService->createAndActivate($admin, [
        'nama' => 'PEJABAT BARU',
        'pangkat' => 'IPTU',
        'nrp' => '22222222',
        'jabatan_blok' => \App\Models\Penandatangan::DEFAULT_JABATAN_BLOK,
        'valid_from' => now()->toDateString(),
    ], makeFakeValidPng('ttd-baru.png'));

    expect($signer1->fresh()->is_active)->toBeFalse();
    expect($signer2->is_active)->toBeTrue();

    // Old letter still keeps old signer snapshot & hash
    expect($surat1->fresh()->penandatangan_snapshot['nama'])->toBe('PEJABAT LAMA');
    expect($surat1->fresh()->signature_image_sha256)->toBe($signer1->signature_image_sha256);

    // New letter uses new signer and sequence 976
    $p2 = createPengajuanWithDocs($pemohon2, ['status' => Pengajuan::STATUS_SIAP_TERBIT, 'no_pol' => 'F9999ABC', 'nik' => '3201012345670002']);
    $surat2 = $service->issue($p2, $admin, ['tanggal_surat' => '2027-01-05'], $signer2);

    expect($surat2->nomor_surat)->toBe('B/976/I/2027/Lantas'); // Never resets per year!
    expect($surat2->penandatangan_snapshot['nama'])->toBe('PEJABAT BARU');
});

test('public verification page exposes only allowed fields and hides sensitive data and revoke reason', function () {
    $admin = actingAsVerifiedAdmin();
    $pemohon = User::factory()->create();
    $signer = createActiveSigner();
    $pengajuan = createPengajuanWithDocs($pemohon, [
        'status' => Pengajuan::STATUS_SIAP_TERBIT,
        'nik' => '3201999988887777',
        'no_pol' => 'F2280FKO',
        'alamat' => 'Alamat Rahasia Pemohon',
    ]);

    $surat = app(LetterIssuanceService::class)->issue($pengajuan, $admin, ['tanggal_surat' => '2026-12-09'], $signer);

    // Valid state
    $resp = $this->get(route('verifikasi.show', ['qrToken' => $surat->qr_token]));
    $resp->assertOk()
        ->assertSee('VALID')
        ->assertSee($surat->nomor_surat)
        ->assertSee($surat->pdf_sha256)
        ->assertDontSee('3201999988887777')
        ->assertDontSee('F-2280-FKO')
        ->assertDontSee('Alamat Rahasia Pemohon');

    // Revoke letter
    $this->post(route('admin.surat.revoke', $surat), [
        'revoke_reason' => 'Kesalahan input data rahasia internal',
    ])->assertRedirect();

    $revokedResp = $this->get(route('verifikasi.show', ['qrToken' => $surat->qr_token]));
    $revokedResp->assertOk()
        ->assertSee('DICABUT')
        ->assertDontSee('Kesalahan input data rahasia internal');
});

test('admin can delete an issued letter and submission returns to siap terbit', function () {
    $admin = actingAsVerifiedAdmin();
    $pemohon = User::factory()->create();
    $signer = createActiveSigner();
    $pengajuan = createPengajuanWithDocs($pemohon, ['status' => Pengajuan::STATUS_SIAP_TERBIT]);

    $surat = app(LetterIssuanceService::class)->issue($pengajuan, $admin, [
        'tanggal_surat' => '2026-12-09',
    ], $signer);

    $pdfPath = $surat->pdf_path;
    Storage::disk('private')->assertExists($pdfPath);

    $this->delete(route('admin.surat.destroy', $surat))
        ->assertRedirect(route('admin.surat.index'));

    expect(Surat::find($surat->id))->toBeNull();
    expect($pengajuan->fresh()->status)->toBe(Pengajuan::STATUS_SIAP_TERBIT);
    Storage::disk('private')->assertMissing($pdfPath);
    expect(AuditLog::where('action', 'surat_deleted')->exists())->toBeTrue();

    // A pemohon cannot delete letters.
    actingAsVerifiedAdmin();
    $surat2 = app(LetterIssuanceService::class)->issue(
        createPengajuanWithDocs($pemohon, [
            'status' => Pengajuan::STATUS_SIAP_TERBIT,
            'no_pol' => 'F9999XYZ',
        ]),
        $admin,
        ['tanggal_surat' => '2026-12-09'],
        $signer
    );

    $this->actingAs($pemohon)->delete(route('admin.surat.destroy', $surat2))
        ->assertRedirect(route('user.dashboard'));
    expect(Surat::find($surat2->id))->not->toBeNull();
});

test('admin has full crud on signer profiles and cannot delete active signer', function () {
    $admin = actingAsVerifiedAdmin();
    $signer1 = createActiveSigner(['nama' => 'PEJABAT PERTAMA', 'nrp' => '10000001']);
    $signer2 = app(SignerProfileService::class)->createAndActivate($admin, [
        'nama' => 'PEJABAT KEDUA',
        'pangkat' => 'IPDA',
        'nrp' => '10000002',
        'jabatan_blok' => \App\Models\Penandatangan::DEFAULT_JABATAN_BLOK,
        'valid_from' => now()->toDateString(),
    ], makeFakeValidPng('ttd2.png'));

    // Read & Edit form
    $this->get(route('admin.penandatangan.show', $signer1))->assertOk()->assertSee('PEJABAT PERTAMA');
    $this->get(route('admin.penandatangan.edit', $signer1))->assertOk()->assertSee('PEJABAT PERTAMA');

    // Update
    $this->put(route('admin.penandatangan.update', $signer1), [
        'nama' => 'PEJABAT PERTAMA REVISI',
        'pangkat' => 'AIPTU',
        'nrp' => '10000001',
        'jabatan_blok' => \App\Models\Penandatangan::DEFAULT_JABATAN_BLOK,
        'valid_from' => now()->toDateString(),
    ])->assertRedirect(route('admin.penandatangan.index'));
    expect($signer1->fresh()->nama)->toBe('PEJABAT PERTAMA REVISI');

    // Active signer cannot be deleted
    $this->delete(route('admin.penandatangan.destroy', $signer2))->assertForbidden();

    // Activate signer1, then delete inactive signer2
    $this->post(route('admin.penandatangan.activate', $signer1))->assertRedirect(route('admin.penandatangan.index'));
    expect($signer1->fresh()->is_active)->toBeTrue();
    expect($signer2->fresh()->is_active)->toBeFalse();

    $this->delete(route('admin.penandatangan.destroy', $signer2))->assertRedirect(route('admin.penandatangan.index'));
    expect(\App\Models\Penandatangan::find($signer2->id))->toBeNull();
});
