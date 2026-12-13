<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penandatangan;
use App\Services\AuditLogger;
use App\Services\SignerProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PenandatanganController extends Controller
{
    public function __construct(
        private readonly SignerProfileService $signerService,
        private readonly AuditLogger $auditLogger
    ) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Penandatangan::class);

        $signers = Penandatangan::query()
            ->orderByDesc('is_active')
            ->latest()
            ->get();

        return view('admin.penandatangan.index', compact('signers'));
    }

    public function create(): View
    {
        Gate::authorize('create', Penandatangan::class);

        return view('admin.penandatangan.create', [
            'defaultJabatanBlok' => Penandatangan::DEFAULT_JABATAN_BLOK,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Penandatangan::class);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'pangkat' => ['required', 'string', 'max:100'],
            'nrp' => ['required', 'string', 'max:50'],
            'jabatan_blok' => ['required', 'string', 'max:1000'],
            'valid_from' => ['required', 'date'],
            'valid_to' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'signature_image' => ['required', 'file', 'max:2048'],
        ]);

        $this->signerService->createAndActivate(
            $request->user(),
            $data,
            $request->file('signature_image')
        );

        return redirect()->route('admin.penandatangan.index')
            ->with('success', 'Profil penandatangan baru berhasil diaktifkan. Profil sebelumnya dinonaktifkan.');
    }

    public function show(Penandatangan $penandatangan): View
    {
        Gate::authorize('view', $penandatangan);

        return view('admin.penandatangan.show', [
            'signer' => $penandatangan,
        ]);
    }

    public function edit(Penandatangan $penandatangan): View
    {
        Gate::authorize('update', $penandatangan);

        return view('admin.penandatangan.edit', [
            'signer' => $penandatangan,
        ]);
    }

    public function update(Request $request, Penandatangan $penandatangan): RedirectResponse
    {
        Gate::authorize('update', $penandatangan);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'pangkat' => ['required', 'string', 'max:100'],
            'nrp' => ['required', 'string', 'max:50'],
            'jabatan_blok' => ['required', 'string', 'max:1000'],
            'valid_from' => ['required', 'date'],
            'valid_to' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'signature_image' => ['nullable', 'file', 'max:2048'],
        ]);

        $this->signerService->update(
            $request->user(),
            $penandatangan,
            $data,
            $request->file('signature_image')
        );

        return redirect()->route('admin.penandatangan.index')
            ->with('success', 'Profil penandatangan berhasil diperbarui.');
    }

    public function activate(Request $request, Penandatangan $penandatangan): RedirectResponse
    {
        Gate::authorize('activate', $penandatangan);

        $this->signerService->activate($request->user(), $penandatangan);

        return redirect()->route('admin.penandatangan.index')
            ->with('success', 'Profil penandatangan berhasil diaktifkan.');
    }

    public function destroy(Request $request, Penandatangan $penandatangan): RedirectResponse
    {
        Gate::authorize('delete', $penandatangan);

        $this->signerService->delete($request->user(), $penandatangan);

        return redirect()->route('admin.penandatangan.index')
            ->with('success', 'Profil penandatangan berhasil dihapus.');
    }

    public function showSignature(Request $request, Penandatangan $penandatangan): StreamedResponse
    {
        Gate::authorize('viewSignature', $penandatangan);

        if (! Storage::disk('private')->exists($penandatangan->signature_image_path)) {
            abort(404, 'Gambar tanda tangan tidak ditemukan.');
        }

        $this->auditLogger->log('signature_image_viewed', $request->user(), $penandatangan);

        return Storage::disk('private')->response($penandatangan->signature_image_path);
    }
}
