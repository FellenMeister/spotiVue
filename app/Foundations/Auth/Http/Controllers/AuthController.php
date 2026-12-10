<?php

namespace App\Foundations\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Webservices\Exceptions\ClientException;
use App\Webservices\Spotify\Contracts\SpotifyClientInterface;
use App\Webservices\Spotify\Exceptions\SpotifyAuthenticationException;
use App\Webservices\Spotify\Helpers\Contracts\SpotifyAuthHelperInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function __construct(
        private readonly SpotifyAuthHelperInterface $spotifyAuthHelper,
        private readonly SpotifyClientInterface $spotifyClient,
    ) {}

    public function redirect(): RedirectResponse
    {
        return new RedirectResponse($this->spotifyAuthHelper->getAuthorizationUrl());
    }

    public function callback(Request $request): RedirectResponse
    {
        if ($request->query('error') !== null) {
            return new RedirectResponse('/?error=access_denied');
        }

        try {
            $this->spotifyAuthHelper->handleCallback(
                $request->query('code'),
                $request->query('state'),
            );
        } catch (SpotifyAuthenticationException) {
            return new RedirectResponse('/?error=login_failed');
        }

        return new RedirectResponse('/');
    }

    public function status(): JsonResponse
    {
        return new JsonResponse(['authenticated' => $this->spotifyAuthHelper->isAuthenticated()]);
    }

    public function me(): JsonResponse
    {
        if (! $this->spotifyAuthHelper->isAuthenticated()) {
            return new JsonResponse(['message' => 'Unauthenticated.'], 401);
        }

        try {
            return new JsonResponse($this->spotifyClient->getCurrentUser());
        } catch (SpotifyAuthenticationException|ClientException) {
            return new JsonResponse(['message' => 'Unauthenticated.'], 401);
        }
    }

    public function logout(): Response
    {
        $this->spotifyAuthHelper->logout();

        return new Response(status: 204);
    }
}
