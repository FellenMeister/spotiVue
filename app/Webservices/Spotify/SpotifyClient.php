<?php

namespace App\Webservices\Spotify;

use App\Webservices\AbstractClient;
use App\Webservices\Spotify\Contracts\SpotifyClientInterface;
use App\Webservices\Spotify\Middlewares\Contracts\SpotifyAuthorizationMiddlewareInterface;
use Illuminate\Http\Client\Factory as HttpFactory;

readonly class SpotifyClient extends AbstractClient implements SpotifyClientInterface
{
    public function __construct(
        HttpFactory $httpFactory,
        private SpotifyAuthorizationMiddlewareInterface $spotifyAuthorizationMiddleware,
        private string $apiUrl,
    ) {
        parent::__construct($httpFactory);
    }

    protected function baseUrl(): string
    {
        return $this->apiUrl;
    }

    protected function middlewares(): array
    {
        return [$this->spotifyAuthorizationMiddleware];
    }

    public function getCurrentUser(): array
    {
        return $this->call('me');
    }

    public function getCurrentUserPlaylists(int $limit, int $offset): array
    {
        return $this->call('me/playlists', options: ['limit' => $limit, 'offset' => $offset]);
    }

    public function getSavedTracks(int $limit, int $offset): array
    {
        return $this->call('me/tracks', options: ['limit' => $limit, 'offset' => $offset]);
    }

    public function getPlaylist(string $playlistId): array
    {
        return $this->call('playlists/'.rawurlencode($playlistId), options: ['fields' => 'id,name,description,images,owner,public,external_urls,tracks.total']);
    }

    public function getPlaylistTracks(string $playlistId, int $limit, int $offset): array
    {
        return $this->call('playlists/'.rawurlencode($playlistId).'/tracks', options: ['limit' => $limit, 'offset' => $offset]);
    }

    public function getArtists(array $artistIds): array
    {
        return $this->call('artists', options: ['ids' => implode(',', $artistIds)]);
    }
}
