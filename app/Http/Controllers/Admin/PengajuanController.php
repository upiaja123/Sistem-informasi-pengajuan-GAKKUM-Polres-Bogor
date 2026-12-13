<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PemeriksaanRegister;
use App\Models\Pengajuan;
use App\Services\DuplicateDetectionService;
use App\Services\PengajuanWorkflowService;
use App\Services\PrivateDocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengajuanController extends Controller
{
    public function __construct(
        private readonly PengajuanWorkflowService $workflowService,
        private readonly PrivateDocumentService $documentService,
        private readonly DuplicateDetectionService $duplicateDetectionService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Pengajuan::class);

        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', 'latest');

        $query = Pengajuan::with('user');

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $normalizedPlate = Pengajuan::normalizePlate($search);
            $query->where(function ($q) use ($search, $normalizedPlate) {
                $q->where('nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('nomor_pengajuan', 'like', "%{$search}%")
                    ->orWhere('no_pol', 'like', "%{$normalizedPlate}%");
            });
        }

        match ($sort) {
            'oldest' => $query->oldest(),
            'no_pol' => $query->orderBy('no_pol'),
            default => $query->latest(),
        };

        $pengajuans = $query->paginate(20)->withQueryString();

        return view('admin.pengajuan.index', compact('pengajuans', 'status', 'search', 'sort'));
    }

    public function show(Pengajuan $pengajuan): View
    {
        Gate::authorize('view', $pengajuan);

        $pengajuan->load(['user', 'berkas', 'pemeriksaanRegisters.checker']);
        $duplicateWarnings = $this->duplicateDetectionService->detect($pengajuan);

        return view('admin.pengajuan.show', compact('pengajuan', 'duplicateWarnings'));
    }

    public function requestRevision(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        Gate::authorize('verify', $pengajuan);

        $data = $request->validate([
            'catatan_perbaikan' => ['required', 'string', 'max:2000'],
        ]);

        $this->workflowService->requestRevision($pengajuan, $request->user(), $data['catatan_perbaikan']);

        return back()->with('success', 'Permintaan perbaikan berkas telah dikirim ke pemohon.');
    }

    public function startVerification(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        Gate::authorize('verify', $pengajuan);

        $this->workflowService->markInVerification($pengajuan, $request->user());

        return back()->with('success', 'Pengajuan masuk tahap verifikasi & pemeriksaan register.');
    }

    public function storeRegisterCheck(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        Gate::authorize('verify', $pengajuan);

        $data = $request->validate([
            'hasil' => ['required', Rule::in([
                PemeriksaanRegister::HASIL_TERDAFTAR,
                PemeriksaanRegister::HASIL_TIDAK_TERDAFTAR,
            ])],
            'sistem_diperiksa' => ['required', 'string', 'max:255'],
            'tanggal_pemeriksaan' => ['required', 'date', 'before_or_equal:today'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'bukti_pemeriksaan' => ['nullable', 'file', 'max:5120'],
        ]);

        $this->workflowService->recordRegisterCheck(
            $pengajuan,
            $request->user(),
            $data,
            $request->file('bukti_pemeriksaan')
        );

        $msg = $data['hasil'] === PemeriksaanRegister::HASIL_TERDAFTAR
            ? 'Hasil pemeriksaan dicatat: Terdaftar dalam register kecelakaan. Pengajuan ditolak.'
            : 'Hasil pemeriksaan dicatat: Tidak terdaftar. Pengajuan siap diterbitkan suratnya.';

        return back()->with('success', $msg);
    }

    public function downloadRegisterEvidence(Request $request, PemeriksaanRegister $pemeriksaanRegister): StreamedResponse
    {
        Gate::authorize('verify', Pengajuan::class);

        return $this->documentService->downloadRegisterEvidence($pemeriksaanRegister, $request->user());
    }
}
