<?php

namespace Tests\Unit\Modules\Playlists\Services;

use App\Modules\Playlists\Services\MoodResolver;
use PHPUnit\Framework\TestCase;

class MoodResolverTest extends TestCase
{
    public function test_maps_genres_to_moods_by_keyword(): void
    {
        $resolver = new MoodResolver(['chill' => ['lofi'], 'party' => ['dance']]);

        $this->assertSame(['chill', 'party'], $resolver->resolve(['Dance Pop', 'lofi beats']));
        $this->assertSame([], $resolver->resolve(['metal']));
    }
}
