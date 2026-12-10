<?php

namespace App\Webservices\Spotify\Contracts;

interface SpotifyAccountsClientInterface
{
    public function getAuthorizeUrl(string $state): string;

    /**
     * @return array<string, mixed>
     */
    public function requestToken(string $code): array;

    /**
     * @return array<string, mixed>
     */
    public function refreshToken(string $refreshToken): array;
}
