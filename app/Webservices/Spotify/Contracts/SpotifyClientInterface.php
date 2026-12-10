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

    /**
     * The saved ("liked") tracks of the current user, max 50 per page.
     *
     * @return array<string, mixed>
     */
    public function getSavedTracks(int $limit, int $offset): array;

    /**
     * @return array<string, mixed>
     */
    public function getPlaylist(string $playlistId): array;

    /**
     * @return array<string, mixed>
     */
    public function getPlaylistTracks(string $playlistId, int $limit, int $offset): array;

    /**
     * @param  array<int, string>  $artistIds  Maximum 50 IDs.
     * @return array<string, mixed>
     */
    public function getArtists(array $artistIds): array;
}
