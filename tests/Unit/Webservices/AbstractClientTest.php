<?php

namespace Tests\Unit\Webservices;

use App\Webservices\AbstractClient;
use App\Webservices\Exceptions\ClientException;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

class AbstractClientTest extends TestCase
{
    private function makeClient(Factory $http, array $middlewares = []): object
    {
        return new readonly class($http, $middlewares) extends AbstractClient
        {
            public function __construct(Factory $httpFactory, private array $testMiddlewares)
            {
                parent::__construct($httpFactory);
            }

            protected function baseUrl(): string
            {
                return 'https://api.example.test/v1/';
            }

            protected function middlewares(): array
            {
                return $this->testMiddlewares;
            }

            public function run(string $endpoint, string $method = 'GET', array $options = [], array $headers = []): array
            {
                return $this->call($endpoint, $method, $options, $headers);
            }
        };
    }

    public function test_defaults_to_get_and_sends_options_as_query(): void
    {
        $http = new Factory;
        $http->fake(['*' => Factory::response(['ok' => true])]);

        $result = $this->makeClient($http)->run('/me', options: ['limit' => 5]);

        $this->assertSame(['ok' => true], $result);
        $http->assertSent(fn (Request $request) => $request->method() === 'GET'
            && $request->url() === 'https://api.example.test/v1/me?limit=5');
    }

    public function test_sends_options_as_json_body_for_post(): void
    {
        $http = new Factory;
        $http->fake(['*' => Factory::response(['id' => 1])]);

        $this->makeClient($http)->run('playlists', 'post', ['name' => 'Test']);

        $http->assertSent(fn (Request $request) => $request->method() === 'POST'
            && $request->data() === ['name' => 'Test']
            && $request->isJson());
    }

    public function test_sends_form_body_when_content_type_is_form_encoded(): void
    {
        $http = new Factory;
        $http->fake(['*' => Factory::response(['token' => 'x'])]);

        $this->makeClient($http)->run(
            'https://accounts.example.test/token',
            'POST',
            ['grant_type' => 'refresh_token'],
            ['Content-Type' => 'application/x-www-form-urlencoded'],
        );

        $http->assertSent(fn (Request $request) => $request->url() === 'https://accounts.example.test/token'
            && $request->isForm()
            && $request->data() === ['grant_type' => 'refresh_token']);
    }

    public function test_middlewares_apply_to_relative_endpoints_only(): void
    {
        $http = new Factory;
        $http->fake(['*' => Factory::response([])]);
        $middleware = fn (RequestInterface $request) => $request->withHeader('X-Test', 'yes');
        $client = $this->makeClient($http, [$middleware]);

        $client->run('me');
        $client->run('https://other.example.test/x');

        $sent = [];
        $http->assertSent(function (Request $request) use (&$sent) {
            $sent[$request->url()] = $request->hasHeader('X-Test');

            return true;
        });
        $this->assertTrue($sent['https://api.example.test/v1/me']);
        $this->assertFalse($sent['https://other.example.test/x']);
    }

    public function test_throws_client_exception_on_failed_response(): void
    {
        $http = new Factory;
        $http->fake(['*' => Factory::response(['error' => 'nope'], 401)]);

        $this->expectException(ClientException::class);

        $this->makeClient($http)->run('me');
    }

    public function test_rejects_unsupported_method(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->makeClient(new Factory)->run('me', 'TRACE');
    }
}
