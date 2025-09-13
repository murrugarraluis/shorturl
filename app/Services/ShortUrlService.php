<?php

namespace App\Services;

use App\Models\ShortUrl;
use Illuminate\Support\Str;

class ShortUrlService
{
    public function __construct()
    {
    }

    private function generateUniqueCode(int $length = 6): string
    {
        return Str::random($length);
    }

    public function create(string $originalUrl): ShortUrl
    {
        $code = $this->generateUniqueCode();

        return ShortUrl::create([
            'code' => $code,
            'original_url' => $originalUrl,
            'expires_at' => now()->addMinutes(15),
        ]);
    }

    public function generateShortUrl(ShortUrl $shortUrl): string
    {
        return url("/r/{$shortUrl->code}");
    }

    public function getShortUrlByCode(string $code): ShortUrl
    {
        return ShortUrl::where('code', $code)->firstOrFail();
    }
}
