<?php

namespace App\Webservices\Spotify\Helpers\Contracts;

use App\Webservices\Spotify\Exceptions\SpotifyAuthenticationException;

interface SpotifyAuthHelperInterface
{
    /**
     * Create and store a state value in the session and return the Spotify authorize URL.
     */
    public function getAuthorizationUrl(): string;

    /**
     * Validate the state, exchange the code for tokens and store them in the session.
     *
     * @throws SpotifyAuthenticationException
     */
    public function handleCallback(?string $code, ?string $state): void;

    /**
     * Return a valid access token, refreshing it when it is (almost) expired.
     * Returns null when there is no session or the refresh failed.
     */
    public function getValidAccessToken(): ?string;

    public function isAuthenticated(): bool;

    public function logout(): void;
}
