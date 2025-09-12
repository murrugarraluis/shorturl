<?php

use App\Http\Controllers\ShortController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShortController::class, 'index']);
Route::post('shortener', [ShortController::class, 'store']);
Route::get('/r/{code}', [ShortController::class, 'redirect']);
