<?php

namespace App\Modules\Dashboard\Services;

use App\Modules\Dashboard\Services\Contracts\DashboardServiceInterface;
use App\Modules\Dashboard\Transformers\Contracts\PlaylistTransformerInterface;
use App\Modules\Dashboard\Transformers\Contracts\ProfileTransformerInterface;
use App\Modules\Playlists\Services\Contracts\PlaylistDetailServiceInterface;
use App\Webservices\Exceptions\ClientException;
use App\Webservices\Spotify\Contracts\SpotifyClientInterface;

readonly class DashboardService implements DashboardServiceInterface
{
    private const int PAGE_SIZE = 50;

    /** Safety limit against endless paging (50 * 200 = 10.000 playlists). */
    private const int MAX_PAGES = 200;

    public function __construct(
        private SpotifyClientInterface $spotifyClient,
        private ProfileTransformerInterface $profileTransformer,
        private PlaylistTransformerInterface $playlistTransformer,
    ) {}

    public function getProfile(): array
    {
        return $this->profileTransformer->transform($this->spotifyClient->getCurrentUser());
    }

    public function getPlaylists(): array
    {
        $likedSongs = $this->getLikedSongsPlaylist();
        $playlists = $likedSongs === null ? [] : [$likedSongs];

        for ($page = 0; $page < self::MAX_PAGES; $page++) {
            $response = $this->spotifyClient->getCurrentUserPlaylists(self::PAGE_SIZE, $page * self::PAGE_SIZE);
            $items = $response['items'] ?? [];

            foreach ($items as $item) {
                // Spotify can return null entries for unavailable playlists.
                if (is_array($item)) {
                    $playlists[] = $this->playlistTransformer->transform($item);
                }
            }

            if (($response['next'] ?? null) === null || $items === []) {
                break;
            }
        }

        return $playlists;
    }

    /**
     * The saved tracks as a virtual playlist, or null when they cannot be read
     * (e.g. a session without the user-library-read scope).
     *
     * @return array<string, mixed>|null
     */
    private function getLikedSongsPlaylist(): ?array
    {
        try {
            $total = (int) ($this->spotifyClient->getSavedTracks(1, 0)['total'] ?? 0);
        } catch (ClientException) {
            return null;
        }

        return [
            'id' => PlaylistDetailServiceInterface::LIKED_SONGS_ID,
            'name' => 'Liked Songs',
            'description' => null,
            'imageUrl' => null,
            'trackCount' => $total,
            'owner' => null,
            'isPublic' => false,
            'url' => null,
        ];
    }
}
