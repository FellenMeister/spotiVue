<?php

namespace Tests\Unit\Webservices\Spotify\Middlewares;

use App\Webservices\Spotify\Exceptions\SpotifyAuthenticationException;
use App\Webservices\Spotify\Helpers\Contracts\SpotifyAuthHelperInterface;
use App\Webservices\Spotify\Middlewares\SpotifyAuthorizationMiddleware;
use GuzzleHttp\Psr7\Request;
use Mockery;
use PHPUnit\Framework\TestCase;

class SpotifyAuthorizationMiddlewareTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_adds_bearer_token(): void
    {
        $helper = Mockery::mock(SpotifyAuthHelperInterface::class);
        $helper->shouldReceive('getValidAccessToken')->andReturn('abc');
        $middleware = new SpotifyAuthorizationMiddleware($helper);

        $request = $middleware(new Request('GET', 'https://api.example.test/me'));

        $this->assertSame('Bearer abc', $request->getHeaderLine('Authorization'));
    }

    public function test_throws_when_not_authenticated(): void
    {
        $helper = Mockery::mock(SpotifyAuthHelperInterface::class);
        $helper->shouldReceive('getValidAccessToken')->andReturn(null);
        $middleware = new SpotifyAuthorizationMiddleware($helper);

        $this->expectException(SpotifyAuthenticationException::class);

        $middleware(new Request('GET', 'https://api.example.test/me'));
    }
}
