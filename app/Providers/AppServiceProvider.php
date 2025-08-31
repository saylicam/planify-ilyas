<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Langue & fuseau pour toute l’app
        App::setLocale(config('app.locale', 'fr'));
        Carbon::setLocale(config('app.locale', 'fr'));
        date_default_timezone_set(config('app.timezone', 'Europe/Brussels'));
    }
}
