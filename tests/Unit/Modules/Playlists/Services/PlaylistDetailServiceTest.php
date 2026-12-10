<?php

namespace Tests\Unit\Modules\Playlists\Services;

use App\Modules\Dashboard\Transformers\PlaylistTransformer;
use App\Modules\Playlists\Services\MoodResolver;
use App\Modules\Playlists\Services\PlaylistDetailService;
use App\Modules\Playlists\Transformers\TrackTransformer;
use App\Webservices\Spotify\Contracts\SpotifyClientInterface;
use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\Repository;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\TestCase;

class PlaylistDetailServiceTest extends TestCase
{
    /** @var MockInterface&SpotifyClientInterface */
    private MockInterface $client;

    private PlaylistDetailService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = Mockery::mock(SpotifyClientInterface::class);
        $this->client->shouldReceive('getCurrentUser')->andReturn(['id' => 'u1']);
        $this->service = new PlaylistDetailService(
            $this->client,
            new PlaylistTransformer,
            new TrackTransformer,
            new MoodResolver(['chill' => ['lofi']]),
            new Repository(new ArrayStore),
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function item(string $id, string $artistId): array
    {
        return ['track' => ['id' => $id, 'name' => $id, 'artists' => [['id' => $artistId, 'name' => $artistId]], 'album' => []]];
    }

    public function test_returns_a_batch_with_next_offset_and_moods(): void
    {
        $this->client->shouldReceive('getPlaylistTracks')->with('p1', 100, 0)->once()
            ->andReturn(['items' => [$this->item('t1', 'a1'), $this->item('t2', 'a2')], 'next' => 'x', 'total' => 150]);
        $this->client->shouldReceive('getArtists')->once()->with(['a1', 'a2'])
            ->andReturn(['artists' => [['id' => 'a1', 'genres' => ['lofi']], ['id' => 'a2', 'genres' => []]]]);

        $batch = $this->service->getTrackBatch('p1', 0);

        $this->assertSame(150, $batch['total']);
        $this->assertSame(100, $batch['nextOffset']);
        $this->assertSame(['chill'], $batch['tracks'][0]['moods']);
        $this->assertSame([], $batch['tracks'][1]['moods']);
    }

    public function test_last_batch_has_no_next_offset(): void
    {
        $this->client->shouldReceive('getPlaylistTracks')->with('p1', 100, 100)->once()
            ->andReturn(['items' => [$this->item('t3', 'a1')], 'next' => null, 'total' => 101]);
        $this->client->shouldReceive('getArtists')->once()->andReturn(['artists' => [['id' => 'a1', 'genres' => []]]]);

        $this->assertNull($this->service->getTrackBatch('p1', 100)['nextOffset']);
    }

    public function test_liked_songs_use_saved_tracks_with_page_size_50(): void
    {
        $this->client->shouldNotReceive('getPlaylistTracks');
        $this->client->shouldReceive('getSavedTracks')->with(50, 50)->once()
            ->andReturn(['items' => [$this->item('t2', 'a1')], 'next' => 'x', 'total' => 120]);
        $this->client->shouldReceive('getArtists')->once()->andReturn(['artists' => [['id' => 'a1', 'genres' => []]]]);

        $batch = $this->service->getTrackBatch('liked', 50);

        $this->assertSame(100, $batch['nextOffset']);
        $this->assertCount(1, $batch['tracks']);
    }

    public function test_liked_songs_info_is_synthetic(): void
    {
        $this->client->shouldNotReceive('getPlaylist');
        $this->client->shouldReceive('getSavedTracks')->with(1, 0)->once()->andReturn(['total' => 51]);

        $info = $this->service->getPlaylistInfo('liked');

        $this->assertSame('Liked Songs', $info['name']);
        $this->assertSame(51, $info['trackCount']);
    }

    public function test_playlist_info_is_transformed(): void
    {
        $this->client->shouldReceive('getPlaylist')->with('p1')->once()->andReturn(['id' => 'p1', 'name' => 'Mix']);

        $this->assertSame('Mix', $this->service->getPlaylistInfo('p1')['name']);
    }

    public function test_a_batch_is_served_from_cache_the_second_time(): void
    {
        $this->client->shouldReceive('getPlaylistTracks')->once()->andReturn(['items' => [$this->item('t1', 'a1')], 'next' => null, 'total' => 1]);
        $this->client->shouldReceive('getArtists')->once()->andReturn(['artists' => [['id' => 'a1', 'genres' => []]]]);

        $this->service->getTrackBatch('p1', 0);
        $this->service->getTrackBatch('p1', 0);

        $this->assertTrue(true);
    }
}
