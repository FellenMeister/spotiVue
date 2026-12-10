<?php

namespace App\Modules\Dashboard\Services\Contracts;

use App\Webservices\Exceptions\ClientException;
use App\Webservices\Spotify\Exceptions\SpotifyAuthenticationException;

interface DashboardServiceInterface
{
    /**
     * @return array<string, mixed>
     *
     * @throws ClientException
     * @throws SpotifyAuthenticationException
     */
    public function getProfile(): array;

    /**
     * Fetch all playlists of the current user.
     *
     * @return array<int, array<string, mixed>>
     *
     * @throws ClientException
     * @throws SpotifyAuthenticationException
     */
    public function getPlaylists(): array;
}
