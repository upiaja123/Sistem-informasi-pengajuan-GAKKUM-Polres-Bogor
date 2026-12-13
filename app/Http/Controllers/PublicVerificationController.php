<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\View\View;

class PublicVerificationController extends Controller
{
    public function show(string $qrToken): View
    {
        $surat = Surat::where('qr_token', $qrToken)->firstOrFail();

        // Only expose allowed verification fields; never NIK, address, license plate, or revoke reason.
        return view('verifikasi.show', [
            'statusLabel' => $surat->isRevoked() ? 'DICABUT' : 'VALID',
            'isRevoked' => $surat->isRevoked(),
            'nomorSurat' => $surat->nomor_surat,
            'tanggalTerbit' => $surat->tanggal_terbit,
            'revokedAt' => $surat->revoked_at,
            'pdfSha256' => $surat->pdf_sha256,
        ]);
    }
}
