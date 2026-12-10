<?php

namespace Tests\Feature\Modules\Playlists;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PlaylistControllerTest extends TestCase
{
    /**
     * @return array<string, mixed>
     */
    private function authenticatedSession(): array
    {
        return [
            'spotify.access_token' => 'access',
            'spotify.refresh_token' => 'refresh',
            'spotify.expires_at' => time() + 3600,
        ];
    }

    public function test_requires_login(): void
    {
        $this->getJson('/api/dashboard/playlists/p1')->assertUnauthorized();
        $this->getJson('/api/dashboard/playlists/p1/tracks')->assertUnauthorized();
    }

    public function test_returns_playlist_info(): void
    {
        Http::fake(['api.spotify.com/v1/playlists/p1?*' => Http::response(['id' => 'p1', 'name' => 'Mix'])]);

        $this->withSession($this->authenticatedSession())
            ->getJson('/api/dashboard/playlists/p1')
            ->assertOk()
            ->assertJsonPath('name', 'Mix');
    }

    public function test_returns_a_batch_of_tracks_with_genres_decade_and_moods(): void
    {
        Http::fake([
            'api.spotify.com/v1/me' => Http::response(['id' => 'leslie']),
            'api.spotify.com/v1/playlists/p1/tracks*' => Http::response([
                'items' => [
                    ['added_at' => '2024-01-01T00:00:00Z', 'track' => [
                        'id' => 't1', 'name' => 'Song', 'duration_ms' => 1000,
                        'artists' => [['id' => 'a1', 'name' => 'Artist']],
                        'album' => ['name' => 'Album', 'release_date' => '1994-05-01'],
                    ]],
                    ['track' => ['id' => null, 'is_local' => true]],
                ],
                'next' => 'https://api.spotify.com/next',
                'total' => 250,
            ]),
            'api.spotify.com/v1/artists*' => Http::response(['artists' => [['id' => 'a1', 'genres' => ['lo-fi beats']]]]),
        ]);

        $this->withSession($this->authenticatedSession())
            ->getJson('/api/dashboard/playlists/p1/tracks?offset=100')
            ->assertOk()
            ->assertJsonPath('total', 250)
            ->assertJsonPath('nextOffset', 200)
            ->assertJsonCount(1, 'tracks')
            ->assertJsonPath('tracks.0.decade', '1990s')
            ->assertJsonPath('tracks.0.genres', ['lo-fi beats'])
            ->assertJsonPath('tracks.0.moods', ['chill']);

        Http::assertSent(fn ($request) => str_contains($request->url(), 'playlists/p1/tracks') && $request['offset'] === 100);
    }

    public function test_liked_songs_are_served_as_a_playlist(): void
    {
        Http::fake([
            'api.spotify.com/v1/me' => Http::response(['id' => 'leslie']),
            'api.spotify.com/v1/me/tracks*' => Http::response([
                'items' => [['track' => ['id' => 't1', 'name' => 'Song', 'artists' => [['id' => 'a1', 'name' => 'A']], 'album' => []]]],
                'next' => null,
                'total' => 1,
            ]),
            'api.spotify.com/v1/artists*' => Http::response(['artists' => [['id' => 'a1', 'genres' => []]]]),
        ]);

        $session = $this->withSession($this->authenticatedSession());

        $session->getJson('/api/dashboard/playlists/liked')
            ->assertOk()
            ->assertJsonPath('name', 'Liked Songs')
            ->assertJsonPath('trackCount', 1);

        $session->getJson('/api/dashboard/playlists/liked/tracks')
            ->assertOk()
            ->assertJsonPath('nextOffset', null)
            ->assertJsonCount(1, 'tracks');
    }

    public function test_spotify_failure_returns_bad_gateway(): void
    {
        Http::fake(['api.spotify.com/*' => Http::response(['error' => 'boom'], 500)]);

        $this->withSession($this->authenticatedSession())
            ->getJson('/api/dashboard/playlists/p1/tracks')
            ->assertStatus(502);
    }
}
