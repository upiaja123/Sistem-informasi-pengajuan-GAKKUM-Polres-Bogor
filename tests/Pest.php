<?php

use App\Models\Penandatangan;
use App\Models\Pengajuan;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

pest()->extend(Tests\TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

function createVerifiedAdmin(array $overrides = []): User
{
    $totp = app(TotpService::class);
    $secret = $totp->generateSecret();

    $admin = User::factory()->admin()->create(array_merge([
        'two_factor_secret' => $secret,
        'two_factor_confirmed_at' => now(),
    ], $overrides));

    return $admin;
}

function actingAsVerifiedAdmin(?User $admin = null): User
{
    $admin ??= createVerifiedAdmin();

    test()->actingAs($admin)->withSession([
        '2fa_verified' => true,
        'admin_last_activity' => now()->timestamp,
    ]);

    return $admin;
}

function makeFakeValidPdf(string $name = 'dokumen.pdf'): UploadedFile
{
    $content = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF";

    return UploadedFile::fake()->createWithContent($name, $content);
}

function makeFakeValidPng(string $name = 'gambar.png'): UploadedFile
{
    // Valid 1x1 PNG binary
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

    return UploadedFile::fake()->createWithContent($name, $png);
}

function createActiveSigner(array $overrides = []): Penandatangan
{
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    $path = 'signatures/test-signer-'.uniqid().'.png';
    Storage::disk('private')->put($path, $png);

    return Penandatangan::create(array_merge([
        'nama' => 'BUDI SANTOSO, S.H.',
        'pangkat' => 'AIPTU',
        'nrp' => '80010123',
        'jabatan_blok' => Penandatangan::DEFAULT_JABATAN_BLOK,
        'signature_image_path' => $path,
        'signature_image_sha256' => hash('sha256', $png),
        'valid_from' => now()->subDay()->toDateString(),
        'valid_to' => null,
        'is_active' => true,
        'active_guard' => 1,
    ], $overrides));
}

function createPengajuanWithDocs(User $pemohon, array $overrides = []): Pengajuan
{
    $nik = (string) ($overrides['nik'] ?? '3201012345670001');
    $noPol = Pengajuan::normalizePlate((string) ($overrides['no_pol'] ?? 'F-2280-FKO'));

    $pengajuan = Pengajuan::create(array_merge([
        'nomor_pengajuan' => 'REG-'.uniqid(),
        'user_id' => $pemohon->id,
        'nama_pemilik' => 'AHMAD WIJAYA',
        'nik' => $nik,
        'nik_hash' => Pengajuan::hashNik($nik),
        'alamat' => 'Jl. Tegar Beriman No. 1, Cibinong, Kab. Bogor',
        'no_hp' => '081234567890',
        'email' => $pemohon->email,
        'no_pol' => $noPol,
        'jenis' => 'R2',
        'merk' => 'HONDA',
        'tipe' => 'VARIO 125',
        'tahun' => 2022,
        'warna' => 'HITAM',
        'nomor_rangka' => 'MH1JF8119MK'.random_int(100000, 999999),
        'nomor_mesin' => 'JF81E'.random_int(1000000, 9999999),
        'nomor_bpkb' => 'M-1234567',
        'status' => Pengajuan::STATUS_DIAJUKAN,
    ], $overrides, ['no_pol' => $noPol, 'nik_hash' => Pengajuan::hashNik($nik)]));

    foreach (\App\Models\Berkas::REQUIRED_TYPES as $type) {
        $path = "pengajuan/{$pengajuan->id}/{$type}.pdf";
        Storage::disk('private')->put($path, "%PDF-1.4\n%%EOF");
        \App\Models\Berkas::create([
            'pengajuan_id' => $pengajuan->id,
            'jenis' => $type,
            'path' => $path,
            'original_name' => "{$type}.pdf",
            'mime_type' => 'application/pdf',
            'sha256' => hash('sha256', "%PDF-1.4\n%%EOF"),
            'size' => 15,
            'uploaded_at' => now(),
        ]);
    }

    return $pengajuan;
}
