<?php
namespace App\Adapters;

use App\Contracts\QrCodeGeneratorInterface;
use SimpleSoftwareIO\QrCode\Generator;

class SimpleQrCodeAdapter implements QrCodeGeneratorInterface
{
    public function __construct(private readonly Generator $qrCode)
    {
    }

    public function generate(string $url): string
    {
        return $this->qrCode->size(200)->generate($url);
    }
}
