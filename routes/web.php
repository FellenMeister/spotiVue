<?php

use App\Foundations\Auth\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/auth')->group(function (): void {
    Route::get('spotify/redirect', [AuthController::class, 'redirect']);
    Route::get('spotify/callback', [AuthController::class, 'callback']);
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
});

// SPA entry point: Vue Router handles all client-side routes.
Route::view('/{any?}', 'app')->where('any', '^(?!api).*$');
