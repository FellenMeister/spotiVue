<?php

use Illuminate\Support\Facades\Route;

// SPA entry point: Vue Router handles all client-side routes.
Route::view('/{any?}', 'app')->where('any', '^(?!api).*$');
