<?php

namespace App\Providers;

use App\Adapters\SimpleQrCodeAdapter;
use App\Contracts\QrCodeGeneratorInterface;
use App\Models\ShortUrl;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use SimpleSoftwareIO\QrCode\Generator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(QrCodeGeneratorInterface::class, function ($app) {
            return new SimpleQrCodeAdapter(new Generator());
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::bind('code', function (string $value) {
            return ShortUrl::where('code', $value)->firstOrFail();
        });
    }
}
