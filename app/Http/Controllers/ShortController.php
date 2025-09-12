<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShortUrlStoreRequest;
use App\Services\QrCodeService;
use App\Services\ShortUrlService;

class ShortController extends Controller
{
    protected ShortUrlService $shortUrlService;
    protected QrCodeService $qrCodeService;

    public function __construct(
        ShortUrlService $shortUrlService,
        QrCodeService $qrCodeService
    ) {
        $this->shortUrlService = $shortUrlService;
        $this->qrCodeService = $qrCodeService;
    }

    public function index()
    {
        return view('home');
    }

    public function store(ShortUrlStoreRequest $request)
    {
        $shortUrl = $this->shortUrlService->generateShortUrl($request->input('url'));
        $qrCode = $this->qrCodeService->generate($shortUrl);
        $qrCodePng = $this->qrCodeService->generate($shortUrl, 'png');

        return redirect()
            ->route('home')
            ->with(compact('shortUrl', 'qrCode','qrCodePng'));
    }

    public function redirectToOriginalURL($code)
    {
        $short = $this->shortUrlService->getShortUrlByCode($code);
        return redirect($short->original_url);
    }
}
