<?php

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('private');
});

test('guest cannot access pemohon or admin routes', function () {
    $this->get('/user/dashboard')->assertRedirect('/login');
    $this->get('/user/pengajuan')->assertRedirect('/login');
    $this->get('/admin/dashboard')->assertRedirect('/login');
    $this->get('/admin/pengajuan')->assertRedirect('/login');
    $this->get('/admin/users')->assertRedirect('/login');
    $this->get('/admin/penandatangan')->assertRedirect('/login');
    $this->get('/admin/audit-log')->assertRedirect('/login');
});

test('pemohon cannot access any admin route', function () {
    $pemohon = User::factory()->create();

    $this->actingAs($pemohon)->get('/admin/dashboard')->assertForbidden();
    $this->actingAs($pemohon)->get('/admin/pengajuan')->assertForbidden();
    $this->actingAs($pemohon)->get('/admin/users')->assertForbidden();
    $this->actingAs($pemohon)->get('/admin/penandatangan')->assertForbidden();
    $this->actingAs($pemohon)->get('/admin/audit-log')->assertForbidden();
    $this->actingAs($pemohon)->post('/admin/users')->assertForbidden();
});

test('admin cannot access pemohon-only submission routes', function () {
    actingAsVerifiedAdmin();

    $this->get('/user/dashboard')->assertForbidden();
    $this->get('/user/pengajuan')->assertForbidden();
    $this->get('/user/pengajuan/create')->assertForbidden();
});

test('pemohon cannot access or guess urls belonging to another pemohon', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    $pengajuan = createPengajuanWithDocs($owner);
    $berkas = $pengajuan->berkas()->first();

    $this->actingAs($other)->get(route('user.pengajuan.show', $pengajuan))->assertForbidden();
    $this->actingAs($other)->get(route('user.pengajuan.edit', $pengajuan))->assertForbidden();
    $this->actingAs($other)->put(route('user.pengajuan.update', $pengajuan), [])->assertForbidden();
    $this->actingAs($other)->get(route('berkas.download', $berkas))->assertForbidden();
});

test('registration ignores role field in input and always creates pemohon', function () {
    Http::fake(['api.pwnedpasswords.com/*' => Http::response('', 200)]);

    $response = $this->post('/register', [
        'name' => 'Warga Baru',
        'email' => 'warga.baru@example.test',
        'no_hp' => '081234567890',
        'password' => 'KuatSekali!2026#Bogor',
        'password_confirmation' => 'KuatSekali!2026#Bogor',
        'role' => 'admin',
        'consent' => '1',
    ]);

    $response->assertRedirect(route('verification.notice'));

    $user = User::where('email', 'warga.baru@example.test')->firstOrFail();
    expect($user->role)->toBe(User::ROLE_PEMOHON);
    expect($user->isAdmin())->toBeFalse();
    expect($user->consent_at)->not->toBeNull();
});

test('admin cannot deactivate self or last active admin', function () {
    $admin = actingAsVerifiedAdmin();

    // Self-deactivation blocked
    $this->post(route('admin.users.deactivate', $admin))->assertForbidden();
    expect($admin->fresh()->is_active)->toBeTrue();

    // Second admin trying to deactivate when only 1 active admin exists vs 2 active admins
    $admin2 = createVerifiedAdmin();
    actingAsVerifiedAdmin($admin);
    $this->post(route('admin.users.deactivate', $admin2))->assertRedirect();
    expect($admin2->fresh()->is_active)->toBeFalse();

    // Now $admin is the last active admin; $admin2 (if reactivated) or $admin cannot leave 0 active admins
    actingAsVerifiedAdmin($admin);
    $this->post(route('admin.users.deactivate', $admin))->assertForbidden();
});

test('security headers are present on web responses', function () {
    $response = $this->get('/login');

    $response->assertHeader('X-Frame-Options', 'DENY');
    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    expect($response->headers->get('Content-Security-Policy'))->toContain("frame-ancestors 'none'");
});

