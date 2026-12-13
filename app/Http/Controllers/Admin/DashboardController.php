<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\Surat;
use App\Services\DuplicateDetectionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DuplicateDetectionService $duplicateDetectionService
    ) {}

    public function index(Request $request): View
    {
        $today = Carbon::today();

        $countDiajukan = Pengajuan::where('status', Pengajuan::STATUS_DIAJUKAN)->count();
        $countDalamVerifikasi = Pengajuan::where('status', Pengajuan::STATUS_DALAM_VERIFIKASI)->count();
        $countSiapTerbit = Pengajuan::where('status', Pengajuan::STATUS_SIAP_TERBIT)->count();
        $countDiterbitkanHariIni = Surat::whereDate('tanggal_terbit', $today)->count();

        $pengajuanTerbaru = Pengajuan::with('user')->latest()->take(8)->get();

        $pendingDuplicates = [];
        $activeCandidates = Pengajuan::whereIn('status', [
            Pengajuan::STATUS_DIAJUKAN,
            Pengajuan::STATUS_DALAM_VERIFIKASI,
            Pengajuan::STATUS_SIAP_TERBIT,
        ])->latest()->take(15)->get();

        foreach ($activeCandidates as $candidate) {
            $warnings = $this->duplicateDetectionService->detect($candidate);
            if ($warnings !== []) {
                $pendingDuplicates[] = [
                    'pengajuan' => $candidate,
                    'warnings' => $warnings,
                ];
            }
        }

        return view('admin.dashboard', compact(
            'countDiajukan',
            'countDalamVerifikasi',
            'countSiapTerbit',
            'countDiterbitkanHariIni',
            'pengajuanTerbaru',
            'pendingDuplicates'
        ));
    }

    public function cetakReport(Request $request): View
    {
        $tipe = $request->get('tipe', 'harian');

        if ($tipe === 'bulanan') {
            $tahun = (int) $request->get('tahun', Carbon::now()->year);
            $bulan = (int) $request->get('bulan', Carbon::now()->month);
            $monthDate = Carbon::createFromDate($tahun, $bulan, 1);

            $stnkList = Pengajuan::with('user')
                ->whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan)
                ->latest()
                ->get();

            $total = $stnkList->count();
            $selesai = $stnkList->where('status', Pengajuan::STATUS_DITERBITKAN)->count();
            $diproses = $stnkList->whereIn('status', [Pengajuan::STATUS_PERBAIKAN_BERKAS, Pengajuan::STATUS_DALAM_VERIFIKASI, Pengajuan::STATUS_SIAP_TERBIT])->count();
            $baru = $stnkList->where('status', Pengajuan::STATUS_DIAJUKAN)->count();

            return view('admin.rekap-cetak', [
                'tipe'        => 'bulanan',
                'periode'     => $monthDate->translatedFormat('F Y'),
                'tanggal_doc' => Carbon::now()->translatedFormat('d F Y'),
                'total'       => $total,
                'count_stnk'  => $total,
                'baru'        => $baru,
                'diproses'    => $diproses,
                'selesai'     => $selesai,
                'persentase'  => $total > 0 ? round(($selesai / $total) * 100) : 0,
                'stnkList'    => $stnkList,
            ]);
        }

        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));
        $dateCarbon = Carbon::parse($tanggal);

        $stnkList = Pengajuan::with('user')
            ->whereDate('created_at', $tanggal)
            ->latest()
            ->get();

        $total = $stnkList->count();
        $selesai = $stnkList->where('status', Pengajuan::STATUS_DITERBITKAN)->count();
        $diproses = $stnkList->whereIn('status', [Pengajuan::STATUS_PERBAIKAN_BERKAS, Pengajuan::STATUS_DALAM_VERIFIKASI, Pengajuan::STATUS_SIAP_TERBIT])->count();
        $baru = $stnkList->where('status', Pengajuan::STATUS_DIAJUKAN)->count();

        return view('admin.rekap-cetak', [
            'tipe'        => 'harian',
            'periode'     => $dateCarbon->translatedFormat('l, d F Y'),
            'tanggal_doc' => Carbon::now()->translatedFormat('d F Y'),
            'total'       => $total,
            'count_stnk'  => $total,
            'baru'        => $baru,
            'diproses'    => $diproses,
            'selesai'     => $selesai,
            'persentase'  => $total > 0 ? round(($selesai / $total) * 100) : 0,
            'stnkList'    => $stnkList,
        ]);
    }
}
