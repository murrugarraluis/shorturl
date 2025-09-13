<?php

namespace App\Http\Controllers;

use App\Exceptions\UnsafeUrlException;
use App\Http\Requests\ShortUrlStoreRequest;
use App\Services\QrCodeService;
use App\Services\ShortUrlService;
use App\Services\UrlSafetyService;

class ShortController extends Controller
{
    protected ShortUrlService $shortUrlService;

    protected QrCodeService $qrCodeService;

    protected UrlSafetyService $urlSafetyService;

    public function __construct(
        ShortUrlService $shortUrlService,
        QrCodeService $qrCodeService,
        UrlSafetyService $urlSafetyService
    ) {
        $this->shortUrlService = $shortUrlService;
        $this->qrCodeService = $qrCodeService;
        $this->urlSafetyService = $urlSafetyService;
    }

    public function index()
    {
        return view('home');
    }

    public function store(ShortUrlStoreRequest $request)
    {
        $url = $request->input('url');
        try {
            $this->urlSafetyService->validateOrFail($url);

            $shortUrlModel = $this->shortUrlService->create($url);
            $shortUrl = $this->shortUrlService->generateShortUrl($shortUrlModel);
            $qrCode = $this->qrCodeService->generate($shortUrl);
            $qrCodePng = $this->qrCodeService->generate($shortUrl, 'png');

            return redirect()
                ->route('home')
                ->with(compact('shortUrlModel','shortUrl', 'qrCode', 'qrCodePng'));
        } catch (UnsafeUrlException $e) {
            return back()->withErrors(['url' => $e->getMessage()]);
        }
    }

    public function redirectToOriginalURL($code)
    {
        $short = $this->shortUrlService->getShortUrlByCode($code);

        return redirect($short->original_url);
    }
}
