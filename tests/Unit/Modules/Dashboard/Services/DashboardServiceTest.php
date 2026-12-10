<?php

namespace Tests\Unit\Modules\Dashboard\Services;

use App\Modules\Dashboard\Services\DashboardService;
use App\Modules\Dashboard\Transformers\PlaylistTransformer;
use App\Modules\Dashboard\Transformers\ProfileTransformer;
use App\Webservices\Exceptions\ClientException;
use App\Webservices\Spotify\Contracts\SpotifyClientInterface;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\TestCase;

class DashboardServiceTest extends TestCase
{
    private MockInterface&SpotifyClientInterface $spotifyClient;

    private DashboardService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->spotifyClient = Mockery::mock(SpotifyClientInterface::class);
        $this->service = new DashboardService($this->spotifyClient, new ProfileTransformer, new PlaylistTransformer);
        $this->spotifyClient->shouldReceive('getSavedTracks')->with(1, 0)->andReturn(['total' => 7])->byDefault();
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_get_profile_transforms_spotify_user(): void
    {
        $this->spotifyClient->shouldReceive('getCurrentUser')->andReturn(['id' => 'leslie', 'display_name' => 'Leslie']);

        $this->assertSame('Leslie', $this->service->getProfile()['displayName']);
    }

    public function test_get_playlists_pages_until_next_is_null(): void
    {
        $this->spotifyClient->shouldReceive('getCurrentUserPlaylists')->with(50, 0)->once()->andReturn([
            'items' => [['id' => 'a', 'name' => 'A'], null],
            'next' => 'https://api.spotify.test/next',
        ]);
        $this->spotifyClient->shouldReceive('getCurrentUserPlaylists')->with(50, 50)->once()->andReturn([
            'items' => [['id' => 'b', 'name' => 'B']],
            'next' => null,
        ]);

        $playlists = $this->service->getPlaylists();

        $this->assertSame(['liked', 'a', 'b'], array_column($playlists, 'id'));
        $this->assertSame(7, $playlists[0]['trackCount']);
    }

    public function test_get_playlists_stops_on_empty_page(): void
    {
        $this->spotifyClient->shouldReceive('getCurrentUserPlaylists')->once()->andReturn([
            'items' => [],
            'next' => 'https://api.spotify.test/next',
        ]);

        $this->assertSame(['liked'], array_column($this->service->getPlaylists(), 'id'));
    }

    public function test_liked_songs_are_left_out_when_they_cannot_be_read(): void
    {
        $this->spotifyClient->shouldReceive('getSavedTracks')->with(1, 0)->andThrow(new ClientException('forbidden'));
        $this->spotifyClient->shouldReceive('getCurrentUserPlaylists')->once()->andReturn([
            'items' => [['id' => 'a', 'name' => 'A']],
            'next' => null,
        ]);

        $this->assertSame(['a'], array_column($this->service->getPlaylists(), 'id'));
    }
}
