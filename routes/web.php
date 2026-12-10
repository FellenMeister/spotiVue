<?php

use App\Foundations\Auth\Http\Controllers\AuthController;
use App\Foundations\Auth\Http\Middleware\EnsureSpotifyAuthenticated;
use App\Modules\Dashboard\Http\Controllers\DashboardController;
use App\Modules\Playlists\Http\Controllers\PlaylistController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/auth')->group(function (): void {
    Route::get('spotify/redirect', [AuthController::class, 'redirect']);
    Route::get('spotify/callback', [AuthController::class, 'callback']);
    Route::get('status', [AuthController::class, 'status']);
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
});

Route::prefix('api/dashboard')->middleware(EnsureSpotifyAuthenticated::class)->group(function (): void {
    Route::get('profile', [DashboardController::class, 'profile']);
    Route::get('playlists', [DashboardController::class, 'playlists']);
    Route::get('playlists/{id}', [PlaylistController::class, 'show']);
    Route::get('playlists/{id}/tracks', [PlaylistController::class, 'tracks']);
});

// SPA entry point: Vue Router handles all client-side routes.
Route::view('/{any?}', 'app')->where('any', '^(?!api).*$');
