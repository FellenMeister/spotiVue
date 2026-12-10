<?php

namespace Tests\Unit\Modules\Playlists\Transformers;

use App\Modules\Playlists\Transformers\TrackTransformer;
use PHPUnit\Framework\TestCase;

class TrackTransformerTest extends TestCase
{
    public function test_transforms_item(): void
    {
        $result = (new TrackTransformer)->transform(['added_at' => 'x', 'track' => [
            'id' => 't1', 'name' => 'Song', 'duration_ms' => 5,
            'artists' => [['name' => 'A'], ['name' => 'B']],
            'album' => ['name' => 'Alb', 'release_date' => '2003', 'images' => [['url' => 'img']]],
            'external_urls' => ['spotify' => 'url'],
        ]], ['rock']);

        $this->assertSame('t1', $result['id']);
        $this->assertSame(['A', 'B'], $result['artists']);
        $this->assertSame(2003, $result['releaseYear']);
        $this->assertSame('2000s', $result['decade']);
        $this->assertSame(['rock'], $result['genres']);
    }

    public function test_skips_local_and_missing_tracks(): void
    {
        $transformer = new TrackTransformer;

        $this->assertNull($transformer->transform(['track' => null], []));
        $this->assertNull($transformer->transform(['track' => ['id' => 'x', 'is_local' => true]], []));
    }

    public function test_unknown_release_date_gives_null_decade(): void
    {
        $result = (new TrackTransformer)->transform(['track' => ['id' => 't', 'album' => []]], []);

        $this->assertNull($result['decade']);
    }
}
