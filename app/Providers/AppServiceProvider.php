<?php

namespace App\Providers;

use App\Contracts\StationRepositoryContract;
use App\Contracts\UserRepositoryContract;
use App\Models\Fuel;
use App\Models\Station;
use App\Observers\FuelObserver;
use App\Observers\StationObserver;
use App\Repositories\StationRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryContract::class, UserRepository::class);
        $this->app->bind(StationRepositoryContract::class, StationRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Station::observe(StationObserver::class);
        Fuel::observe(FuelObserver::class);
    }
}
