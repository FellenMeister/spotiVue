<?php

namespace Tests\Feature\Foundations\Auth;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'spotify.client_id' => 'id',
            'spotify.client_secret' => 'secret',
            'spotify.redirect_uri' => 'http://localhost/api/auth/spotify/callback',
        ]);
    }

    public function test_redirect_goes_to_spotify_and_stores_state(): void
    {
        $response = $this->get('/api/auth/spotify/redirect');

        $response->assertRedirectContains('https://accounts.spotify.com/authorize?');
        $state = session('spotify.state');
        $this->assertNotEmpty($state);
        $this->assertStringContainsString('state='.$state, $response->headers->get('Location'));
    }

    public function test_full_login_flow(): void
    {
        Http::fake([
            'accounts.spotify.com/api/token' => Http::response([
                'access_token' => 'access', 'refresh_token' => 'refresh', 'expires_in' => 3600,
            ]),
            'api.spotify.com/v1/me' => Http::response(['id' => 'leslie']),
        ]);

        $this->withSession(['spotify.state' => 'abc'])
            ->get('/api/auth/spotify/callback?code=thecode&state=abc')
            ->assertRedirect('/');

        $this->getJson('/api/auth/me')->assertOk()->assertJson(['id' => 'leslie']);

        Http::assertSent(fn ($request) => $request->url() === 'https://api.spotify.com/v1/me'
            && $request->header('Authorization') === ['Bearer access']);
    }

    public function test_callback_with_wrong_state_fails(): void
    {
        $this->withSession(['spotify.state' => 'abc'])
            ->get('/api/auth/spotify/callback?code=thecode&state=wrong')
            ->assertRedirect('/?error=login_failed');
    }

    public function test_me_requires_login(): void
    {
        $this->getJson('/api/auth/me')->assertUnauthorized();
    }

    public function test_logout_clears_session(): void
    {
        $this->withSession([
            'spotify.access_token' => 'access',
            'spotify.user' => ['id' => 'leslie'],
        ])->post('/api/auth/logout')->assertNoContent();

        $this->getJson('/api/auth/me')->assertUnauthorized();
    }
}
