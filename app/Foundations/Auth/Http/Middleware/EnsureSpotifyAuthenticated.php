<?php

namespace App\Foundations\Auth\Http\Middleware;

use App\Webservices\Spotify\Helpers\Contracts\SpotifyAuthHelperInterface;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

readonly class EnsureSpotifyAuthenticated
{
    public function __construct(private SpotifyAuthHelperInterface $spotifyAuthHelper) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->spotifyAuthHelper->isAuthenticated()) {
            return new JsonResponse(['message' => 'Unauthenticated.'], 401);
        }

        return $next($request);
    }
}
