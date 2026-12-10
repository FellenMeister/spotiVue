<?php

namespace App\Webservices\Spotify\Contracts;

interface SpotifyClientInterface
{
    /**
     * @return array<string, mixed>
     */
    public function getCurrentUser(): array;

    /**
     * @return array<string, mixed>
     */
    public function getCurrentUserPlaylists(int $limit, int $offset): array;
}
