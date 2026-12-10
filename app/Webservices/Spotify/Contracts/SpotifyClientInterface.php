<?php

namespace App\Webservices\Spotify\Contracts;

interface SpotifyClientInterface
{
    /**
     * @return array<string, mixed>
     */
    public function getCurrentUser(): array;
}
