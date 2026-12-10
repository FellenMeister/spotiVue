<?php

namespace App\Modules\Dashboard\Transformers\Contracts;

interface ProfileTransformerInterface
{
    /**
     * @param  array<string, mixed>  $profile  Raw Spotify user profile.
     * @return array<string, mixed>
     */
    public function transform(array $profile): array;
}
