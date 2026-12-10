<?php

namespace App\Modules\Playlists\Services;

use App\Modules\Playlists\Services\Contracts\MoodResolverInterface;

readonly class MoodResolver implements MoodResolverInterface
{
    /**
     * @param  array<string, array<int, string>>  $moodKeywords  Mood name => genre keywords.
     */
    public function __construct(private array $moodKeywords) {}

    public function resolve(array $genres): array
    {
        $moods = [];

        foreach ($this->moodKeywords as $mood => $keywords) {
            foreach ($genres as $genre) {
                foreach ($keywords as $keyword) {
                    if (str_contains(strtolower($genre), strtolower($keyword))) {
                        $moods[] = $mood;

                        continue 3;
                    }
                }
            }
        }

        return $moods;
    }
}
