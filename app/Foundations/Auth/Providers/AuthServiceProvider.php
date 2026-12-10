<?php

namespace App\Foundations\Auth\Providers;

use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register the Auth foundation services.
     *
     * The login helper and its Spotify dependencies are bound in SpotifyServiceProvider.
     */
    public function register(): void
    {
        //
    }
}
