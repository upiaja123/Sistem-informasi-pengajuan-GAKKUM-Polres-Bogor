<?php

namespace App\Services\Security;

use App\Contracts\MalwareScanner;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Symfony\Component\Process\Process;

class ClamAvScanner implements MalwareScanner
{
    public function __construct(
        private readonly BasicMagicBytesScanner $fallbackScanner
    ) {}

    public function scan(UploadedFile $file): void
    {
        $this->fallbackScanner->scan($file);

        $binary = (string) config('lantas.clamav_binary', 'clamdscan');
        $path = $file->getRealPath();

        if (! $path) {
            throw new RuntimeException('Lokasi berkas tidak valid.');
        }

        $process = new Process([$binary, '--no-summary', $path]);
        $process->setTimeout(30);
        $process->run();

        // Exit code 0 = clean, 1 = infected, 2 = error
        if ($process->getExitCode() === 1) {
            throw new RuntimeException('Berkas ditolak karena terdeteksi malware.');
        }

        if (! $process->isSuccessful()) {
            throw new RuntimeException('Layanan pemindai malware tidak tersedia (fail-closed).');
        }
    }
}
