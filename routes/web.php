<?php

use App\Http\Controllers\ShortController;
use App\Http\Middleware\CheckShortUrlExpirationMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShortController::class, 'index'])->name('home');
Route::post('/', [ShortController::class, 'store'])->name('shortener');
Route::get('/r/{code}', [ShortController::class, 'redirectToOriginalURL'])
    ->middleware(CheckShortUrlExpirationMiddleware::class);
