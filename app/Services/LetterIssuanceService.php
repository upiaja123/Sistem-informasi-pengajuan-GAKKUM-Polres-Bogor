<?php

namespace App\Services;

use App\Contracts\LetterRenderer;
use App\Models\Penandatangan;
use App\Models\Pengajuan;
use App\Models\Surat;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LetterIssuanceService
{
    public function __construct(
        private readonly LetterNumberService $letterNumberService,
        private readonly LetterRenderer $letterRenderer,
        private readonly PengajuanWorkflowService $workflowService,
        private readonly DuplicateDetectionService $duplicateDetectionService,
        private readonly AuditLogger $auditLogger
    ) {}

    /**
     * Build preview data without locking or incrementing the letter sequence counter.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function buildPreviewData(Pengajuan $pengajuan, array $input, Penandatangan $signer): array
    {
        $tanggalSurat = Carbon::parse($input['tanggal_surat'] ?? now()->toDateString());
        $previewNomor = $this->letterNumberService->previewNextNumber($tanggalSurat);
        $romanMonth = $this->letterNumberService->toRomanMonth((int) $tanggalSurat->format('n'));

        return [
            'nomor_surat' => $previewNomor,
            'roman_month' => $romanMonth,
            'tanggal_surat' => $tanggalSurat,
            'no_pol' => Pengajuan::formatPlate((string) ($input['no_pol'] ?? $pengajuan->no_pol)),
            'jenis' => $input['jenis'] ?? $pengajuan->jenis,
            'merk' => strtoupper(trim((string) ($input['merk'] ?? $pengajuan->merk))),
            'tipe' => strtoupper(trim((string) ($input['tipe'] ?? $pengajuan->tipe))),
            'tahun' => (int) ($input['tahun'] ?? $pengajuan->tahun),
            'warna' => trim((string) ($input['warna'] ?? $pengajuan->warna)),
            'nama_pemilik' => trim((string) ($input['nama_pemilik'] ?? $pengajuan->nama_pemilik)),
            'alamat' => trim((string) ($input['alamat'] ?? $pengajuan->alamat)),
            'signer' => $signer->toSnapshotArray(),
        ];
    }

    /**
     * Atomically issue the letter: update corrected fields (audited), lock & allocate letter number,
     * render PDF, compute SHA-256, store on private disk, create Surat, and transition Pengajuan.
     * If any step fails, the entire DB transaction rolls back and the written PDF is cleaned up.
     *
     * @param  array<string, mixed>  $input
     */
    public function issue(Pengajuan $pengajuan, User $admin, array $input, Penandatangan $signer): Surat
    {
        if (! $signer->is_active) {
            throw ValidationException::withMessages([
                'penandatangan_id' => 'Hanya profil penandatangan yang aktif yang dapat digunakan.',
            ]);
        }

        $tanggalSurat = Carbon::parse($input['tanggal_surat']);
        $writtenPdfPath = null;

        try {
            $surat = DB::transaction(function () use ($pengajuan, $admin, $input, $signer, $tanggalSurat, &$writtenPdfPath) {
                $locked = Pengajuan::whereKey($pengajuan->id)->lockForUpdate()->firstOrFail();

                if ($locked->status !== Pengajuan::STATUS_SIAP_TERBIT) {
                    throw ValidationException::withMessages([
                        'status' => 'Surat hanya dapat diterbitkan untuk pengajuan berstatus siap_terbit.',
                    ]);
                }

                // Track and audit any corrections made by admin on the manual letter form.
                $this->applyAndAuditCorrections($locked, $admin, $input);

                // Re-run duplicate detection before final issuance.
                $duplicateWarnings = $this->duplicateDetectionService->detect($locked);
                if ($duplicateWarnings !== []) {
                    $confirmed = filter_var($input['duplicate_confirmed'] ?? false, FILTER_VALIDATE_BOOLEAN);
                    $reason = trim((string) ($input['duplicate_reason'] ?? ''));

                    if (! $confirmed || $reason === '') {
                        throw ValidationException::withMessages([
                            'duplicate_confirmed' => 'Terdeteksi potensi duplikat. Anda wajib mencentang konfirmasi dan mengisi alasan sebelum menerbitkan surat.',
                        ]);
                    }

                    $this->auditLogger->log('duplicate_warnings_confirmed', $admin, $locked, [
                        'warnings' => $duplicateWarnings,
                        'reason' => $reason,
                    ]);
                }

                $nomorSurat = $this->letterNumberService->allocateNextNumber($tanggalSurat);
                $qrToken = bin2hex(random_bytes(32)); // 256-bit cryptographically random token
                $signerSnapshot = $signer->toSnapshotArray();
                $verificationUrl = route('verifikasi.show', ['qrToken' => $qrToken]);

                $pdfBytes = $this->letterRenderer->render([
                    'nomor_surat' => $nomorSurat,
                    'no_pol' => Pengajuan::formatPlate($locked->no_pol),
                    'jenis' => $locked->jenis,
                    'merk' => $locked->merk,
                    'tipe' => $locked->tipe,
                    'tahun' => $locked->tahun,
                    'warna' => $locked->warna,
                    'nama_pemilik' => $locked->nama_pemilik,
                    'alamat' => $locked->alamat,
                    'tanggal_surat' => $tanggalSurat,
                    'signer' => $signerSnapshot,
                    'signature_image_path' => $signer->signature_image_path,
                    'verification_url' => $verificationUrl,
                ]);

                if ($pdfBytes === '') {
                    throw new \RuntimeException('PDF render menghasilkan output kosong.');
                }

                $pdfSha256 = hash('sha256', $pdfBytes);
                $pdfPath = 'surat/'.$tanggalSurat->format('Y').'/'.Str::uuid()->toString().'.pdf';

                if (! Storage::disk('private')->put($pdfPath, $pdfBytes)) {
                    throw new \RuntimeException('Gagal menyimpan berkas PDF surat ke disk privat.');
                }
                $writtenPdfPath = $pdfPath;

                $surat = Surat::create([
                    'pengajuan_id' => $locked->id,
                    'nomor_surat' => $nomorSurat,
                    'tanggal_surat' => $tanggalSurat->toDateString(),
                    'tanggal_terbit' => now(),
                    'penandatangan_snapshot' => $signerSnapshot,
                    'signature_image_sha256' => $signer->signature_image_sha256,
                    'pdf_path' => $pdfPath,
                    'pdf_sha256' => $pdfSha256,
                    'qr_token' => $qrToken,
                    'status' => Surat::STATUS_AKTIF,
                ]);

                $this->workflowService->markIssued($locked, $admin, [
                    'surat_id' => $surat->id,
                    'nomor_surat' => $nomorSurat,
                ]);

                $this->auditLogger->log('signature_image_used', $admin, $surat, [
                    'signer_profile_id' => $signer->id,
                    'surat_id' => $surat->id,
                    'signature_image_sha256' => $signer->signature_image_sha256,
                ]);

                $this->auditLogger->log('surat_issued', $admin, $surat, [
                    'pengajuan_id' => $locked->id,
                    'nomor_surat' => $nomorSurat,
                    'pdf_sha256' => $pdfSha256,
                ]);

                return $surat;
            });

            return $surat;
        } catch (\Throwable $e) {
            if ($writtenPdfPath !== null && Storage::disk('private')->exists($writtenPdfPath)) {
                Storage::disk('private')->delete($writtenPdfPath);
            }

            throw $e;
        }
    }

    /**
     * @param  array<string, mixed>  $input
     */
    private function applyAndAuditCorrections(Pengajuan $pengajuan, User $admin, array $input): void
    {
        $candidate = [
            'nama_pemilik' => trim((string) ($input['nama_pemilik'] ?? $pengajuan->nama_pemilik)),
            'alamat' => trim((string) ($input['alamat'] ?? $pengajuan->alamat)),
            'no_pol' => Pengajuan::normalizePlate((string) ($input['no_pol'] ?? $pengajuan->no_pol)),
            'jenis' => (string) ($input['jenis'] ?? $pengajuan->jenis),
            'merk' => strtoupper(trim((string) ($input['merk'] ?? $pengajuan->merk))),
            'tipe' => strtoupper(trim((string) ($input['tipe'] ?? $pengajuan->tipe))),
            'tahun' => (int) ($input['tahun'] ?? $pengajuan->tahun),
            'warna' => trim((string) ($input['warna'] ?? $pengajuan->warna)),
            'nomor_rangka' => strtoupper(trim((string) ($input['nomor_rangka'] ?? $pengajuan->nomor_rangka))),
            'nomor_mesin' => strtoupper(trim((string) ($input['nomor_mesin'] ?? $pengajuan->nomor_mesin))),
            'nomor_bpkb' => isset($input['nomor_bpkb']) && $input['nomor_bpkb'] !== ''
                ? strtoupper(trim((string) $input['nomor_bpkb']))
                : $pengajuan->nomor_bpkb,
        ];

        $changes = [];
        foreach ($candidate as $field => $newValue) {
            $oldValue = $pengajuan->getAttribute($field);
            if ((string) $oldValue !== (string) $newValue) {
                $changes[$field] = ['from' => $oldValue, 'to' => $newValue];
                $pengajuan->setAttribute($field, $newValue);
            }
        }

        if ($changes !== []) {
            $pengajuan->save();
            $this->auditLogger->log('pengajuan_corrected_before_issue', $admin, $pengajuan, [
                'changes' => $changes,
            ]);
        }
    }

    /**
     * Revoke an issued letter and transition the underlying submission to dicabut.
     */
    public function revoke(Surat $surat, User $admin, string $reason): Surat
    {
        $cleanReason = trim($reason);
        if ($cleanReason === '') {
            throw ValidationException::withMessages([
                'revoke_reason' => 'Alasan pencabutan surat wajib diisi.',
            ]);
        }

        return DB::transaction(function () use ($surat, $admin, $cleanReason) {
            $lockedSurat = Surat::with('pengajuan')->whereKey($surat->id)->lockForUpdate()->firstOrFail();

            if ($lockedSurat->isRevoked()) {
                throw ValidationException::withMessages([
                    'status' => 'Surat ini sudah berstatus dicabut.',
                ]);
            }

            $lockedSurat->status = Surat::STATUS_DICABUT;
            $lockedSurat->revoke_reason = $cleanReason;
            $lockedSurat->revoked_at = now();
            $lockedSurat->save();

            $this->workflowService->revoke($lockedSurat->pengajuan, $admin, $cleanReason);

            $this->auditLogger->log('surat_revoked', $admin, $lockedSurat, [
                'nomor_surat' => $lockedSurat->nomor_surat,
                'reason' => $cleanReason,
            ]);

            return $lockedSurat;
        });
    }

    /**
     * Permanently delete an issued letter, its PDF file, and return the underlying
     * submission to siap_terbit so the admin can issue a replacement letter.
     */
    public function delete(Surat $surat, User $admin): void
    {
        $pdfPath = null;

        DB::transaction(function () use ($surat, $admin, &$pdfPath) {
            $lockedSurat = Surat::with('pengajuan')->whereKey($surat->id)->lockForUpdate()->firstOrFail();
            $pengajuan = Pengajuan::whereKey($lockedSurat->pengajuan_id)->lockForUpdate()->firstOrFail();
            $pdfPath = $lockedSurat->pdf_path;

            $meta = [
                'surat_id' => $lockedSurat->id,
                'pengajuan_id' => $lockedSurat->pengajuan_id,
                'nomor_surat' => $lockedSurat->nomor_surat,
                'status' => $lockedSurat->status,
                'pdf_sha256' => $lockedSurat->pdf_sha256,
            ];

            $lockedSurat->delete();

            if (in_array($pengajuan->status, [Pengajuan::STATUS_DITERBITKAN, Pengajuan::STATUS_DICABUT], true)) {
                $previousStatus = $pengajuan->status;
                $pengajuan->status = Pengajuan::STATUS_SIAP_TERBIT;
                $pengajuan->save();

                $this->auditLogger->log('workflow_revert_after_surat_deleted', $admin, $pengajuan, [
                    'from_status' => $previousStatus,
                    'to_status' => Pengajuan::STATUS_SIAP_TERBIT,
                    'nomor_surat' => $meta['nomor_surat'],
                ]);
            }

            $this->auditLogger->log('surat_deleted', $admin, null, $meta);
        });

        if (is_string($pdfPath) && $pdfPath !== '' && Storage::disk('private')->exists($pdfPath)) {
            Storage::disk('private')->delete($pdfPath);
        }
    }
}
