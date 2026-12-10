<?php

namespace App\Webservices;

use App\Webservices\Exceptions\ClientException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as HttpFactory;
use InvalidArgumentException;

abstract readonly class AbstractClient
{
    private const array ALLOWED_METHODS = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

    public function __construct(protected HttpFactory $httpFactory) {}

    /**
     * Base URL that relative endpoints are resolved against.
     */
    abstract protected function baseUrl(): string;

    /**
     * Outgoing request middlewares (callables receiving and returning a PSR-7 request).
     * They are only applied to calls on a relative endpoint, not to absolute URLs.
     *
     * @return array<int, callable>
     */
    protected function middlewares(): array
    {
        return [];
    }

    /**
     * Perform the actual HTTP call.
     *
     * @param  string  $endpoint  Relative endpoint or absolute URL.
     * @param  string  $method  HTTP method, defaults to GET.
     * @param  array<string, mixed>  $options  Query string for GET, request body otherwise
     *                                         (form-encoded when the Content-Type header says so, JSON otherwise).
     * @param  array<string, string>  $headers  Extra request headers.
     * @return array<string, mixed>
     *
     * @throws ClientException
     */
    protected function call(string $endpoint, string $method = 'GET', array $options = [], array $headers = []): array
    {
        $method = strtoupper($method);

        if (! in_array($method, self::ALLOWED_METHODS, true)) {
            throw new InvalidArgumentException("Unsupported HTTP method [$method].");
        }

        $isAbsolute = str_starts_with($endpoint, 'http://') || str_starts_with($endpoint, 'https://');
        $url = $isAbsolute ? $endpoint : rtrim($this->baseUrl(), '/').'/'.ltrim($endpoint, '/');

        $request = $this->httpFactory->acceptJson()->withHeaders($headers);

        if ($this->isFormEncoded($headers)) {
            $request = $request->asForm();
        }

        if (! $isAbsolute) {
            foreach ($this->middlewares() as $middleware) {
                $request = $request->withRequestMiddleware($middleware);
            }
        }

        try {
            $response = $request->{strtolower($method)}($url, $options);
        } catch (ConnectionException $exception) {
            throw new ClientException($exception->getMessage(), 0, $exception);
        }

        if ($response->failed()) {
            throw new ClientException(
                sprintf('Request to [%s] failed with status %d: %s', $url, $response->status(), $response->body()),
                $response->status()
            );
        }

        return $response->json() ?? [];
    }

    /**
     * @param  array<string, string>  $headers
     */
    private function isFormEncoded(array $headers): bool
    {
        foreach ($headers as $name => $value) {
            if (strtolower($name) === 'content-type' && str_contains(strtolower($value), 'application/x-www-form-urlencoded')) {
                return true;
            }
        }

        return false;
    }
}
