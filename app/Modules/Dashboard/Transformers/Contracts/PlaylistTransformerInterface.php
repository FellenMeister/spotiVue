<?php

namespace App\Modules\Dashboard\Transformers\Contracts;

interface PlaylistTransformerInterface
{
    /**
     * @param  array<string, mixed>  $playlist  Raw Spotify playlist.
     * @return array<string, mixed>
     */
    public function transform(array $playlist): array;
}
