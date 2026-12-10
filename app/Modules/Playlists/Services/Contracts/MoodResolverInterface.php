<?php

namespace App\Modules\Playlists\Services\Contracts;

interface MoodResolverInterface
{
    /**
     * @param  array<int, string>  $genres
     * @return array<int, string>
     */
    public function resolve(array $genres): array;
}
