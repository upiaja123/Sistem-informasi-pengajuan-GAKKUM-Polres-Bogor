<?php

namespace App\Services\Pdf;

use App\Contracts\LetterRenderer;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Storage;

class DompdfLetterRenderer implements LetterRenderer
{
    public function render(array $letterData): string
    {
        $signatureDataUri = null;
        $sigPath = $letterData['signature_image_path'] ?? null;

        if (is_string($sigPath) && $sigPath !== '' && Storage::disk('private')->exists($sigPath)) {
            $bytes = Storage::disk('private')->get($sigPath);
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->buffer($bytes) ?: 'image/png';
            $signatureDataUri = 'data:'.$mime.';base64,'.base64_encode($bytes);
        }

        $qrDataUri = null;
        if (! empty($letterData['verification_url'])) {
            $options = new QROptions([
                'outputInterface' => QRMarkupSVG::class,
                'eccLevel' => EccLevel::M,
                'outputBase64' => true,
            ]);
            $qrDataUri = (new QRCode($options))->render((string) $letterData['verification_url']);
        }

        $logoDataUri = $this->loadMonochromeLogoDataUri();

        $pdf = Pdf::loadView('pdf.surat-keterangan', [
            'letter' => $letterData,
            'logoDataUri' => $logoDataUri,
            'signatureDataUri' => $signatureDataUri,
            'qrDataUri' => $qrDataUri,
        ]);

        $pdf->setPaper('a4', 'portrait');
        $pdf->setOption('isRemoteEnabled', false);
        $pdf->setOption('isHtml5ParserEnabled', true);

        return $pdf->output();
    }

    private function loadMonochromeLogoDataUri(): ?string
    {
        $logoPath = public_path('images/logo/polri.png');
        if (! is_file($logoPath)) {
            return null;
        }

        if (function_exists('imagecreatefrompng') && function_exists('imagefilter')) {
            $img = @imagecreatefrompng($logoPath);
            if ($img !== false) {
                imagealphablending($img, false);
                imagesavealpha($img, true);
                imagefilter($img, IMG_FILTER_GRAYSCALE);
                imagefilter($img, IMG_FILTER_CONTRAST, -25);

                ob_start();
                imagepng($img);
                $pngBytes = ob_get_clean();
                imagedestroy($img);

                if (is_string($pngBytes) && $pngBytes !== '') {
                    return 'data:image/png;base64,'.base64_encode($pngBytes);
                }
            }
        }

        $bytes = file_get_contents($logoPath);

        return is_string($bytes) ? 'data:image/png;base64,'.base64_encode($bytes) : null;
    }
}
