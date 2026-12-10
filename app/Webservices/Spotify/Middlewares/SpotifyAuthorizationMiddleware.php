<?php

namespace App\Webservices\Spotify\Middlewares;

use App\Webservices\Spotify\Exceptions\SpotifyAuthenticationException;
use App\Webservices\Spotify\Helpers\Contracts\SpotifyAuthHelperInterface;
use App\Webservices\Spotify\Middlewares\Contracts\SpotifyAuthorizationMiddlewareInterface;
use Psr\Http\Message\RequestInterface;

readonly class SpotifyAuthorizationMiddleware implements SpotifyAuthorizationMiddlewareInterface
{
    public function __construct(private SpotifyAuthHelperInterface $spotifyAuthHelper) {}

    public function __invoke(RequestInterface $request): RequestInterface
    {
        $token = $this->spotifyAuthHelper->getValidAccessToken();

        if ($token === null) {
            throw new SpotifyAuthenticationException('Not authenticated with Spotify.');
        }

        return $request->withHeader('Authorization', 'Bearer '.$token);
    }
}
