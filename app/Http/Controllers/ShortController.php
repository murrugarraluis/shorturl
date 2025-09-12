<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShortUrlStoreRequest;
use App\Models\ShortUrl;
use App\Services\ShortUrlService;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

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

        $shortUrl = url("/r/{$short->code}");

        $qrCode = QrCode::size(200)->generate($shortUrl);

        return view('home', [
            'shortUrl' => $shortUrl,
            'qrCode' => $qrCode
        ]);
    }

    public function redirect($code)
    {
        $short = $this->service->getShortUrlByCode($code);
        return redirect($short->original_url);
    }
}
