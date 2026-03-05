<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Cache\CacheService;
use App\Interfaces\ICacheService;
use App\Interfaces\IPokemonLogic;
use App\Logic\PokemonLogic;
use App\Interfaces\IBannedPokemonLogic;
use App\Logic\BannedPokemonLogic;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ICacheService::class, CacheService::class);
        $this->app->bind(IPokemonLogic::class, PokemonLogic::class);
        $this->app->bind(IBannedPokemonLogic::class, BannedPokemonLogic::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
