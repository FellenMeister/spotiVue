<?php

namespace App\Modules\Playlists\Services;

use App\Modules\Dashboard\Transformers\Contracts\PlaylistTransformerInterface;
use App\Modules\Playlists\Services\Contracts\MoodResolverInterface;
use App\Modules\Playlists\Services\Contracts\PlaylistDetailServiceInterface;
use App\Modules\Playlists\Transformers\Contracts\TrackTransformerInterface;
use App\Webservices\Spotify\Contracts\SpotifyClientInterface;
use Illuminate\Contracts\Cache\Repository as CacheRepository;

readonly class PlaylistDetailService implements PlaylistDetailServiceInterface
{
    private const int PLAYLIST_PAGE_SIZE = 100;

    /** Maximum page size of the saved tracks endpoint. */
    private const int SAVED_TRACKS_PAGE_SIZE = 50;

    private const int ARTIST_BATCH_SIZE = 50;

    private const int CACHE_TTL_SECONDS = 1800;

    public function __construct(
        private SpotifyClientInterface $spotifyClient,
        private PlaylistTransformerInterface $playlistTransformer,
        private TrackTransformerInterface $trackTransformer,
        private MoodResolverInterface $moodResolver,
        private CacheRepository $cacheRepository,
    ) {}

    public function getPlaylistInfo(string $playlistId): array
    {
        if ($playlistId === self::LIKED_SONGS_ID) {
            return [
                'id' => self::LIKED_SONGS_ID,
                'name' => 'Liked Songs',
                'description' => null,
                'imageUrl' => null,
                'trackCount' => (int) ($this->spotifyClient->getSavedTracks(1, 0)['total'] ?? 0),
                'owner' => null,
                'isPublic' => false,
                'url' => null,
            ];
        }

        return $this->playlistTransformer->transform($this->spotifyClient->getPlaylist($playlistId));
    }

    public function getTrackBatch(string $playlistId, int $offset): array
    {
        // Playlists can be private, so the cache is scoped per Spotify user.
        $userId = (string) ($this->spotifyClient->getCurrentUser()['id'] ?? '');
        $cacheKey = sprintf('playlist_tracks.%s.%s.%d', $userId, $playlistId, $offset);

        /** @var array{tracks: array<int, array<string, mixed>>, total: int, nextOffset: int|null} $batch */
        $batch = $this->cacheRepository->remember(
            $cacheKey,
            self::CACHE_TTL_SECONDS,
            fn (): array => $this->buildBatch($playlistId, $offset),
        );

        // Moods are resolved after the cache so mapping changes apply immediately.
        $batch['tracks'] = array_map(
            fn (array $track): array => $track + ['moods' => $this->moodResolver->resolve($track['genres'])],
            $batch['tracks'],
        );

        return $batch;
    }

    /**
     * @return array{tracks: array<int, array<string, mixed>>, total: int, nextOffset: int|null}
     */
    private function buildBatch(string $playlistId, int $offset): array
    {
        $isLikedSongs = $playlistId === self::LIKED_SONGS_ID;
        $pageSize = $isLikedSongs ? self::SAVED_TRACKS_PAGE_SIZE : self::PLAYLIST_PAGE_SIZE;
        $response = $isLikedSongs
            ? $this->spotifyClient->getSavedTracks($pageSize, $offset)
            : $this->spotifyClient->getPlaylistTracks($playlistId, $pageSize, $offset);

        $items = array_values(array_filter($response['items'] ?? [], is_array(...)));
        $genresByArtist = $this->getArtistGenres($this->collectArtistIds($items));

        $tracks = [];

        foreach ($items as $item) {
            $track = $this->trackTransformer->transform($item, $this->genresForItem($item, $genresByArtist));

            if ($track !== null) {
                $tracks[] = $track;
            }
        }

        return [
            'tracks' => $tracks,
            'total' => (int) ($response['total'] ?? 0),
            'nextOffset' => ($response['next'] ?? null) === null || $items === [] ? null : $offset + $pageSize,
        ];
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<int, string>
     */
    private function artistIdsOf(array $item): array
    {
        $track = $item['track'] ?? $item['item'] ?? null;

        if (! is_array($track)) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn (mixed $artist): ?string => is_array($artist) && is_string($artist['id'] ?? null) ? $artist['id'] : null,
            $track['artists'] ?? [],
        )));
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, string>
     */
    private function collectArtistIds(array $items): array
    {
        $ids = [];

        foreach ($items as $item) {
            foreach ($this->artistIdsOf($item) as $artistId) {
                $ids[$artistId] = $artistId;
            }
        }

        return array_values($ids);
    }

    /**
     * @param  array<string, mixed>  $item
     * @param  array<string, array<int, string>>  $genresByArtist
     * @return array<int, string>
     */
    private function genresForItem(array $item, array $genresByArtist): array
    {
        $genres = [];

        foreach ($this->artistIdsOf($item) as $artistId) {
            foreach ($genresByArtist[$artistId] ?? [] as $genre) {
                $genres[$genre] = $genre;
            }
        }

        $genres = array_values($genres);
        sort($genres);

        return $genres;
    }

    /**
     * Genres per artist ID. Cached per artist, so artists are shared between playlists.
     *
     * @param  array<int, string>  $artistIds
     * @return array<string, array<int, string>>
     */
    private function getArtistGenres(array $artistIds): array
    {
        $keys = [];

        foreach ($artistIds as $artistId) {
            $keys['artist_genres.'.$artistId] = $artistId;
        }

        /** @var array<string, array<int, string>|null> $cached */
        $cached = $this->cacheRepository->many(array_keys($keys));
        $genresByArtist = [];
        $missing = [];

        foreach ($keys as $key => $artistId) {
            if (is_array($cached[$key] ?? null)) {
                $genresByArtist[$artistId] = $cached[$key];
            } else {
                $missing[] = $artistId;
            }
        }

        foreach (array_chunk($missing, self::ARTIST_BATCH_SIZE) as $batch) {
            $toCache = [];

            foreach ($this->spotifyClient->getArtists($batch)['artists'] ?? [] as $artist) {
                if (is_array($artist) && is_string($artist['id'] ?? null)) {
                    $genres = array_values(array_filter($artist['genres'] ?? [], is_string(...)));
                    $genresByArtist[$artist['id']] = $genres;
                    $toCache['artist_genres.'.$artist['id']] = $genres;
                }
            }

            $this->cacheRepository->putMany($toCache, self::CACHE_TTL_SECONDS);
        }

        return $genresByArtist;
    }
}
