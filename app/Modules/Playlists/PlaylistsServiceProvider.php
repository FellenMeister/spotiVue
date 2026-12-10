<?php

namespace App\Modules\Playlists;

use App\Modules\Playlists\Services\Contracts\MoodResolverInterface;
use App\Modules\Playlists\Services\Contracts\PlaylistDetailServiceInterface;
use App\Modules\Playlists\Services\MoodResolver;
use App\Modules\Playlists\Services\PlaylistDetailService;
use App\Modules\Playlists\Transformers\Contracts\TrackTransformerInterface;
use App\Modules\Playlists\Transformers\TrackTransformer;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class PlaylistsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PlaylistDetailServiceInterface::class, PlaylistDetailService::class);
        $this->app->bind(TrackTransformerInterface::class, TrackTransformer::class);
        $this->app->bind(
            MoodResolverInterface::class,
            fn (Application $app): MoodResolver => new MoodResolver($app['config']->get('moods', [])),
        );
    }
}