test('admin has full rbac crud on pemohon accounts and cannot edit or delete admin accounts', function () {
    Http::fake(['api.pwnedpasswords.com/*' => Http::response('', 200)]);

    $admin = actingAsVerifiedAdmin();
    $otherAdmin = createVerifiedAdmin();

    // Create
    $this->post(route('admin.users.store'), [
        'name' => 'Pemohon Satu',
        'email' => 'pemohon1@example.test',
        'no_hp' => '081234567890',
        'password' => 'SandiKuat!2026#Bogor',
        'password_confirmation' => 'SandiKuat!2026#Bogor',
    ])->assertRedirect(route('admin.users.index'));

    $pemohon = User::where('email', 'pemohon1@example.test')->firstOrFail();

    // Read
    $this->get(route('admin.users.show', $pemohon))
        ->assertOk()
        ->assertSee('Pemohon Satu');

    // Update
    $this->get(route('admin.users.edit', $pemohon))->assertOk();
    $this->put(route('admin.users.update', $pemohon), [
        'name' => 'Pemohon Diubah',
        'email' => 'pemohon1@example.test',
        'no_hp' => '081299998888',
    ])->assertRedirect(route('admin.users.show', $pemohon));
    expect($pemohon->fresh()->name)->toBe('Pemohon Diubah');

    // Admin cannot edit or delete another admin account (RBAC 403)
    $this->get(route('admin.users.edit', $otherAdmin))->assertForbidden();
    $this->put(route('admin.users.update', $otherAdmin), ['name' => 'Hack', 'email' => $otherAdmin->email])->assertForbidden();
    $this->delete(route('admin.users.destroy', $otherAdmin))->assertForbidden();

    // Pemohon cannot access any user CRUD routes (RBAC 403)
    $this->actingAs($pemohon)->get(route('admin.users.show', $pemohon))->assertForbidden();
    $this->actingAs($pemohon)->get(route('admin.users.edit', $pemohon))->assertForbidden();
    $this->actingAs($pemohon)->delete(route('admin.users.destroy', $pemohon))->assertForbidden();

    // Delete pemohon without submissions succeeds
    actingAsVerifiedAdmin($admin);
    $this->delete(route('admin.users.destroy', $pemohon))->assertRedirect(route('admin.users.index'));
    expect(User::find($pemohon->id))->toBeNull();

    // Delete pemohon that already has pengajuan and issued surat also succeeds
    $pemohonWithSurat = User::factory()->create(['email' => 'pemohon.surat@example.test']);
    $signer = createActiveSigner();
    $pengajuan = createPengajuanWithDocs($pemohonWithSurat, ['status' => \App\Models\Pengajuan::STATUS_SIAP_TERBIT]);
    $surat = app(\App\Services\LetterIssuanceService::class)->issue($pengajuan, $admin, ['tanggal_surat' => '2026-12-09'], $signer);

    $this->delete(route('admin.users.destroy', $pemohonWithSurat))->assertRedirect(route('admin.users.index'));
    expect(User::find($pemohonWithSurat->id))->toBeNull();
    expect(\App\Models\Pengajuan::find($pengajuan->id))->toBeNull();
    expect(\App\Models\Surat::find($surat->id))->toBeNull();
    expect(\App\Models\AuditLog::where('action', 'pemohon_deleted_by_admin')->exists())->toBeTrue();
});

test('pemohon and admin account management pages are separated with rbac enforcement', function () {
    Http::fake(['api.pwnedpasswords.com/*' => Http::response('', 200)]);

    $admin = actingAsVerifiedAdmin(createVerifiedAdmin(['name' => 'Admin Utama']));
    $otherAdmin = createVerifiedAdmin(['name' => 'Admin Kedua Terpisah', 'email' => 'admin.terpisah@example.test']);
    $pemohon = User::factory()->create(['name' => 'Pemohon Terpisah', 'email' => 'pemohon.terpisah@example.test']);

    // Pemohon index does not list admin accounts; Admin index does not list pemohon accounts
    $this->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee('pemohon.terpisah@example.test')
        ->assertDontSee('admin.terpisah@example.test');

    $this->get(route('admin.admins.index'))
        ->assertOk()
        ->assertSee('admin.terpisah@example.test')
        ->assertDontSee('pemohon.terpisah@example.test');

    // Create, read, update, deactivate/activate, and delete another admin via admin.admins.*
    $this->post(route('admin.admins.store'), [
        'name' => 'Admin Kedua',
        'email' => 'admin2@example.test',
        'no_hp' => '081234560000',
        'password' => 'SandiAdmin!2026#Bogor',
        'password_confirmation' => 'SandiAdmin!2026#Bogor',
    ])->assertRedirect(route('admin.admins.index'));

    $admin2 = User::where('email', 'admin2@example.test')->firstOrFail();
    expect($admin2->isAdmin())->toBeTrue();

    $this->get(route('admin.admins.show', $admin2))->assertOk()->assertSee('Admin Kedua');
    $this->put(route('admin.admins.update', $admin2), [
        'name' => 'Admin Kedua Revisi',
        'email' => 'admin2@example.test',
        'no_hp' => '081234569999',
    ])->assertRedirect(route('admin.admins.show', $admin2));
    expect($admin2->fresh()->name)->toBe('Admin Kedua Revisi');

    // Cannot delete self
    $this->delete(route('admin.admins.destroy', $admin))->assertForbidden();

    // Delete other admin succeeds
    $this->delete(route('admin.admins.destroy', $admin2))->assertRedirect(route('admin.admins.index'));
    expect(User::find($admin2->id))->toBeNull();

    // Pemohon cannot access admin.admins.*
    $this->actingAs($pemohon)->get(route('admin.admins.index'))->assertForbidden();
    $this->actingAs($pemohon)->post(route('admin.admins.store'), [])->assertForbidden();
});
