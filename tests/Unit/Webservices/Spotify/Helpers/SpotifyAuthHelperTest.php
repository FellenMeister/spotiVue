<?php

namespace Tests\Unit\Webservices\Spotify\Helpers;

use App\Webservices\Exceptions\ClientException;
use App\Webservices\Spotify\Contracts\SpotifyAccountsClientInterface;
use App\Webservices\Spotify\Exceptions\SpotifyAuthenticationException;
use App\Webservices\Spotify\Helpers\SpotifyAuthHelper;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\TestCase;

class SpotifyAuthHelperTest extends TestCase
{
    private Store $session;

    private MockInterface&SpotifyAccountsClientInterface $spotifyAccountsClient;

    private SpotifyAuthHelper $helper;

    protected function setUp(): void
    {
        parent::setUp();

        $this->session = new Store('test', new ArraySessionHandler(120));
        $this->session->start();
        $this->spotifyAccountsClient = Mockery::mock(SpotifyAccountsClientInterface::class);
        $this->helper = new SpotifyAuthHelper($this->spotifyAccountsClient, $this->session);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_authorization_url_stores_state(): void
    {
        $this->spotifyAccountsClient->shouldReceive('getAuthorizeUrl')
            ->once()
            ->with(Mockery::on(fn (string $state) => $state === $this->session->get('spotify.state')))
            ->andReturn('https://accounts.example.test/authorize');

        $this->assertSame('https://accounts.example.test/authorize', $this->helper->getAuthorizationUrl());
    }

    public function test_callback_stores_tokens(): void
    {
        $this->session->put('spotify.state', 'abc');
        $this->spotifyAccountsClient->shouldReceive('requestToken')->once()->with('code')->andReturn([
            'access_token' => 'access', 'refresh_token' => 'refresh', 'expires_in' => 3600,
        ]);

        $this->helper->handleCallback('code', 'abc');

        $this->assertTrue($this->helper->isAuthenticated());
        $this->assertSame('access', $this->helper->getValidAccessToken());
    }

    public function test_callback_rejects_wrong_state(): void
    {
        $this->session->put('spotify.state', 'abc');
        $this->spotifyAccountsClient->shouldNotReceive('requestToken');

        $this->expectException(SpotifyAuthenticationException::class);

        $this->helper->handleCallback('code', 'other');
    }

    public function test_callback_rejects_missing_state_in_session(): void
    {
        $this->expectException(SpotifyAuthenticationException::class);

        $this->helper->handleCallback('code', 'abc');
    }

    public function test_callback_failure_clears_session(): void
    {
        $this->session->put('spotify.state', 'abc');
        $this->spotifyAccountsClient->shouldReceive('requestToken')->andThrow(new ClientException('boom'));

        try {
            $this->helper->handleCallback('code', 'abc');
            $this->fail('Expected exception.');
        } catch (SpotifyAuthenticationException) {
            $this->assertFalse($this->helper->isAuthenticated());
        }
    }

    public function test_expired_token_is_refreshed_and_keeps_old_refresh_token(): void
    {
        $this->session->put('spotify.access_token', 'old');
        $this->session->put('spotify.refresh_token', 'refresh');
        $this->session->put('spotify.expires_at', time() - 10);
        $this->spotifyAccountsClient->shouldReceive('refreshToken')->once()->with('refresh')->andReturn([
            'access_token' => 'new', 'expires_in' => 3600,
        ]);

        $this->assertSame('new', $this->helper->getValidAccessToken());
        $this->assertSame('refresh', $this->session->get('spotify.refresh_token'));
    }

    public function test_failed_refresh_logs_out(): void
    {
        $this->session->put('spotify.access_token', 'old');
        $this->session->put('spotify.refresh_token', 'refresh');
        $this->session->put('spotify.expires_at', time() - 10);
        $this->spotifyAccountsClient->shouldReceive('refreshToken')->andThrow(new ClientException('revoked'));

        $this->assertNull($this->helper->getValidAccessToken());
        $this->assertFalse($this->helper->isAuthenticated());
    }

    public function test_no_token_returns_null(): void
    {
        $this->assertNull($this->helper->getValidAccessToken());
    }
}
