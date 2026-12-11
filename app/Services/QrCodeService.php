<?php

namespace App\Services;

use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class QrCodeService
{
    public function png(string $data, int $size = 400): string
    {
        return $this->write($data, $size)->getString();
    }

    public function dataUri(string $data, int $size = 400): string
    {
        return $this->write($data, $size)->getDataUri();
    }

    private function write(string $data, int $size)
    {
        $qrCode = new QrCode(
            data: $data,
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: $size,
            margin: 16,
        );

        return (new PngWriter)->write($qrCode);
    }
}
