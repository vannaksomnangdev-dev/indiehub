<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Hosts like Railway end HTTPS at their proxy. Make sure the links and
        // assets Laravel generates use https:// in production (no mixed content).
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
