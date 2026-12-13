<?php

use App\Models\Berkas;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('private');
});

test('pengajuan encrypts nik in database, masks nik in listing, and normalizes plate number', function () {
    $pemohon = User::factory()->create();
    $plainNik = '3201012345679876';

    $response = $this->actingAs($pemohon)->post(route('user.pengajuan.store'), [
        'nama_pemilik' => 'Siti Aminah',
        'nik' => $plainNik,
        'alamat' => 'Jl. Raya Bogor KM 40',
        'no_hp' => '081299988877',
        'email' => $pemohon->email,
        'no_pol' => 'f 2280-fko',
        'jenis' => 'R2',
        'merk' => 'Honda',
        'tipe' => 'Beat',
        'tahun' => 2023,
        'warna' => 'Merah',
        'nomor_rangka' => 'MH1JF8119MK999888',
        'nomor_mesin' => 'JF81E9998887',
        'consent' => '1',
        Berkas::TYPE_TILANG => makeFakeValidPdf('tilang.pdf'),
        Berkas::TYPE_BPKB => makeFakeValidPng('bpkb.png'),
        Berkas::TYPE_KTP => makeFakeValidPng('ktp.png'),
        Berkas::TYPE_KK => makeFakeValidPdf('kk.pdf'),
    ]);

    $pengajuan = Pengajuan::firstOrFail();
    $response->assertRedirect(route('user.pengajuan.show', $pengajuan));

    // Normalized in DB, formatted when displayed
    expect($pengajuan->no_pol)->toBe('F2280FKO');
    expect($pengajuan->formatted_no_pol)->toBe('F-2280-FKO');

    // NIK is encrypted at rest in raw DB row
    $rawRow = DB::table('pengajuan')->where('id', $pengajuan->id)->first();
    expect($rawRow->nik)->not->toBe($plainNik);
    expect($pengajuan->nik)->toBe($plainNik);
    expect($pengajuan->masked_nik)->toBe('************9876');

    // Index page shows masked NIK, never plain NIK
    $indexResp = $this->actingAs($pemohon)->get(route('user.pengajuan.index'));
    $indexResp->assertOk();
    $indexResp->assertSee('************9876');
    $indexResp->assertDontSee($plainNik);

    // Stored on private disk, never public
    foreach ($pengajuan->berkas as $b) {
        Storage::disk('private')->assertExists($b->path);
    }
});

test('upload rejects fake mime type, oversized file, and dangerous filename', function () {
    $pemohon = User::factory()->create();
    $pengajuan = createPengajuanWithDocs($pemohon);

    // 1. Fake MIME type (PHP/text payload disguised as .jpg)
    $fakeImage = UploadedFile::fake()->createWithContent('shell.jpg', '<?php echo "not-an-image"; ?>');
    $this->actingAs($pemohon)->post(route('user.pengajuan.upload-berkas', $pengajuan), [
        'jenis' => Berkas::TYPE_KTP,
        'berkas' => $fakeImage,
    ])->assertSessionHasErrors(Berkas::TYPE_KTP);

    // 2. Dangerous double extension filename
    $doubleExt = makeFakeValidPdf('payload.php.pdf');
    $this->actingAs($pemohon)->post(route('user.pengajuan.upload-berkas', $pengajuan), [
        'jenis' => Berkas::TYPE_KTP,
        'berkas' => $doubleExt,
    ])->assertSessionHasErrors(Berkas::TYPE_KTP);

    // 3. Oversized file (> 5 MB)
    $oversized = UploadedFile::fake()->create('huge.pdf', 6000, 'application/pdf');
    $this->actingAs($pemohon)->post(route('user.pengajuan.upload-berkas', $pengajuan), [
        'jenis' => Berkas::TYPE_KTP,
        'berkas' => $oversized,
    ])->assertSessionHasErrors('berkas');
});
