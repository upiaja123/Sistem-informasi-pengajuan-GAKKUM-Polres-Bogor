<?php

namespace App\Services;

use App\Contracts\MalwareScanner;
use App\Models\Penandatangan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SignerProfileService
{
    private const ALLOWED_SIGNATURE_MIMES = [
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
    ];

    public function __construct(
        private readonly MalwareScanner $malwareScanner,
        private readonly AuditLogger $auditLogger
    ) {}

    /**
     * Create a new active signer profile and deactivate any existing active profile.
     * Historical profiles are always preserved.
     *
     * @param  array{nama: string, pangkat: string, nrp: string, jabatan_blok: string, valid_from: string, valid_to?: ?string}  $data
     *
     * @throws ValidationException
     */
    public function createAndActivate(User $admin, array $data, UploadedFile $signatureImage): Penandatangan
    {
        $this->validateSignatureImage($signatureImage);

        $realPath = $signatureImage->getRealPath();
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = (string) $finfo->file($realPath);
        $extension = $realMime === 'image/png' ? 'png' : 'jpg';
        $sha256 = hash_file('sha256', $realPath);
        $filename = Str::uuid()->toString().'.'.$extension;
        $storagePath = 'signatures/'.$filename;

        if (! Storage::disk('private')->putFileAs('signatures', $signatureImage, $filename)) {
            throw ValidationException::withMessages([
                'signature_image' => 'Gagal menyimpan gambar tanda tangan ke disk privat.',
            ]);
        }

        try {
            return DB::transaction(function () use ($admin, $data, $storagePath, $sha256) {
                Penandatangan::where('is_active', true)
                    ->lockForUpdate()
                    ->get()
                    ->each(function (Penandatangan $old) {
                        $old->is_active = false;
                        $old->active_guard = null;
                        $old->valid_to = $old->valid_to ?? now()->toDateString();
                        $old->save();
                    });

                $signer = Penandatangan::create([
                    'nama' => trim($data['nama']),
                    'pangkat' => trim($data['pangkat']),
                    'nrp' => trim($data['nrp']),
                    'jabatan_blok' => trim($data['jabatan_blok']),
                    'signature_image_path' => $storagePath,
                    'signature_image_sha256' => $sha256,
                    'valid_from' => $data['valid_from'],
                    'valid_to' => $data['valid_to'] ?? null,
                    'is_active' => true,
                    'active_guard' => 1,
                ]);

                $this->auditLogger->log('signer_profile_activated', $admin, $signer, [
                    'nama' => $signer->nama,
                    'nrp' => $signer->nrp,
                    'signature_image_sha256' => $sha256,
                ]);

                return $signer;
            });
        } catch (\Throwable $e) {
            if (Storage::disk('private')->exists($storagePath)) {
                Storage::disk('private')->delete($storagePath);
            }

            throw $e;
        }
    }

    /**
     * Update an existing signer profile and optionally replace its signature image.
     *
     * @param  array{nama: string, pangkat: string, nrp: string, jabatan_blok: string, valid_from: string, valid_to?: ?string}  $data
     *
     * @throws ValidationException
     */
    public function update(User $admin, Penandatangan $signer, array $data, ?UploadedFile $signatureImage = null): Penandatangan
    {
        $oldPath = $signer->signature_image_path;
        $newPath = null;
        $newSha256 = null;

        if ($signatureImage !== null) {
            $this->validateSignatureImage($signatureImage);

            $realPath = $signatureImage->getRealPath();
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $realMime = (string) $finfo->file($realPath);
            $extension = $realMime === 'image/png' ? 'png' : 'jpg';
            $newSha256 = hash_file('sha256', $realPath);
            $filename = Str::uuid()->toString().'.'.$extension;
            $newPath = 'signatures/'.$filename;

            if (! Storage::disk('private')->putFileAs('signatures', $signatureImage, $filename)) {
                throw ValidationException::withMessages([
                    'signature_image' => 'Gagal menyimpan gambar tanda tangan ke disk privat.',
                ]);
            }
        }

        try {
            $updated = DB::transaction(function () use ($admin, $signer, $data, $newPath, $newSha256) {
                $signer->nama = trim($data['nama']);
                $signer->pangkat = trim($data['pangkat']);
                $signer->nrp = trim($data['nrp']);
                $signer->jabatan_blok = trim($data['jabatan_blok']);
                $signer->valid_from = $data['valid_from'];
                $signer->valid_to = $data['valid_to'] ?? null;

                if ($newPath !== null && $newSha256 !== null) {
                    $signer->signature_image_path = $newPath;
                    $signer->signature_image_sha256 = $newSha256;
                }

                $signer->save();

                $this->auditLogger->log('signer_profile_updated', $admin, $signer, [
                    'nama' => $signer->nama,
                    'nrp' => $signer->nrp,
                    'signature_replaced' => $newPath !== null,
                ]);

                return $signer;
            });

            if ($newPath !== null && $oldPath !== '' && $oldPath !== $newPath && Storage::disk('private')->exists($oldPath)) {
                Storage::disk('private')->delete($oldPath);
            }

            return $updated;
        } catch (\Throwable $e) {
            if ($newPath !== null && Storage::disk('private')->exists($newPath)) {
                Storage::disk('private')->delete($newPath);
            }

            throw $e;
        }
    }

    public function activate(User $admin, Penandatangan $signer): Penandatangan
    {
        return DB::transaction(function () use ($admin, $signer) {
            Penandatangan::where('is_active', true)
                ->where('id', '!=', $signer->id)
                ->lockForUpdate()
                ->get()
                ->each(function (Penandatangan $old) {
                    $old->is_active = false;
                    $old->active_guard = null;
                    $old->valid_to = $old->valid_to ?? now()->toDateString();
                    $old->save();
                });

            $signer->is_active = true;
            $signer->active_guard = 1;
            $signer->save();

            $this->auditLogger->log('signer_profile_activated', $admin, $signer, [
                'nama' => $signer->nama,
                'nrp' => $signer->nrp,
                'signature_image_sha256' => $signer->signature_image_sha256,
            ]);

            return $signer;
        });
    }

    /**
     * @throws ValidationException
     */
    public function delete(User $admin, Penandatangan $signer): void
    {
        if ($signer->is_active) {
            throw ValidationException::withMessages([
                'penandatangan' => 'Penandatangan yang sedang aktif tidak dapat dihapus. Aktifkan penandatangan lain terlebih dahulu.',
            ]);
        }

        $signaturePath = $signer->signature_image_path;
        $meta = [
            'nama' => $signer->nama,
            'nrp' => $signer->nrp,
        ];

        $signer->delete();

        if ($signaturePath !== '' && Storage::disk('private')->exists($signaturePath)) {
            Storage::disk('private')->delete($signaturePath);
        }

        $this->auditLogger->log('signer_profile_deleted', $admin, $signer, $meta);
    }

    /**
     * @throws ValidationException
     */
    private function validateSignatureImage(UploadedFile $file): void
    {
        if (! $file->isValid() || $file->getSize() > 2 * 1024 * 1024) {
            throw ValidationException::withMessages([
                'signature_image' => 'Gambar tanda tangan harus valid dan maksimal 2 MB.',
            ]);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (! array_key_exists($extension, self::ALLOWED_SIGNATURE_MIMES)) {
            throw ValidationException::withMessages([
                'signature_image' => 'Gambar tanda tangan harus berformat PNG atau JPG.',
            ]);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = (string) $finfo->file($file->getRealPath());
        if ($realMime !== self::ALLOWED_SIGNATURE_MIMES[$extension]) {
            throw ValidationException::withMessages([
                'signature_image' => 'Tipe MIME asli gambar tanda tangan tidak sesuai.',
            ]);
        }

        try {
            $this->malwareScanner->scan($file);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'signature_image' => $e->getMessage(),
            ]);
        }
    }
}
