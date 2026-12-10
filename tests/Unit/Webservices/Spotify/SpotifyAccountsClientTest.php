<?php

namespace Tests\Unit\Webservices\Spotify;

use App\Webservices\Spotify\SpotifyAccountsClient;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use PHPUnit\Framework\TestCase;

class SpotifyAccountsClientTest extends TestCase
{
    private function makeClient(Factory $httpFactory): SpotifyAccountsClient
    {
        return new SpotifyAccountsClient(
            $httpFactory,
            'https://accounts.example.test',
            'id',
            'secret',
            'http://localhost/callback',
            ['scope-a', 'scope-b'],
        );
    }

    public function test_authorize_url_contains_expected_parameters(): void
    {
        $url = $this->makeClient(new Factory)->getAuthorizeUrl('state123');

        $this->assertStringStartsWith('https://accounts.example.test/authorize?', $url);
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        $this->assertSame([
            'client_id' => 'id',
            'response_type' => 'code',
            'redirect_uri' => 'http://localhost/callback',
            'scope' => 'scope-a scope-b',
            'state' => 'state123',
        ], $query);
    }

    public function test_request_token_posts_form_with_basic_auth(): void
    {
        $httpFactory = new Factory;
        $httpFactory->fake(['*' => Factory::response(['access_token' => 'x'])]);

        $result = $this->makeClient($httpFactory)->requestToken('thecode');

        $this->assertSame(['access_token' => 'x'], $result);
        $httpFactory->assertSent(fn (Request $request) => $request->url() === 'https://accounts.example.test/api/token'
            && $request->method() === 'POST'
            && $request->isForm()
            && $request->header('Authorization') === ['Basic '.base64_encode('id:secret')]
            && $request->data() === [
                'grant_type' => 'authorization_code',
                'code' => 'thecode',
                'redirect_uri' => 'http://localhost/callback',
            ]);
    }

    public function test_refresh_token_posts_refresh_grant(): void
    {
        $httpFactory = new Factory;
        $httpFactory->fake(['*' => Factory::response(['access_token' => 'y'])]);

        $this->makeClient($httpFactory)->refreshToken('refresh');

        $httpFactory->assertSent(fn (Request $request) => $request->data() === [
            'grant_type' => 'refresh_token',
            'refresh_token' => 'refresh',
        ]);
    }
}
