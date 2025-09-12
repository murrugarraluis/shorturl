<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    public function __construct()
    {
    }
    public function generate(string $url)
    {
        return QrCode::size(200)->generate($url);
    }
}
