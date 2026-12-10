<?php

namespace App\Modules\Dashboard;

use App\Modules\Dashboard\Services\Contracts\DashboardServiceInterface;
use App\Modules\Dashboard\Services\DashboardService;
use App\Modules\Dashboard\Transformers\Contracts\PlaylistTransformerInterface;
use App\Modules\Dashboard\Transformers\Contracts\ProfileTransformerInterface;
use App\Modules\Dashboard\Transformers\PlaylistTransformer;
use App\Modules\Dashboard\Transformers\ProfileTransformer;
use Illuminate\Support\ServiceProvider;

class DashboardServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DashboardServiceInterface::class, DashboardService::class);
        $this->app->bind(ProfileTransformerInterface::class, ProfileTransformer::class);
        $this->app->bind(PlaylistTransformerInterface::class, PlaylistTransformer::class);
    }
}
