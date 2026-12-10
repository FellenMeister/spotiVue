<?php

namespace App\Modules\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Dashboard\Services\Contracts\DashboardServiceInterface;
use App\Webservices\Exceptions\ClientException;
use App\Webservices\Spotify\Exceptions\SpotifyAuthenticationException;
use Closure;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardServiceInterface $dashboardService) {}

    public function profile(): JsonResponse
    {
        return $this->respond(fn (): array => $this->dashboardService->getProfile());
    }

    public function playlists(): JsonResponse
    {
        return $this->respond(fn (): array => $this->dashboardService->getPlaylists());
    }

    /**
     * @param  Closure(): array<mixed>  $callback
     */
    private function respond(Closure $callback): JsonResponse
    {
        try {
            return new JsonResponse($callback());
        } catch (SpotifyAuthenticationException) {
            return new JsonResponse(['message' => 'Unauthenticated.'], 401);
        } catch (ClientException) {
            return new JsonResponse(['message' => 'Spotify request failed.'], 502);
        }
    }
}
