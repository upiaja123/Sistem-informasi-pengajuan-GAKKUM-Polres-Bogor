<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuratController extends Controller
{
    public function index(Request $request): View
    {
        $surats = Surat::query()
            ->with('pengajuan')
            ->whereHas('pengajuan', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->latest('tanggal_terbit')
            ->paginate(12);

        return view('user.surat.index', compact('surats'));
    }
}
