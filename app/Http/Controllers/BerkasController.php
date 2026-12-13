<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Services\PrivateDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BerkasController extends Controller
{
    public function __construct(
        private readonly PrivateDocumentService $documentService
    ) {}

    public function download(Request $request, Berkas $berkas): StreamedResponse
    {
        $berkas->loadMissing('pengajuan');
        Gate::authorize('download', $berkas);

        return $this->documentService->downloadBerkas($berkas, $request->user());
    }
}
