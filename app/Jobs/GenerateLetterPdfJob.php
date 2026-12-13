<?php

namespace App\Jobs;

use App\Contracts\LetterRenderer;
use App\Models\Pengajuan;
use App\Models\Surat;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateLetterPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly int $suratId
    ) {}

    public function handle(LetterRenderer $renderer): void
    {
        $surat = Surat::with('pengajuan')->findOrFail($this->suratId);
        $pengajuan = $surat->pengajuan;

        $pdfBytes = $renderer->render([
            'nomor_surat' => $surat->nomor_surat,
            'no_pol' => Pengajuan::formatPlate($pengajuan->no_pol),
            'jenis' => $pengajuan->jenis,
            'merk' => $pengajuan->merk,
            'tipe' => $pengajuan->tipe,
            'tahun' => $pengajuan->tahun,
            'warna' => $pengajuan->warna,
            'nama_pemilik' => $pengajuan->nama_pemilik,
            'alamat' => $pengajuan->alamat,
            'tanggal_surat' => $surat->tanggal_surat,
            'signer' => $surat->penandatangan_snapshot,
            'signature_image_path' => $surat->penandatangan_snapshot['signature_image_path'] ?? null,
            'verification_url' => route('verifikasi.show', ['qrToken' => $surat->qr_token]),
        ]);

        Storage::disk('private')->put($surat->pdf_path, $pdfBytes);
        $surat->pdf_sha256 = hash('sha256', $pdfBytes);
        $surat->save();
    }
}
