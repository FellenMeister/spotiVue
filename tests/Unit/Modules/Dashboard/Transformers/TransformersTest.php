<?php

namespace Tests\Unit\Modules\Dashboard\Transformers;

use App\Modules\Dashboard\Transformers\PlaylistTransformer;
use App\Modules\Dashboard\Transformers\ProfileTransformer;
use PHPUnit\Framework\TestCase;

class TransformersTest extends TestCase
{
    public function test_profile_is_trimmed(): void
    {
        $result = (new ProfileTransformer)->transform([
            'id' => 'leslie',
            'display_name' => 'Leslie',
            'email' => 'l@example.test',
            'country' => 'NL',
            'product' => 'premium',
            'followers' => ['total' => 12],
            'images' => [['url' => 'https://img.test/a.jpg']],
            'external_urls' => ['spotify' => 'https://open.spotify.test/user/leslie'],
            'uri' => 'ignored',
        ]);

        $this->assertSame([
            'id' => 'leslie',
            'displayName' => 'Leslie',
            'email' => 'l@example.test',
            'country' => 'NL',
            'product' => 'premium',
            'followers' => 12,
            'imageUrl' => 'https://img.test/a.jpg',
            'profileUrl' => 'https://open.spotify.test/user/leslie',
        ], $result);
    }

    public function test_profile_tolerates_missing_fields(): void
    {
        $result = (new ProfileTransformer)->transform(['id' => 'leslie']);

        $this->assertSame('leslie', $result['displayName']);
        $this->assertNull($result['imageUrl']);
        $this->assertNull($result['followers']);
    }

    public function test_playlist_is_trimmed(): void
    {
        $result = (new PlaylistTransformer)->transform([
            'id' => 'p1',
            'name' => 'Chill',
            'description' => 'Relax',
            'images' => [['url' => 'https://img.test/p.jpg']],
            'tracks' => ['total' => 42],
            'owner' => ['display_name' => 'Leslie', 'id' => 'leslie'],
            'public' => true,
            'external_urls' => ['spotify' => 'https://open.spotify.test/playlist/p1'],
        ]);

        $this->assertSame([
            'id' => 'p1',
            'name' => 'Chill',
            'description' => 'Relax',
            'imageUrl' => 'https://img.test/p.jpg',
            'trackCount' => 42,
            'owner' => 'Leslie',
            'isPublic' => true,
            'url' => 'https://open.spotify.test/playlist/p1',
        ], $result);
    }

    public function test_playlist_tolerates_missing_fields(): void
    {
        $result = (new PlaylistTransformer)->transform(['id' => 'p1', 'public' => null]);

        $this->assertSame('', $result['name']);
        $this->assertSame(0, $result['trackCount']);
        $this->assertFalse($result['isPublic']);
        $this->assertNull($result['imageUrl']);
    }
}
