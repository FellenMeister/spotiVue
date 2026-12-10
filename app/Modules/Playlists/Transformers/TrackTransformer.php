<?php

namespace App\Modules\Playlists\Transformers;

use App\Modules\Playlists\Transformers\Contracts\TrackTransformerInterface;

readonly class TrackTransformer implements TrackTransformerInterface
{
    public function transform(array $item, array $genres): ?array
    {
        $track = $item['track'] ?? $item['item'] ?? null;

        if (! is_array($track) || ! is_string($track['id'] ?? null) || ($track['is_local'] ?? false)) {
            return null;
        }

        $year = $this->parseYear($track['album']['release_date'] ?? null);

        return [
            'id' => $track['id'],
            'title' => $track['name'] ?? '',
            'artists' => array_values(array_filter(array_map(
                static fn (mixed $artist): ?string => is_array($artist) ? ($artist['name'] ?? null) : null,
                $track['artists'] ?? [],
            ))),
            'album' => $track['album']['name'] ?? null,
            'imageUrl' => $track['album']['images'][0]['url'] ?? null,
            'durationMs' => (int) ($track['duration_ms'] ?? 0),
            'releaseYear' => $year,
            'decade' => $year === null ? null : intdiv($year, 10) * 10 .'s',
            'genres' => $genres,
            'url' => $track['external_urls']['spotify'] ?? null,
            'addedAt' => $item['added_at'] ?? null,
        ];
    }

    private function parseYear(mixed $releaseDate): ?int
    {
        if (! is_string($releaseDate) || preg_match('/^\d{4}/', $releaseDate, $matches) !== 1) {
            return null;
        }

        return (int) $matches[0];
    }
}
