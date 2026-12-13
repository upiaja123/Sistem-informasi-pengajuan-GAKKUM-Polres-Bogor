<?php

namespace App\Services\Security;

use App\Contracts\MalwareScanner;
use Illuminate\Http\UploadedFile;
use RuntimeException;

class BasicMagicBytesScanner implements MalwareScanner
{
    public function scan(UploadedFile $file): void
    {
        $contents = $file->getContent();
        if ($contents === '') {
            throw new RuntimeException('Berkas kosong atau tidak dapat dibaca.');
        }

        $header = substr($contents, 0, 8192);

        // Reject embedded PHP/script tags inside uploaded images or PDFs.
        if (preg_match('/<\?php|<\?=|<script\b/i', $header)) {
            throw new RuntimeException('Berkas terdeteksi mengandung konten berbahaya.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = $finfo->buffer($contents);

        $validMagic = match ($realMime) {
            'application/pdf' => str_starts_with($header, '%PDF-'),
            'image/jpeg' => str_starts_with($header, "\xFF\xD8\xFF"),
            'image/png' => str_starts_with($header, "\x89PNG\r\n\x1A\n"),
            default => false,
        };

        if (! $validMagic) {
            throw new RuntimeException('Signature biner berkas tidak sesuai dengan tipe yang diizinkan.');
        }
    }
}
