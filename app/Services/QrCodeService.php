<?php

namespace App\Services;

use App\Contracts\QrCodeGeneratorInterface;

class QrCodeService
{
    public function __construct(private readonly QrCodeGeneratorInterface $qrCodeGenerator)
    {
    }
    public function generate(string $url): string
    {
        return $this->qrCodeGenerator->generate($url);
    }
}
