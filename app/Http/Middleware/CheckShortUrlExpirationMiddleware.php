<?php

namespace App\Http\Middleware;

use App\Models\ShortUrl;
use Closure;
use Illuminate\Http\Request;

class CheckShortUrlExpirationMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        /** @var ShortUrl $shortUrl */
        $shortUrl = $request->route('code');

        if ($shortUrl->expires_at && $shortUrl->expires_at->isPast()) {
            abort(410, __('shortener.expired'));
        }

        return $next($request);
    }
}
