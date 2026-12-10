<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Spotify Application Credentials
    |--------------------------------------------------------------------------
    |
    | Credentials of the Spotify app created in the Spotify developer dashboard.
    | The redirect URI must exactly match one registered for that app.
    |
    */

    'client_id' => env('SPOTIFY_CLIENT_ID'),
    'client_secret' => env('SPOTIFY_CLIENT_SECRET'),
    'redirect_uri' => env('SPOTIFY_REDIRECT_URI'),

    /*
    |--------------------------------------------------------------------------
    | Spotify URLs
    |--------------------------------------------------------------------------
    */

    'api_url' => env('SPOTIFY_API_URL', 'https://api.spotify.com/v1'),
    'accounts_url' => env('SPOTIFY_ACCOUNTS_URL', 'https://accounts.spotify.com'),

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    'scopes' => [
        'user-read-private',
        'user-read-email',
        'playlist-read-private',
        'playlist-modify-public',
        'playlist-modify-private',
        'user-library-read',
    ],

];
