<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $stnkCount = $user->pengajuans()->count();
        $activeCount = $user->pengajuans()->whereIn('status', [
            Pengajuan::STATUS_DIAJUKAN,
            Pengajuan::STATUS_PERBAIKAN_BERKAS,
            Pengajuan::STATUS_DALAM_VERIFIKASI,
            Pengajuan::STATUS_SIAP_TERBIT,
        ])->count();
        $issuedCount = $user->pengajuans()->where('status', Pengajuan::STATUS_DITERBITKAN)->count();
        $stnkTerbaru = $user->pengajuans()->latest()->take(5)->get();

        return view('user.dashboard', compact('stnkCount', 'activeCount', 'issuedCount', 'stnkTerbaru'));
    }
}
