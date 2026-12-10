<?php

namespace App\Providers;

use App\Foundations\Auth\AuthServiceProvider;
use App\Modules\Dashboard\DashboardServiceProvider;
use App\Modules\Playlists\PlaylistsServiceProvider;
use App\Webservices\Spotify\SpotifyServiceProvider;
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
        $this->app->register(DashboardServiceProvider::class);
        $this->app->register(PlaylistsServiceProvider::class);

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
