<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Berkas;
use App\Models\Pengajuan;
use App\Services\AuditLogger;
use App\Services\PengajuanWorkflowService;
use App\Services\PrivateDocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengajuanController extends Controller
{
    public function __construct(
        private readonly PrivateDocumentService $documentService,
        private readonly AuditLogger $auditLogger,
        private readonly PengajuanWorkflowService $workflowService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Pengajuan::class);

        $pengajuans = Pengajuan::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('user.pengajuan.index', compact('pengajuans'));
    }

    public function create(): View
    {
        Gate::authorize('create', Pengajuan::class);

        return view('user.pengajuan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Pengajuan::class);

        $currentYear = (int) date('Y');
        $validated = $request->validate([
            'nama_pemilik' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16'],
            'alamat' => ['required', 'string', 'max:1000'],
            'no_hp' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'no_pol' => [
                'required',
                'string',
                'max:20',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $normalized = Pengajuan::normalizePlate((string) $value);
                    if (! preg_match('/^[A-Z]{1,2}\d{1,4}[A-Z]{1,3}$/', $normalized)) {
                        $fail('Format nomor polisi tidak valid (contoh: F-2280-FKO atau F 2280 FKO).');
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
            'consent' => ['accepted'],
            Berkas::TYPE_TILANG => ['required', 'file', 'max:5120'],
            Berkas::TYPE_BPKB => ['required', 'file', 'max:5120'],
            Berkas::TYPE_KTP => ['required', 'file', 'max:5120'],
            Berkas::TYPE_KK => ['required', 'file', 'max:5120'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'digits' => 'Kolom :attribute harus terdiri dari :digits digit angka.',
            'email' => 'Format alamat email tidak valid.',
            'max' => 'Ukuran atau panjang :attribute melebihi batas maksimal.',
            'consent.accepted' => 'Anda harus menyetujui pernyataan pemrosesan data pribadi.',
        ], [
            'nama_pemilik' => 'Nama Pemilik',
            'nik' => 'NIK',
            'alamat' => 'Alamat',
            'no_hp' => 'No. HP / WhatsApp',
            'email' => 'Email',
            'no_pol' => 'Nomor Polisi',
            'jenis' => 'Jenis Kendaraan',
            'merk' => 'Merk',
            'tipe' => 'Tipe',
            'tahun' => 'Tahun',
            'warna' => 'Warna',
            'nomor_rangka' => 'Nomor Rangka',
            'nomor_mesin' => 'Nomor Mesin',
            'nomor_bpkb' => 'Nomor BPKB',
            Berkas::TYPE_TILANG => 'Surat Tidak Terdaftar Tilang',
            Berkas::TYPE_BPKB => 'Foto BPKB',
            Berkas::TYPE_KTP => 'Foto KTP',
            Berkas::TYPE_KK => 'Foto KK',
        ]);

        $user = $request->user();
        $normalizedPlate = Pengajuan::normalizePlate($validated['no_pol']);

        $pengajuan = DB::transaction(function () use ($validated, $normalizedPlate, $user, $request) {
            $pengajuan = Pengajuan::create([
                'nomor_pengajuan' => 'REG-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'user_id' => $user->id,
                'nama_pemilik' => trim($validated['nama_pemilik']),
                'nik' => $validated['nik'],
                'nik_hash' => Pengajuan::hashNik($validated['nik']),
                'alamat' => trim($validated['alamat']),
                'no_hp' => trim($validated['no_hp']),
                'email' => strtolower(trim($validated['email'])),
                'no_pol' => $normalizedPlate,
                'jenis' => $validated['jenis'],
                'merk' => strtoupper(trim($validated['merk'])),
                'tipe' => strtoupper(trim($validated['tipe'])),
                'tahun' => (int) $validated['tahun'],
                'warna' => trim($validated['warna']),
                'nomor_rangka' => strtoupper(trim($validated['nomor_rangka'])),
                'nomor_mesin' => strtoupper(trim($validated['nomor_mesin'])),
                'nomor_bpkb' => isset($validated['nomor_bpkb']) ? strtoupper(trim($validated['nomor_bpkb'])) : null,
                'status' => Pengajuan::STATUS_DIAJUKAN,
            ]);

            foreach (Berkas::REQUIRED_TYPES as $docType) {
                $this->documentService->storePengajuanDocument(
                    $pengajuan,
                    $docType,
                    $request->file($docType),
                    $user
                );
            }

            $this->auditLogger->log('pengajuan_created', $user, $pengajuan, [
                'nomor_pengajuan' => $pengajuan->nomor_pengajuan,
                'status' => $pengajuan->status,
            ]);

            return $pengajuan;
        });

        return redirect()->route('user.pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan berhasil dikirim beserta 4 dokumen persyaratan.');
    }

    public function show(Pengajuan $pengajuan): View
    {
        Gate::authorize('view', $pengajuan);

        $pengajuan->load('berkas');

        return view('user.pengajuan.show', compact('pengajuan'));
    }

    public function edit(Pengajuan $pengajuan): View
    {
        Gate::authorize('update', $pengajuan);

        $pengajuan->load('berkas');

        return view('user.pengajuan.edit', compact('pengajuan'));
    }

    public function update(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        Gate::authorize('update', $pengajuan);

        $currentYear = (int) date('Y');
        $validated = $request->validate([
            'nama_pemilik' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16'],
            'alamat' => ['required', 'string', 'max:1000'],
            'no_hp' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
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
            Berkas::TYPE_TILANG => ['nullable', 'file', 'max:5120'],
            Berkas::TYPE_BPKB => ['nullable', 'file', 'max:5120'],
            Berkas::TYPE_KTP => ['nullable', 'file', 'max:5120'],
            Berkas::TYPE_KK => ['nullable', 'file', 'max:5120'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($validated, $pengajuan, $user, $request) {
            $pengajuan->update([
                'nama_pemilik' => trim($validated['nama_pemilik']),
                'nik' => $validated['nik'],
                'nik_hash' => Pengajuan::hashNik($validated['nik']),
                'alamat' => trim($validated['alamat']),
                'no_hp' => trim($validated['no_hp']),
                'email' => strtolower(trim($validated['email'])),
                'no_pol' => Pengajuan::normalizePlate($validated['no_pol']),
                'jenis' => $validated['jenis'],
                'merk' => strtoupper(trim($validated['merk'])),
                'tipe' => strtoupper(trim($validated['tipe'])),
                'tahun' => (int) $validated['tahun'],
                'warna' => trim($validated['warna']),
                'nomor_rangka' => strtoupper(trim($validated['nomor_rangka'])),
                'nomor_mesin' => strtoupper(trim($validated['nomor_mesin'])),
                'nomor_bpkb' => isset($validated['nomor_bpkb']) ? strtoupper(trim($validated['nomor_bpkb'])) : null,
            ]);

            foreach (Berkas::REQUIRED_TYPES as $docType) {
                if ($request->hasFile($docType)) {
                    $this->documentService->storePengajuanDocument(
                        $pengajuan,
                        $docType,
                        $request->file($docType),
                        $user
                    );
                }
            }

            if ($pengajuan->status === Pengajuan::STATUS_PERBAIKAN_BERKAS) {
                $this->workflowService->resubmit($pengajuan, $user);
            } else {
                $this->auditLogger->log('pengajuan_updated', $user, $pengajuan);
            }
        });

        return redirect()->route('user.pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan berhasil diperbarui dan diajukan kembali.');
    }

    public function uploadBerkas(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        Gate::authorize('uploadDocument', $pengajuan);

        $request->validate([
            'jenis' => ['required', Rule::in(Berkas::REQUIRED_TYPES)],
            'berkas' => ['required', 'file', 'max:5120'],
        ]);

        $this->documentService->storePengajuanDocument(
            $pengajuan,
            (string) $request->input('jenis'),
            $request->file('berkas'),
            $request->user()
        );

        return back()->with('success', 'Dokumen berhasil diunggah.');
    }
}
