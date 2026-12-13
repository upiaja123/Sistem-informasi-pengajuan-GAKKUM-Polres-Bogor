<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuratController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger
    ) {}

    public function download(Request $request, Surat $surat): StreamedResponse
    {
        $surat->loadMissing('pengajuan');
        Gate::authorize('download', $surat);

        if (! Storage::disk('private')->exists($surat->pdf_path)) {
            abort(404, 'Berkas PDF surat tidak ditemukan.');
        }

        $this->auditLogger->log('surat_downloaded', $request->user(), $surat, [
            'nomor_surat' => $surat->nomor_surat,
        ]);

        $safeFilename = 'Surat_Keterangan_'.str_replace(['/', '\\'], '_', $surat->nomor_surat).'.pdf';

        return Storage::disk('private')->download($surat->pdf_path, $safeFilename, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$safeFilename.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
