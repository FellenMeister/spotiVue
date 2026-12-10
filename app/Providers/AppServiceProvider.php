<?php

namespace App\Providers;

use App\Foundations\Auth\Providers\AuthServiceProvider;
use App\Webservices\Spotify\Providers\SpotifyServiceProvider;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Foundations
        $this->app->register(AuthServiceProvider::class);

        // Modules

        // Clients
        $this->app->register(SpotifyServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
