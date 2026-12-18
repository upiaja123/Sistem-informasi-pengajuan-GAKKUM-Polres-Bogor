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
            $signatureDataUri = $this->makeWhiteTransparentDataUri($bytes, $mime)
                ?? ('data:'.$mime.';base64,'.base64_encode($bytes));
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
        $stampDataUri = $this->loadStampDataUri();

        $pdf = Pdf::loadView('pdf.surat-keterangan', [
            'letter' => $letterData,
            'logoDataUri' => $logoDataUri,
            'stampDataUri' => $stampDataUri,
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

    private function loadStampDataUri(): ?string
    {
        // The official stamp asset is shipped as stample.png; keep stempel.* as fallback
        // for environments where the file was renamed manually.
        foreach (['stample.png', 'stempel.png'] as $filename) {
            $pngPath = public_path('images/logo/'.$filename);
            if (is_file($pngPath)) {
                $bytes = file_get_contents($pngPath);
                if (is_string($bytes) && $bytes !== '') {
                    return $this->makeWhiteTransparentDataUri($bytes, 'image/png', 240)
                        ?? ('data:image/png;base64,'.base64_encode($bytes));
                }
            }
        }

        foreach (['stample.svg', 'stempel.svg'] as $filename) {
            $svgPath = public_path('images/logo/'.$filename);
            if (is_file($svgPath)) {
                $bytes = file_get_contents($svgPath);
                if (is_string($bytes) && $bytes !== '') {
                    return 'data:image/svg+xml;base64,'.base64_encode($bytes);
                }
            }
        }

        return null;
    }

    /**
     * Downscale oversized images (max 420px wide) and convert near-white background
     * pixels into transparent alpha so the signature overlays cleanly on top of
     * the stamp layer inside DomPDF without high CPU or memory usage.
     */
    private function makeWhiteTransparentDataUri(string $bytes, string $mime, int $threshold = 235): ?string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagepng')) {
            return null;
        }

        $src = @imagecreatefromstring($bytes);
        if ($src === false) {
            return null;
        }

        $origWidth = imagesx($src);
        if ($origWidth > 420 && function_exists('imagescale')) {
            $scaled = @imagescale($src, 420);
            if ($scaled !== false) {
                imagedestroy($src);
                $src = $scaled;
            }
        }

        $width = imagesx($src);
        $height = imagesy($src);

        $dst = imagecreatetruecolor($width, $height);
        if ($dst === false) {
            imagedestroy($src);

            return null;
        }

        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = (127 << 24) | 0xFFFFFF;
        imagefill($dst, 0, 0, $transparent);

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $rgba = imagecolorat($src, $x, $y);
                $alpha = ($rgba & 0x7F000000) >> 24;
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;

                if ($alpha >= 120 || ($r >= $threshold && $g >= $threshold && $b >= $threshold)) {
                    imagesetpixel($dst, $x, $y, $transparent);
                } else {
                    imagesetpixel($dst, $x, $y, ($alpha << 24) | ($r << 16) | ($g << 8) | $b);
                }
            }
        }

        ob_start();
        imagepng($dst);
        $pngBytes = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        return is_string($pngBytes) && $pngBytes !== ''
            ? 'data:image/png;base64,'.base64_encode($pngBytes)
            : null;
    }
}
