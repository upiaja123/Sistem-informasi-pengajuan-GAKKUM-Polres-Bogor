<?php

namespace App\Services;

use App\Models\PemeriksaanRegister;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengajuanWorkflowService
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
        private readonly PrivateDocumentService $documentService
    ) {}

    /**
     * Admin requests document revision from applicant: diajukan -> perbaikan_berkas.
     *
     * @throws AuthorizationException|ValidationException
     */
    public function requestRevision(Pengajuan $pengajuan, User $actor, string $reason): Pengajuan
    {
        $this->ensureAdmin($actor);
        $this->ensureCurrentStatus($pengajuan, [Pengajuan::STATUS_DIAJUKAN], 'Meminta perbaikan berkas');

        $cleanReason = trim($reason);
        if ($cleanReason === '') {
            throw ValidationException::withMessages([
                'catatan_perbaikan' => 'Alasan perbaikan berkas wajib diisi.',
            ]);
        }

        return $this->applyTransition(
            $pengajuan,
            $actor,
            Pengajuan::STATUS_PERBAIKAN_BERKAS,
            'workflow_request_revision',
            ['catatan_perbaikan' => $cleanReason],
            function (Pengajuan $locked) use ($cleanReason) {
                $locked->catatan_perbaikan = $cleanReason;
            }
        );
    }

    /**
     * Applicant resubmits after revision: perbaikan_berkas -> diajukan.
     *
     * @throws AuthorizationException|ValidationException
     */
    public function resubmit(Pengajuan $pengajuan, User $actor): Pengajuan
    {
        if (! $actor->isPemohon() || $pengajuan->user_id !== $actor->id) {
            throw new AuthorizationException('Anda tidak berhak mengajukan ulang permohonan ini.');
        }

        $this->ensureCurrentStatus($pengajuan, [Pengajuan::STATUS_PERBAIKAN_BERKAS], 'Mengajukan ulang permohonan');

        if (! $pengajuan->hasAllRequiredDocuments()) {
            throw ValidationException::withMessages([
                'berkas' => 'Keempat dokumen wajib harus lengkap sebelum mengajukan ulang.',
            ]);
        }

        return $this->applyTransition(
            $pengajuan,
            $actor,
            Pengajuan::STATUS_DIAJUKAN,
            'workflow_resubmit'
        );
    }

    /**
     * Admin verifies all 4 documents are complete: diajukan -> dalam_verifikasi.
     *
     * @throws AuthorizationException|ValidationException
     */
    public function markInVerification(Pengajuan $pengajuan, User $actor): Pengajuan
    {
        $this->ensureAdmin($actor);
        $this->ensureCurrentStatus($pengajuan, [Pengajuan::STATUS_DIAJUKAN], 'Memulai verifikasi berkas');

        if (! $pengajuan->hasAllRequiredDocuments()) {
            throw ValidationException::withMessages([
                'berkas' => 'Pengajuan belum memiliki 4 dokumen wajib yang lengkap.',
            ]);
        }

        return $this->applyTransition(
            $pengajuan,
            $actor,
            Pengajuan::STATUS_DALAM_VERIFIKASI,
            'workflow_start_verification'
        );
    }

    /**
     * Admin records manual register check result:
     * dalam_verifikasi -> ditolak (terdaftar) | siap_terbit (tidak_terdaftar).
     *
     * @param  array{hasil: string, sistem_diperiksa: string, tanggal_pemeriksaan: string, catatan?: ?string}  $data
     *
     * @throws AuthorizationException|ValidationException
     */
    public function recordRegisterCheck(
        Pengajuan $pengajuan,
        User $actor,
        array $data,
        ?UploadedFile $evidenceFile = null
    ): Pengajuan {
        $this->ensureAdmin($actor);
        $this->ensureCurrentStatus($pengajuan, [Pengajuan::STATUS_DALAM_VERIFIKASI], 'Mencatat pemeriksaan register');

        $hasil = $data['hasil'] ?? '';
        if (! in_array($hasil, [PemeriksaanRegister::HASIL_TERDAFTAR, PemeriksaanRegister::HASIL_TIDAK_TERDAFTAR], true)) {
            throw ValidationException::withMessages([
                'hasil' => 'Hasil pemeriksaan register tidak valid.',
            ]);
        }

        $targetStatus = $hasil === PemeriksaanRegister::HASIL_TERDAFTAR
            ? Pengajuan::STATUS_DITOLAK
            : Pengajuan::STATUS_SIAP_TERBIT;

        $action = $hasil === PemeriksaanRegister::HASIL_TERDAFTAR
            ? 'workflow_register_terdaftar'
            : 'workflow_register_tidak_terdaftar';

        return DB::transaction(function () use ($pengajuan, $actor, $data, $evidenceFile, $hasil, $targetStatus, $action) {
            $locked = Pengajuan::whereKey($pengajuan->id)->lockForUpdate()->firstOrFail();
            $this->ensureCurrentStatus($locked, [Pengajuan::STATUS_DALAM_VERIFIKASI], 'Mencatat pemeriksaan register');

            $buktiPath = null;
            if ($evidenceFile !== null) {
                $buktiPath = $this->documentService->storeRegisterEvidence($locked, $evidenceFile, $actor);
            }

            $check = PemeriksaanRegister::create([
                'pengajuan_id' => $locked->id,
                'hasil' => $hasil,
                'sistem_diperiksa' => trim($data['sistem_diperiksa']),
                'tanggal_pemeriksaan' => $data['tanggal_pemeriksaan'],
                'checked_by' => $actor->id,
                'catatan' => isset($data['catatan']) ? trim((string) $data['catatan']) : null,
                'bukti_path' => $buktiPath,
            ]);

            $fromStatus = $locked->status;
            $locked->status = $targetStatus;
            $locked->save();

            $this->auditLogger->log($action, $actor, $locked, [
                'from_status' => $fromStatus,
                'to_status' => $targetStatus,
                'pemeriksaan_register_id' => $check->id,
                'hasil' => $hasil,
                'sistem_diperiksa' => $check->sistem_diperiksa,
            ]);

            return $locked;
        });
    }

    /**
     * Transition siap_terbit -> diterbitkan (called inside letter issuance transaction).
     *
     * @param  array<string, mixed>  $meta
     *
     * @throws AuthorizationException|ValidationException
     */
    public function markIssued(Pengajuan $pengajuan, User $actor, array $meta = []): Pengajuan
    {
        $this->ensureAdmin($actor);
        $this->ensureCurrentStatus($pengajuan, [Pengajuan::STATUS_SIAP_TERBIT], 'Menerbitkan surat');

        return $this->applyTransition(
            $pengajuan,
            $actor,
            Pengajuan::STATUS_DITERBITKAN,
            'workflow_issue_letter',
            $meta
        );
    }

    /**
     * Revoke an issued letter: diterbitkan -> dicabut (reason mandatory).
     *
     * @throws AuthorizationException|ValidationException
     */
    public function revoke(Pengajuan $pengajuan, User $actor, string $reason): Pengajuan
    {
        $this->ensureAdmin($actor);
        $this->ensureCurrentStatus($pengajuan, [Pengajuan::STATUS_DITERBITKAN], 'Mencabut surat');

        $cleanReason = trim($reason);
        if ($cleanReason === '') {
            throw ValidationException::withMessages([
                'revoke_reason' => 'Alasan pencabutan surat wajib diisi.',
            ]);
        }

        return $this->applyTransition(
            $pengajuan,
            $actor,
            Pengajuan::STATUS_DICABUT,
            'workflow_revoke_letter',
            ['reason' => $cleanReason]
        );
    }

    /**
     * @param  list<string>  $allowedFrom
     * @param  array<string, mixed>  $meta
     */
    private function applyTransition(
        Pengajuan $pengajuan,
        User $actor,
        string $toStatus,
        string $action,
        array $meta = [],
        ?\Closure $beforeSave = null
    ): Pengajuan {
        return DB::transaction(function () use ($pengajuan, $actor, $toStatus, $action, $meta, $beforeSave) {
            $locked = Pengajuan::whereKey($pengajuan->id)->lockForUpdate()->firstOrFail();

            $fromStatus = $locked->status;
            if (! $this->isValidTransition($fromStatus, $toStatus)) {
                throw ValidationException::withMessages([
                    'status' => "Transisi status dari '{$fromStatus}' ke '{$toStatus}' tidak diizinkan.",
                ]);
            }

            if ($beforeSave) {
                $beforeSave($locked);
            }

            $locked->status = $toStatus;
            $locked->save();

            $this->auditLogger->log($action, $actor, $locked, array_merge([
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
            ], $meta));

            return $locked;
        });
    }

    private function isValidTransition(string $from, string $to): bool
    {
        $allowed = [
            Pengajuan::STATUS_DIAJUKAN => [Pengajuan::STATUS_PERBAIKAN_BERKAS, Pengajuan::STATUS_DALAM_VERIFIKASI],
            Pengajuan::STATUS_PERBAIKAN_BERKAS => [Pengajuan::STATUS_DIAJUKAN],
            Pengajuan::STATUS_DALAM_VERIFIKASI => [Pengajuan::STATUS_DITOLAK, Pengajuan::STATUS_SIAP_TERBIT],
            Pengajuan::STATUS_SIAP_TERBIT => [Pengajuan::STATUS_DITERBITKAN],
            Pengajuan::STATUS_DITERBITKAN => [Pengajuan::STATUS_DICABUT],
            Pengajuan::STATUS_DITOLAK => [],
            Pengajuan::STATUS_DICABUT => [],
        ];

        return in_array($to, $allowed[$from] ?? [], true);
    }

    /**
     * @throws AuthorizationException
     */
    private function ensureAdmin(User $actor): void
    {
        if (! $actor->isAdmin()) {
            throw new AuthorizationException('Hanya admin yang diizinkan melakukan transisi ini.');
        }
    }

    /**
     * @param  list<string>  $expectedStatuses
     *
     * @throws ValidationException
     */
    private function ensureCurrentStatus(Pengajuan $pengajuan, array $expectedStatuses, string $operation): void
    {
        if (! in_array($pengajuan->status, $expectedStatuses, true)) {
            throw ValidationException::withMessages([
                'status' => "{$operation} tidak diizinkan pada status '{$pengajuan->status}'.",
            ]);
        }
    }
}
