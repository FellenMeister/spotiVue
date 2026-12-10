<?php

namespace App\Webservices\Spotify\Middlewares\Contracts;

use Psr\Http\Message\RequestInterface;

interface SpotifyAuthorizationMiddlewareInterface
{
    public function __invoke(RequestInterface $request): RequestInterface;
}
