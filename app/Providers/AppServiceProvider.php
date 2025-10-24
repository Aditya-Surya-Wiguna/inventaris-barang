<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Pemeliharaan;
use App\Observers\PemeliharaanObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Pemeliharaan::observe(PemeliharaanObserver::class);
    }
}
