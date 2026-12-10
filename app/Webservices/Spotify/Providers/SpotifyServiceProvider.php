<?php

namespace App\Webservices\Spotify\Providers;

use App\Webservices\Spotify\Contracts\SpotifyAccountsClientInterface;
use App\Webservices\Spotify\Contracts\SpotifyClientInterface;
use App\Webservices\Spotify\Helpers\Contracts\SpotifyAuthHelperInterface;
use App\Webservices\Spotify\Helpers\SpotifyAuthHelper;
use App\Webservices\Spotify\Middlewares\Contracts\SpotifyAuthorizationMiddlewareInterface;
use App\Webservices\Spotify\Middlewares\SpotifyAuthorizationMiddleware;
use App\Webservices\Spotify\SpotifyAccountsClient;
use App\Webservices\Spotify\SpotifyClient;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\ServiceProvider;

class SpotifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SpotifyAuthHelperInterface::class, SpotifyAuthHelper::class);
        $this->app->bind(SpotifyAuthorizationMiddlewareInterface::class, SpotifyAuthorizationMiddleware::class);

        $this->app->bind(
            SpotifyAccountsClientInterface::class,
            fn (Application $app): SpotifyAccountsClient => new SpotifyAccountsClient(
                $app->make(HttpFactory::class),
                (string) config('spotify.accounts_url'),
                (string) config('spotify.client_id'),
                (string) config('spotify.client_secret'),
                (string) config('spotify.redirect_uri'),
                (array) config('spotify.scopes'),
            )
        );

        $this->app->bind(
            SpotifyClientInterface::class,
            fn (Application $app): SpotifyClient => new SpotifyClient(
                $app->make(HttpFactory::class),
                $app->make(SpotifyAuthorizationMiddlewareInterface::class),
                (string) config('spotify.api_url'),
            )
        );
    }
}
