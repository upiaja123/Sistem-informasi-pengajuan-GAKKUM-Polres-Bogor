<?php

namespace App\Services;

use App\Contracts\MalwareScanner;
use App\Models\Berkas;
use App\Models\PemeriksaanRegister;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateDocumentService
{
    public const MAX_SIZE_BYTES = 5 * 1024 * 1024; // 5 MB

    /**
     * Allowed extensions mapped to their valid real MIME types.
     *
     * @var array<string, list<string>>
     */
    private const ALLOWED_MIME_MAP = [
        'pdf' => ['application/pdf'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
    ];

    public function __construct(
        private readonly MalwareScanner $malwareScanner,
        private readonly AuditLogger $auditLogger
    ) {}

    /**
     * Validate, scan, and store an uploaded document on the private disk.
     *
     * @throws ValidationException
     */
    public function storePengajuanDocument(
        Pengajuan $pengajuan,
        string $jenis,
        UploadedFile $file,
        User $actor
    ): Berkas {
        $this->validateUploadedFile($file, $jenis);

        $contents = $file->getContent();
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = (string) $finfo->buffer($contents);
        $extension = $this->canonicalExtensionForMime($realMime);

        $sha256 = hash('sha256', $contents);
        $size = (int) $file->getSize();
        $uuidFilename = Str::uuid()->toString().'.'.$extension;
        $directory = 'pengajuan/'.$pengajuan->id;
        $storagePath = $directory.'/'.$uuidFilename;

        $existing = $pengajuan->berkas()->where('jenis', $jenis)->first();
        $oldPath = $existing?->path;

        $stored = Storage::disk('private')->putFileAs($directory, $file, $uuidFilename);
        if (! $stored) {
            throw ValidationException::withMessages([
                $jenis => 'Gagal menyimpan berkas ke penyimpanan aman.',
            ]);
        }

        $berkas = Berkas::updateOrCreate(
            ['pengajuan_id' => $pengajuan->id, 'jenis' => $jenis],
            [
                'path' => $storagePath,
                'original_name' => $this->sanitizeOriginalName($file->getClientOriginalName()),
                'mime_type' => $realMime,
                'sha256' => $sha256,
                'size' => $size,
                'uploaded_at' => now(),
                'deleted_at' => null,
            ]
        );

        if ($oldPath && $oldPath !== $storagePath && Storage::disk('private')->exists($oldPath)) {
            Storage::disk('private')->delete($oldPath);
        }

        $this->auditLogger->log('berkas_uploaded', $actor, $berkas, [
            'pengajuan_id' => $pengajuan->id,
            'jenis' => $jenis,
            'sha256' => $sha256,
            'size' => $size,
        ]);

        return $berkas;
    }

    /**
     * Stream a private document download with Content-Disposition: attachment and audit logging.
     */
    public function downloadBerkas(Berkas $berkas, User $actor): StreamedResponse
    {
        if ($berkas->deleted_at !== null || ! Storage::disk('private')->exists($berkas->path)) {
            abort(404, 'Berkas tidak ditemukan atau telah dihapus sesuai kebijakan retensi.');
        }

        $this->auditLogger->log('berkas_accessed', $actor, $berkas, [
            'pengajuan_id' => $berkas->pengajuan_id,
            'jenis' => $berkas->jenis,
        ]);

        $downloadName = $berkas->jenis.'_'.$berkas->pengajuan_id.'.'.$this->canonicalExtensionForMime($berkas->mime_type);

        return Storage::disk('private')->download($berkas->path, $downloadName, [
            'Content-Type' => $berkas->mime_type,
            'Content-Disposition' => 'attachment; filename="'.$downloadName.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Store optional manual register check evidence on the private disk.
     *
     * @throws ValidationException
     */
    public function storeRegisterEvidence(Pengajuan $pengajuan, UploadedFile $file, User $actor): string
    {
        $this->validateUploadedFile($file, 'bukti_pemeriksaan');

        $realPath = $file->getRealPath() ?: $file->getPathname();
        $contents = file_get_contents($realPath);
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = $contents !== false ? (string) $finfo->buffer($contents) : '';
        $extension = $this->canonicalExtensionForMime($realMime);

        $uuidFilename = Str::uuid()->toString().'.'.$extension;
        $directory = 'register-evidence/'.$pengajuan->id;
        $storagePath = $directory.'/'.$uuidFilename;

        $stored = Storage::disk('private')->putFileAs($directory, $file, $uuidFilename);
        if (! $stored) {
            throw ValidationException::withMessages([
                'bukti_pemeriksaan' => 'Gagal menyimpan bukti pemeriksaan register.',
            ]);
        }

        $this->auditLogger->log('register_evidence_uploaded', $actor, $pengajuan, [
            'sha256' => hash_file('sha256', $realPath),
            'size' => (int) $file->getSize(),
        ]);

        return $storagePath;
    }

    /**
     * Stream register check evidence download from the private disk.
     */
    public function downloadRegisterEvidence(PemeriksaanRegister $record, User $actor): StreamedResponse
    {
        if (! $record->bukti_path || ! Storage::disk('private')->exists($record->bukti_path)) {
            abort(404, 'Bukti pemeriksaan tidak ditemukan.');
        }

        $this->auditLogger->log('register_evidence_accessed', $actor, $record);

        $ext = pathinfo($record->bukti_path, PATHINFO_EXTENSION) ?: 'bin';
        $downloadName = 'bukti_register_'.$record->pengajuan_id.'.'.$ext;

        return Storage::disk('private')->download($record->bukti_path, $downloadName, [
            'Content-Disposition' => 'attachment; filename="'.$downloadName.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * @throws ValidationException
     */
    private function validateUploadedFile(UploadedFile $file, string $field): void
    {
        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                $field => 'Berkas tidak valid atau gagal diunggah.',
            ]);
        }

        if ($file->getSize() > self::MAX_SIZE_BYTES) {
            throw ValidationException::withMessages([
                $field => 'Ukuran berkas melebihi batas maksimal 5 MB.',
            ]);
        }

        $clientName = $file->getClientOriginalName();
        if (
            str_contains($clientName, '..') ||
            str_contains($clientName, "\0") ||
            preg_match('/\.(php|phtml|phar|exe|sh|bat|js|html?)\b/i', $clientName)
        ) {
            throw ValidationException::withMessages([
                $field => 'Nama berkas mengandung pola yang tidak diizinkan.',
            ]);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (! array_key_exists($extension, self::ALLOWED_MIME_MAP)) {
            throw ValidationException::withMessages([
                $field => 'Ekstensi berkas harus PDF, JPG, JPEG, atau PNG.',
            ]);
        }

        $contents = $file->getContent();
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = (string) $finfo->buffer($contents);

        if (! in_array($realMime, self::ALLOWED_MIME_MAP[$extension], true)) {
            throw ValidationException::withMessages([
                $field => 'Tipe MIME asli berkas tidak sesuai dengan ekstensi atau tidak diizinkan.',
            ]);
        }

        try {
            $this->malwareScanner->scan($file);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                $field => $e->getMessage(),
            ]);
        }
    }

    private function canonicalExtensionForMime(string $mime): string
    {
        return match ($mime) {
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => 'bin',
        };
    }

    private function sanitizeOriginalName(string $name): string
    {
        $base = basename($name);
        $clean = preg_replace('/[^A-Za-z0-9._-]/', '_', $base) ?? 'berkas';

        return Str::limit($clean, 150, '');
    }
}
