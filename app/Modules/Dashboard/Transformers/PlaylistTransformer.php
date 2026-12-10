<?php

namespace App\Modules\Dashboard\Transformers;

use App\Modules\Dashboard\Transformers\Contracts\PlaylistTransformerInterface;

readonly class PlaylistTransformer implements PlaylistTransformerInterface
{
    public function transform(array $playlist): array
    {
        return [
            'id' => $playlist['id'] ?? null,
            'name' => $playlist['name'] ?? '',
            'description' => $playlist['description'] ?? null,
            'imageUrl' => $playlist['images'][0]['url'] ?? null,
            'trackCount' => $playlist['tracks']['total'] ?? $playlist['items']['total'] ?? 0,
            'owner' => $playlist['owner']['display_name'] ?? $playlist['owner']['id'] ?? null,
            'isPublic' => (bool) ($playlist['public'] ?? false),
            'url' => $playlist['external_urls']['spotify'] ?? null,
        ];
    }
}
