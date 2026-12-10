<?php

namespace App\Modules\Playlists\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Playlists\Services\Contracts\PlaylistDetailServiceInterface;
use App\Webservices\Exceptions\ClientException;
use App\Webservices\Spotify\Exceptions\SpotifyAuthenticationException;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function __construct(private readonly PlaylistDetailServiceInterface $playlistDetailService) {}

    public function show(string $id): JsonResponse
    {
        return $this->respond(fn (): array => $this->playlistDetailService->getPlaylistInfo($id));
    }

    public function tracks(Request $request, string $id): JsonResponse
    {
        $offset = max(0, $request->integer('offset'));

        return $this->respond(fn (): array => $this->playlistDetailService->getTrackBatch($id, $offset));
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
