<?php

namespace Tests\Feature\Modules\Dashboard;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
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

    public function test_dashboard_endpoints_require_login(): void
    {
        $this->getJson('/api/dashboard/profile')->assertUnauthorized();
        $this->getJson('/api/dashboard/playlists')->assertUnauthorized();
    }

    public function test_profile_returns_transformed_user(): void
    {
        Http::fake(['api.spotify.com/v1/me' => Http::response(['id' => 'leslie', 'display_name' => 'Leslie'])]);

        $this->withSession($this->authenticatedSession())
            ->getJson('/api/dashboard/profile')
            ->assertOk()
            ->assertJson(['id' => 'leslie', 'displayName' => 'Leslie']);

        Http::assertSent(fn ($request) => $request->header('Authorization') === ['Bearer access']);
    }

    public function test_playlists_returns_transformed_playlists(): void
    {
        Http::fake([
            'api.spotify.com/v1/me/tracks*' => Http::response(['items' => [], 'total' => 12]),
            'api.spotify.com/v1/me/playlists*' => Http::response([
                'items' => [['id' => 'p1', 'name' => 'Chill', 'tracks' => ['total' => 3]]],
                'next' => null,
            ]),
        ]);

        $this->withSession($this->authenticatedSession())
            ->getJson('/api/dashboard/playlists')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.id', 'liked')
            ->assertJsonPath('0.name', 'Liked Songs')
            ->assertJsonPath('0.trackCount', 12)
            ->assertJsonPath('1.name', 'Chill')
            ->assertJsonPath('1.trackCount', 3);
    }

    public function test_spotify_failure_returns_bad_gateway(): void
    {
        Http::fake(['api.spotify.com/*' => Http::response(['error' => 'boom'], 500)]);

        $this->withSession($this->authenticatedSession())
            ->getJson('/api/dashboard/playlists')
            ->assertStatus(502);
    }

    public function test_auth_status_reflects_session(): void
    {
        $this->getJson('/api/auth/status')->assertOk()->assertJson(['authenticated' => false]);

        $this->withSession($this->authenticatedSession())
            ->getJson('/api/auth/status')
            ->assertOk()
            ->assertJson(['authenticated' => true]);
    }
}
