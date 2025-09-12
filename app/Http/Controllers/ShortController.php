<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;

class ShortController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function store(Request $request)
    {
        $request->validate([
            'url' => 'required|url|max:2000'
        ]);

        $code = ShortUrl::generateUniqueCode();
        $short = ShortUrl::create([
            'code' => $code,
            'original_url' => $request->url,
        ]);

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
