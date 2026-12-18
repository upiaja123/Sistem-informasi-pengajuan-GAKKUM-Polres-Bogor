<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penandatangan;
use App\Models\Pengajuan;
use App\Models\Surat;
use App\Services\DuplicateDetectionService;
use App\Services\LetterIssuanceService;
use App\Services\LetterNumberService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SuratIssuanceController extends Controller
{
    public function __construct(
        private readonly LetterIssuanceService $issuanceService,
        private readonly LetterNumberService $letterNumberService,
        private readonly DuplicateDetectionService $duplicateDetectionService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('verify', Pengajuan::class);

        $status = (string) $request->query('status', '');
        $from = (string) $request->query('from', '');
        $to = (string) $request->query('to', '');

        $query = Surat::with('pengajuan')->latest('tanggal_terbit');

        if ($status !== '') {
            $query->where('status', $status);
        }
        if ($from !== '') {
            $query->whereDate('tanggal_terbit', '>=', $from);
        }
        if ($to !== '') {
            $query->whereDate('tanggal_terbit', '<=', $to);
        }

        $surats = $query->paginate(20)->withQueryString();

        return view('admin.surat.index', compact('surats', 'status', 'from', 'to'));
    }

    public function create(Pengajuan $pengajuan): View
    {
        Gate::authorize('verify', $pengajuan);

        if ($pengajuan->status !== Pengajuan::STATUS_SIAP_TERBIT) {
            abort(422, 'Pengajuan belum berstatus siap_terbit.');
        }

        $activeSigners = Penandatangan::where('is_active', true)->get();
        $previewNomor = $this->letterNumberService->previewNextNumber(Carbon::today());
        $duplicateWarnings = $this->duplicateDetectionService->detect($pengajuan);

        return view('admin.surat.create', [
            'pengajuan' => $pengajuan,
            'activeSigners' => $activeSigners,
            'previewNomor' => $previewNomor,
            'previewData' => null,
            'duplicateWarnings' => $duplicateWarnings,
        ]);
    }

    public function preview(Request $request, Pengajuan $pengajuan): View
    {
        Gate::authorize('verify', $pengajuan);

        if ($pengajuan->status !== Pengajuan::STATUS_SIAP_TERBIT) {
            abort(422, 'Pengajuan belum berstatus siap_terbit.');
        }

        $data = $this->validateLetterForm($request);
        $signer = Penandatangan::where('is_active', true)->findOrFail($data['penandatangan_id']);
        $activeSigners = Penandatangan::where('is_active', true)->get();
        $previewData = $this->issuanceService->buildPreviewData($pengajuan, $data, $signer);
        $duplicateWarnings = $this->duplicateDetectionService->detect($pengajuan, $data);

        return view('admin.surat.create', [
            'pengajuan' => $pengajuan,
            'activeSigners' => $activeSigners,
            'previewNomor' => $previewData['nomor_surat'],
            'previewData' => $previewData,
            'formInput' => $data,
            'duplicateWarnings' => $duplicateWarnings,
        ]);
    }

    public function store(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        Gate::authorize('verify', $pengajuan);

        $data = $this->validateLetterForm($request);
        $signer = Penandatangan::where('is_active', true)->findOrFail($data['penandatangan_id']);

        $surat = $this->issuanceService->issue($pengajuan, $request->user(), $data, $signer);

        return redirect()->route('admin.pengajuan.show', $pengajuan)
            ->with('success', "Surat berhasil diterbitkan dengan nomor {$surat->nomor_surat}.");
    }

    public function revoke(Request $request, Surat $surat): RedirectResponse
    {
        Gate::authorize('revoke', $surat);

        $data = $request->validate([
            'revoke_reason' => ['required', 'string', 'max:2000'],
        ]);

        $this->issuanceService->revoke($surat, $request->user(), $data['revoke_reason']);

        return back()->with('success', 'Surat berhasil dicabut.');
    }

    public function destroy(Request $request, Surat $surat): RedirectResponse
    {
        Gate::authorize('delete', $surat);

        $nomorSurat = $surat->nomor_surat;
        $this->issuanceService->delete($surat, $request->user());

        return redirect()->route('admin.surat.index')
            ->with('success', "Surat {$nomorSurat} berhasil dihapus. Pengajuan terkait dikembalikan ke status siap terbit.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateLetterForm(Request $request): array
    {
        $currentYear = (int) date('Y');

        return $request->validate([
            'tanggal_surat' => ['required', 'date'],
            'penandatangan_id' => ['required', 'exists:penandatangan,id'],
            'nama_pemilik' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:1000'],
            'no_pol' => [
                'required',
                'string',
                'max:20',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $normalized = Pengajuan::normalizePlate((string) $value);
                    if (! preg_match('/^[A-Z]{1,2}\d{1,4}[A-Z]{1,3}$/', $normalized)) {
                        $fail('Format nomor polisi tidak valid.');
                    }
                },
            ],
            'jenis' => ['required', Rule::in(['R2', 'R4', 'lainnya'])],
            'merk' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'digits:4', "between:1950,{$currentYear}"],
            'warna' => ['required', 'string', 'max:60'],
            'nomor_rangka' => ['required', 'string', 'max:100'],
            'nomor_mesin' => ['required', 'string', 'max:100'],
            'nomor_bpkb' => ['nullable', 'string', 'max:100'],
            'duplicate_confirmed' => ['nullable', 'boolean'],
            'duplicate_reason' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
