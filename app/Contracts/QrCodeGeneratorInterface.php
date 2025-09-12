<?php
namespace App\Contracts;

interface QrCodeGeneratorInterface
{
    public function generate(string $url, string $type): string;
}
