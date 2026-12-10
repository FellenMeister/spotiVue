<?php

namespace App\Modules\Dashboard\Transformers;

use App\Modules\Dashboard\Transformers\Contracts\ProfileTransformerInterface;

readonly class ProfileTransformer implements ProfileTransformerInterface
{
    public function transform(array $profile): array
    {
        return [
            'id' => $profile['id'] ?? null,
            'displayName' => $profile['display_name'] ?? $profile['id'] ?? null,
            'email' => $profile['email'] ?? null,
            'country' => $profile['country'] ?? null,
            'product' => $profile['product'] ?? null,
            'followers' => $profile['followers']['total'] ?? null,
            'imageUrl' => $profile['images'][0]['url'] ?? null,
            'profileUrl' => $profile['external_urls']['spotify'] ?? null,
        ];
    }
}
