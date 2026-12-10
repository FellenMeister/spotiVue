<?php

namespace App\Modules\Playlists\Services\Contracts;

use App\Webservices\Exceptions\ClientException;
use App\Webservices\Spotify\Exceptions\SpotifyAuthenticationException;

interface PlaylistDetailServiceInterface
{
    /** Reserved ID of the virtual playlist with the saved tracks of the user. */
    public const string LIKED_SONGS_ID = 'liked';

    /**
     * Playlist information without its tracks.
     *
     * @return array<string, mixed>
     *
     * @throws ClientException
     * @throws SpotifyAuthenticationException
     */
    public function getPlaylistInfo(string $playlistId): array;

    /**
     * One batch of tracks (including genres, decade and moods), starting at the given offset.
     * `nextOffset` is null for the last batch.
     *
     * @return array{tracks: array<int, array<string, mixed>>, total: int, nextOffset: int|null}
     *
     * @throws ClientException
     * @throws SpotifyAuthenticationException
     */
    public function getTrackBatch(string $playlistId, int $offset): array;
}
