<?php

use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('private');
});

test('public home page displays official branding, 5-step flow, 4 document requirements, and no emojis', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('SATLANTAS POLRES BOGOR')
        ->assertSee('images/logo/polri.png')
        ->assertSee('Alur Pengajuan Layanan')
        ->assertSee('Persyaratan Dokumen Wajib')
        ->assertSee('Ajukan Permohonan')
        ->assertSee('Masuk');

    expect($response->getContent())->not->toMatch('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u');
});

test('style guide is only available in local environment', function () {
    // In testing environment, should return 404
    $this->get('/style-guide')->assertNotFound();
});

test('pemohon can render dashboard, wizard form, detail timeline, issued letters, and profile pages', function () {
    $pemohon = User::factory()->create();
    $pengajuan = createPengajuanWithDocs($pemohon);

    $this->actingAs($pemohon)->get(route('user.dashboard'))
        ->assertOk()
        ->assertSee('Portal Pemohon')
        ->assertSee('Ajukan Permohonan Baru');

    $this->actingAs($pemohon)->get(route('user.pengajuan.create'))
        ->assertOk()
        ->assertSee('Langkah 1: Data Pemilik Kendaraan')
        ->assertSee('Langkah 2: Data Kendaraan')
        ->assertSee('Langkah 3: Unggah 4 Dokumen Wajib')
        ->assertSee('Langkah 4: Tinjau Data dan Kirim');

    $this->actingAs($pemohon)->get(route('user.pengajuan.show', $pengajuan))
        ->assertOk()
        ->assertSee('Riwayat Status Pengajuan')
        ->assertSee($pengajuan->formatted_no_pol);

    $this->actingAs($pemohon)->get(route('user.surat.index'))
        ->assertOk()
        ->assertSee('Daftar Surat Terbit');

    $this->actingAs($pemohon)->get(route('user.profile.edit'))
        ->assertOk()
        ->assertSee('Profil dan Keamanan Akun');
});

test('admin can render dashboard, pengajuan tabs, surat split preview, surat list, signers, users, audit log, and security pages', function () {
    actingAsVerifiedAdmin();
    $pemohon = User::factory()->create();
    $signer = createActiveSigner();
    $pengajuan = createPengajuanWithDocs($pemohon, ['status' => Pengajuan::STATUS_SIAP_TERBIT]);

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Dashboard Unit Gakkum')
        ->assertSee('Siap Terbit');

    $this->get(route('admin.pengajuan.index', ['q' => 'F2280']))
        ->assertOk()
        ->assertSee($pengajuan->formatted_no_pol);

    $this->get(route('admin.pengajuan.show', $pengajuan))
        ->assertOk()
        ->assertSee('Data Pemilik & Kendaraan')
        ->assertSee('Pemeriksaan Register')
        ->assertSee($pengajuan->masked_nik);

    $this->get(route('admin.surat.create', $pengajuan))
        ->assertOk()
        ->assertSee('Formulir Data Surat')
        ->assertSee('Pratinjau Dokumen Resmi')
        ->assertSee('B/975/');

    $this->get(route('admin.surat.index'))->assertOk()->assertSee('Daftar Surat Keterangan Terbit');
    $this->get(route('admin.penandatangan.index'))->assertOk()->assertSee($signer->nama);
    $this->get(route('admin.users.index'))->assertOk()->assertSee('Kelola Akun Pemohon');
    $this->get(route('admin.audit-log.index'))->assertOk()->assertSee('Audit Log Sistem');
    $this->get(route('admin.security.index'))->assertOk()->assertSee('Daftar Sesi Aktif');
});

test('no blade view files contain emoji characters', function () {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(resource_path('views'))
    );

    foreach ($files as $file) {
        if ($file->isFile() && str_ends_with($file->getFilename(), '.blade.php')) {
            $content = file_get_contents($file->getPathname());
            expect($content)->not->toMatch('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u');
        }
    }
});
