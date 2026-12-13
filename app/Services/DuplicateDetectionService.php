<?php

namespace App\Services;

use App\Models\Pengajuan;

class DuplicateDetectionService
{
    /**
     * Detect potential duplicate vehicles or soft-warning repeated NIK issuances.
     *
     * @param  array{no_pol?: string, nomor_rangka?: string, nomor_mesin?: string, nik_hash?: string}  $override
     * @return list<array{type: string, severity: string, message: string, matched_pengajuan_id: int, matched_nomor_pengajuan: string}>
     */
    public function detect(Pengajuan $pengajuan, array $override = []): array
    {
        $noPol = Pengajuan::normalizePlate((string) ($override['no_pol'] ?? $pengajuan->no_pol));
        $nomorRangka = strtoupper(trim((string) ($override['nomor_rangka'] ?? $pengajuan->nomor_rangka)));
        $nomorMesin = strtoupper(trim((string) ($override['nomor_mesin'] ?? $pengajuan->nomor_mesin)));
        $nikHash = (string) ($override['nik_hash'] ?? $pengajuan->nik_hash);

        $warnings = [];

        // 1. Normalized plate matches active submission or issued letter
        $plateMatches = Pengajuan::query()
            ->where('id', '!=', $pengajuan->id)
            ->where('no_pol', $noPol)
            ->whereIn('status', [
                Pengajuan::STATUS_DIAJUKAN,
                Pengajuan::STATUS_PERBAIKAN_BERKAS,
                Pengajuan::STATUS_DALAM_VERIFIKASI,
                Pengajuan::STATUS_SIAP_TERBIT,
                Pengajuan::STATUS_DITERBITKAN,
            ])
            ->get();

        foreach ($plateMatches as $match) {
            $warnings[] = [
                'type' => 'no_pol',
                'severity' => 'peringatan',
                'message' => "Peringatan Duplikat No. Polisi: Nomor polisi ".Pengajuan::formatPlate($noPol)." sudah tercatat pada pengajuan {$match->nomor_pengajuan} (status: {$match->statusLabel()}).",
                'matched_pengajuan_id' => $match->id,
                'matched_nomor_pengajuan' => $match->nomor_pengajuan,
            ];
        }

        // 2. Chassis number (nomor_rangka) or engine number (nomor_mesin) matches another vehicle
        $identityMatches = Pengajuan::query()
            ->where('id', '!=', $pengajuan->id)
            ->where('status', '!=', Pengajuan::STATUS_DITOLAK)
            ->where(function ($q) use ($nomorRangka, $nomorMesin) {
                $q->where('nomor_rangka', $nomorRangka)
                    ->orWhere('nomor_mesin', $nomorMesin);
            })
            ->get();

        foreach ($identityMatches as $match) {
            $matchedFields = [];
            if ($match->nomor_rangka === $nomorRangka) {
                $matchedFields[] = 'Nomor Rangka';
            }
            if ($match->nomor_mesin === $nomorMesin) {
                $matchedFields[] = 'Nomor Mesin';
            }

            $warnings[] = [
                'type' => 'rangka_mesin',
                'severity' => 'peringatan',
                'message' => 'Peringatan Duplikat Identitas Kendaraan: '.implode(' & ', $matchedFields)." cocok dengan pengajuan {$match->nomor_pengajuan} (No. Pol: {$match->formatted_no_pol}, status: {$match->statusLabel()}).",
                'matched_pengajuan_id' => $match->id,
                'matched_nomor_pengajuan' => $match->nomor_pengajuan,
            ];
        }

        // 3. Soft warning: NIK matches an issued letter for a different vehicle
        $nikIssuedMatches = Pengajuan::query()
            ->where('id', '!=', $pengajuan->id)
            ->where('nik_hash', $nikHash)
            ->where('status', Pengajuan::STATUS_DITERBITKAN)
            ->where(function ($q) use ($noPol, $nomorRangka) {
                $q->where('no_pol', '!=', $noPol)
                    ->orWhere('nomor_rangka', '!=', $nomorRangka);
            })
            ->get();

        foreach ($nikIssuedMatches as $match) {
            $warnings[] = [
                'type' => 'nik_soft',
                'severity' => 'peringatan_lunak',
                'message' => "Peringatan Lunak NIK: Pemohon dengan NIK yang sama pernah memperoleh surat terbit untuk kendaraan berbeda ({$match->formatted_no_pol}, pengajuan {$match->nomor_pengajuan}).",
                'matched_pengajuan_id' => $match->id,
                'matched_nomor_pengajuan' => $match->nomor_pengajuan,
            ];
        }

        return $warnings;
    }
}
