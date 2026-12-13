<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UserManagementService
{
    public function __construct(
        private readonly AuditLogger $auditLogger
    ) {}

    /**
     * Create a pemohon account on behalf of an applicant by an admin.
     *
     * @param  array{name: string, email: string, no_hp?: ?string, password: string}  $data
     */
    public function createPemohon(User $admin, array $data): User
    {
        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'password' => Hash::make($data['password']),
            'consent_at' => now(),
        ]);
        $user->role = User::ROLE_PEMOHON;
        $user->is_active = true;
        $user->email_verified_at = now();
        $user->save();

        $this->auditLogger->log('pemohon_created_by_admin', $admin, $user, [
            'email' => $user->email,
        ]);

        return $user;
    }

    /**
     * Deactivate a user while protecting against self-deactivation and last active admin removal.
     *
     * @throws AuthorizationException
     */
    public function deactivate(User $admin, User $target): void
    {
        if ($admin->id === $target->id) {
            throw new AuthorizationException('Admin tidak dapat menonaktifkan akunnya sendiri.');
        }

        DB::transaction(function () use ($admin, $target) {
            $lockedTarget = User::whereKey($target->id)->lockForUpdate()->firstOrFail();

            if ($lockedTarget->isAdmin()) {
                $activeAdminCount = User::where('role', User::ROLE_ADMIN)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->count();

                if ($activeAdminCount <= 1) {
                    throw new AuthorizationException('Sistem menolak menonaktifkan admin aktif terakhir.');
                }
            }

            $lockedTarget->is_active = false;
            $lockedTarget->save();

            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $lockedTarget->id)
                    ->delete();
            }

            $this->auditLogger->log('user_deactivated', $admin, $lockedTarget, [
                'target_role' => $lockedTarget->role,
            ]);
        });
    }

    /**
     * Reactivate a deactivated user account.
     */
    public function activate(User $admin, User $target): void
    {
        if ($admin->id === $target->id) {
            throw new AuthorizationException('Operasi tidak diizinkan pada akun sendiri.');
        }

        $target->is_active = true;
        $target->save();

        $this->auditLogger->log('user_activated', $admin, $target, [
            'target_role' => $target->role,
        ]);
    }

    /**
     * Unlock a temporarily locked user account and reset failed login attempts.
     */
    public function unlock(User $admin, User $target): void
    {
        $target->failed_login_attempts = 0;
        $target->locked_until = null;
        $target->save();

        RateLimiter::clear('login:account:'.sha1(Str::lower(trim($target->email))));

        $this->auditLogger->log('user_unlocked', $admin, $target, [
            'target_role' => $target->role,
        ]);
    }

    /**
     * Update a pemohon account by an admin.
     *
     * @param  array{name: string, email: string, no_hp?: ?string, password?: ?string}  $data
     */
    public function updatePemohon(User $admin, User $target, array $data): User
    {
        if (! $target->isPemohon()) {
            throw new AuthorizationException('Hanya akun pemohon yang dapat diubah melalui menu ini.');
        }

        $target->name = trim($data['name']);
        $target->email = Str::lower(trim($data['email']));
        $target->no_hp = isset($data['no_hp']) && trim((string) $data['no_hp']) !== '' ? trim((string) $data['no_hp']) : null;

        if (! empty($data['password'])) {
            $target->password = Hash::make((string) $data['password']);
        }

        $target->save();

        $this->auditLogger->log('pemohon_updated_by_admin', $admin, $target, [
            'email' => $target->email,
            'password_changed' => ! empty($data['password']),
        ]);

        return $target;
    }

    /**
     * Delete a pemohon account along with any related submissions, issued letters, and private files.
     *
     * @throws AuthorizationException
     */
    public function deletePemohon(User $admin, User $target): void
    {
        if (! $target->isPemohon() || $admin->id === $target->id) {
            throw new AuthorizationException('Hanya akun pemohon lain yang dapat dihapus.');
        }

        $privatePaths = [];
        $pengajuans = $target->pengajuans()
            ->with(['berkas', 'pemeriksaanRegisters', 'surat'])
            ->get();

        foreach ($pengajuans as $pengajuan) {
            foreach ($pengajuan->berkas as $berkas) {
                if (is_string($berkas->path) && $berkas->path !== '') {
                    $privatePaths[] = $berkas->path;
                }
            }
            foreach ($pengajuan->pemeriksaanRegisters as $register) {
                if (is_string($register->bukti_path) && $register->bukti_path !== '') {
                    $privatePaths[] = $register->bukti_path;
                }
            }
            if ($pengajuan->surat && is_string($pengajuan->surat->pdf_path) && $pengajuan->surat->pdf_path !== '') {
                $privatePaths[] = $pengajuan->surat->pdf_path;
            }
        }

        DB::transaction(function () use ($admin, $target, $pengajuans) {
            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $target->id)
                    ->delete();
            }

            $targetId = $target->id;
            $targetEmail = $target->email;
            $target->delete();

            $this->auditLogger->log('pemohon_deleted_by_admin', $admin, null, [
                'deleted_user_id' => $targetId,
                'email' => $targetEmail,
                'deleted_pengajuan_count' => $pengajuans->count(),
            ]);
        });

        foreach (array_unique($privatePaths) as $path) {
            if (Storage::disk('private')->exists($path)) {
                Storage::disk('private')->delete($path);
            }
        }
    }

    /**
     * Create a new admin account from the admin management panel.
     *
     * @param  array{name: string, email: string, no_hp?: ?string, password: string}  $data
     */
    public function createAdmin(User $actor, array $data): User
    {
        $user = new User([
            'name' => trim($data['name']),
            'email' => Str::lower(trim($data['email'])),
            'no_hp' => isset($data['no_hp']) && trim((string) $data['no_hp']) !== '' ? trim((string) $data['no_hp']) : null,
            'password' => Hash::make($data['password']),
            'consent_at' => now(),
        ]);
        $user->role = User::ROLE_ADMIN;
        $user->is_active = true;
        $user->email_verified_at = now();
        $user->save();

        $this->auditLogger->log('admin_created_by_admin', $actor, $user, [
            'email' => $user->email,
        ]);

        return $user;
    }

    /**
     * Update an existing admin account.
     *
     * @param  array{name: string, email: string, no_hp?: ?string, password?: ?string}  $data
     */
    public function updateAdmin(User $actor, User $target, array $data): User
    {
        if (! $target->isAdmin()) {
            throw new AuthorizationException('Hanya akun admin yang dapat diubah melalui menu ini.');
        }

        $target->name = trim($data['name']);
        $target->email = Str::lower(trim($data['email']));
        $target->no_hp = isset($data['no_hp']) && trim((string) $data['no_hp']) !== '' ? trim((string) $data['no_hp']) : null;

        if (! empty($data['password'])) {
            $target->password = Hash::make((string) $data['password']);
        }

        $target->save();

        $this->auditLogger->log('admin_updated_by_admin', $actor, $target, [
            'email' => $target->email,
            'password_changed' => ! empty($data['password']),
        ]);

        return $target;
    }

    /**
     * Delete an admin account while preventing self-deletion or removing the last active admin.
     *
     * @throws AuthorizationException|ValidationException
     */
    public function deleteAdmin(User $actor, User $target): void
    {
        if (! $target->isAdmin() || $actor->id === $target->id) {
            throw new AuthorizationException('Admin tidak dapat menghapus akunnya sendiri atau akun non-admin.');
        }

        if ($target->pengajuans()->exists()) {
            throw ValidationException::withMessages([
                'user' => 'Akun admin yang terkait dengan data pengajuan tidak dapat dihapus. Gunakan fitur Nonaktifkan.',
            ]);
        }

        DB::transaction(function () use ($actor, $target) {
            $lockedTarget = User::whereKey($target->id)->lockForUpdate()->firstOrFail();

            if ($lockedTarget->is_active) {
                $activeAdminCount = User::where('role', User::ROLE_ADMIN)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->count();

                if ($activeAdminCount <= 1) {
                    throw new AuthorizationException('Sistem menolak menghapus admin aktif terakhir.');
                }
            }

            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $lockedTarget->id)
                    ->delete();
            }

            $targetId = $lockedTarget->id;
            $targetEmail = $lockedTarget->email;
            $lockedTarget->delete();

            $this->auditLogger->log('admin_deleted_by_admin', $actor, null, [
                'deleted_user_id' => $targetId,
                'email' => $targetEmail,
            ]);
        });
    }
}
