<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShortUrlStoreRequest;
use App\Models\ShortUrl;
use App\Services\ShortUrlService;

class ShortController extends Controller
{
    protected ShortUrlService $service;

    public function __construct(ShortUrlService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return view('home');
    }

    public function store(ShortUrlStoreRequest $request)
    {
        $short = $this->service->create($request->input('url'));

        return view('home', [
            'shortUrl' => url("/r/{$short->code}")
        ]);
    }

    public function redirect($code)
    {
        $short = ShortUrl::where('code', $code)->firstOrFail();
        return redirect($short->original_url);
    }
}
