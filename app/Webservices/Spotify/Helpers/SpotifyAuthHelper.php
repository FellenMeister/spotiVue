<?php

namespace App\Webservices\Spotify\Helpers;

use App\Webservices\Exceptions\ClientException;
use App\Webservices\Spotify\Contracts\SpotifyAccountsClientInterface;
use App\Webservices\Spotify\Exceptions\SpotifyAuthenticationException;
use App\Webservices\Spotify\Helpers\Contracts\SpotifyAuthHelperInterface;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Str;

readonly class SpotifyAuthHelper implements SpotifyAuthHelperInterface
{
    private const string STATE_KEY = 'spotify.state';

    private const string ACCESS_TOKEN_KEY = 'spotify.access_token';

    private const string REFRESH_TOKEN_KEY = 'spotify.refresh_token';

    private const string EXPIRES_AT_KEY = 'spotify.expires_at';

    /** Refresh this many seconds before the token actually expires. */
    private const int EXPIRY_MARGIN = 30;

    public function __construct(
        private SpotifyAccountsClientInterface $spotifyAccountsClient,
        private Session $session,
    ) {}

    public function getAuthorizationUrl(): string
    {
        $state = Str::random(40);
        $this->session->put(self::STATE_KEY, $state);

        return $this->spotifyAccountsClient->getAuthorizeUrl($state);
    }

    public function handleCallback(?string $code, ?string $state): void
    {
        $expectedState = $this->session->pull(self::STATE_KEY);

        if ($code === null || $state === null || ! is_string($expectedState) || ! hash_equals($expectedState, $state)) {
            throw new SpotifyAuthenticationException('Invalid Spotify authorization callback.');
        }

        try {
            $this->storeTokens($this->spotifyAccountsClient->requestToken($code));
        } catch (ClientException $exception) {
            $this->logout();

            throw new SpotifyAuthenticationException('Could not log in with Spotify.', 0, $exception);
        }

        $this->session->regenerate();
    }

    public function getValidAccessToken(): ?string
    {
        $accessToken = $this->session->get(self::ACCESS_TOKEN_KEY);

        if (! is_string($accessToken)) {
            return null;
        }

        if ((int) $this->session->get(self::EXPIRES_AT_KEY, 0) - self::EXPIRY_MARGIN > time()) {
            return $accessToken;
        }

        $refreshToken = $this->session->get(self::REFRESH_TOKEN_KEY);

        if (! is_string($refreshToken)) {
            $this->logout();

            return null;
        }

        try {
            $this->storeTokens($this->spotifyAccountsClient->refreshToken($refreshToken));
        } catch (ClientException) {
            $this->logout();

            return null;
        }

        return $this->session->get(self::ACCESS_TOKEN_KEY);
    }

    public function isAuthenticated(): bool
    {
        return $this->session->has(self::ACCESS_TOKEN_KEY);
    }

    public function logout(): void
    {
        $this->session->forget([
            self::STATE_KEY,
            self::ACCESS_TOKEN_KEY,
            self::REFRESH_TOKEN_KEY,
            self::EXPIRES_AT_KEY,
        ]);
    }

    /**
     * @param  array<string, mixed>  $tokens
     */
    private function storeTokens(array $tokens): void
    {
        $this->session->put(self::ACCESS_TOKEN_KEY, $tokens['access_token'] ?? null);
        $this->session->put(self::EXPIRES_AT_KEY, time() + (int) ($tokens['expires_in'] ?? 3600));

        // Spotify does not always return a new refresh token on refresh; keep the old one then.
        if (isset($tokens['refresh_token'])) {
            $this->session->put(self::REFRESH_TOKEN_KEY, $tokens['refresh_token']);
        }
    }
}
