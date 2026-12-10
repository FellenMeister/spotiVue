<?php

namespace App\Modules\Playlists\Transformers\Contracts;

interface TrackTransformerInterface
{
    /**
     * @param  array<string, mixed>  $item  Raw Spotify playlist item.
     * @param  array<int, string>  $genres  Genres of the track's artists.
     * @return array<string, mixed>|null Null when the item is not a regular (non-local) track.
     */
    public function transform(array $item, array $genres): ?array;
}
