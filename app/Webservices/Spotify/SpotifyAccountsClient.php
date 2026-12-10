<?php

namespace App\Webservices\Spotify;

use App\Webservices\AbstractClient;
use App\Webservices\Spotify\Contracts\SpotifyAccountsClientInterface;
use Illuminate\Http\Client\Factory as HttpFactory;

readonly class SpotifyAccountsClient extends AbstractClient implements SpotifyAccountsClientInterface
{
    /**
     * @param  array<int, string>  $scopes
     */
    public function __construct(
        HttpFactory $httpFactory,
        private string $accountsUrl,
        private string $clientId,
        private string $clientSecret,
        private string $redirectUri,
        private array $scopes,
    ) {
        parent::__construct($httpFactory);
    }

    protected function baseUrl(): string
    {
        return $this->accountsUrl;
    }

    public function getAuthorizeUrl(string $state): string
    {
        return rtrim($this->accountsUrl, '/').'/authorize?'.http_build_query([
            'client_id' => $this->clientId,
            'response_type' => 'code',
            'redirect_uri' => $this->redirectUri,
            'scope' => implode(' ', $this->scopes),
            'state' => $state,
        ]);
    }

    public function requestToken(string $code): array
    {
        return $this->call('api/token', 'POST', [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $this->redirectUri,
        ], $this->tokenHeaders());
    }

    public function refreshToken(string $refreshToken): array
    {
        return $this->call('api/token', 'POST', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
        ], $this->tokenHeaders());
    }

    /**
     * @return array<string, string>
     */
    private function tokenHeaders(): array
    {
        return [
            'Authorization' => 'Basic '.base64_encode($this->clientId.':'.$this->clientSecret),
            'Content-Type' => 'application/x-www-form-urlencoded',
        ];
    }
}
