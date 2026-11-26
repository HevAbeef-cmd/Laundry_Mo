<?php

namespace App\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeService
{
    /**
     * Generate SVG QR code for given URL or string.
     */
    public function generateSvg(string $data, int $size = 180): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel' => EccLevel::L,
            'addQuietzone' => false,
            'outputBase64' => false,
            'scale' => 4,
        ]);

        $qrcode = new QRCode($options);
        return $qrcode->render($data);
    }

    /**
     * Generate Base64 SVG data URI for embedding directly in img tags.
     */
    public function generateDataUri(string $data): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel' => EccLevel::L,
            'addQuietzone' => false,
            'outputBase64' => true,
            'scale' => 4,
        ]);

        $qrcode = new QRCode($options);
        return $qrcode->render($data);
    }
}
