<?php

namespace App\Jobs;

use App\Models\Berkas;
use App\Models\Surat;
use App\Services\AuditLogger;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class PurgeExpiredApplicantDocumentsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(AuditLogger $auditLogger): void
    {
        $retentionDays = (int) config('lantas.retention_days', 365);
        $cutoff = now()->subDays($retentionDays);

        Surat::query()
            ->where('tanggal_terbit', '<=', $cutoff)
            ->with(['pengajuan.berkas' => function ($query) {
                $query->whereNull('deleted_at');
            }])
            ->chunkById(50, function ($surats) use ($auditLogger) {
                foreach ($surats as $surat) {
                    $pengajuan = $surat->pengajuan;
                    if (! $pengajuan) {
                        continue;
                    }

                    foreach ($pengajuan->berkas as $berkas) {
                        if (Storage::disk('private')->exists($berkas->path)) {
                            Storage::disk('private')->delete($berkas->path);
                        }

                        $berkas->deleted_at = now();
                        $berkas->save();

                        $auditLogger->log('berkas_purged_by_retention', null, $berkas, [
                            'pengajuan_id' => $pengajuan->id,
                            'surat_id' => $surat->id,
                            'jenis' => $berkas->jenis,
                        ]);
                    }
                }
            });
    }
}
