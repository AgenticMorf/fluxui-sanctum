<?php

namespace AgenticMorf\FluxUISanctum;

use AgenticMorf\FluxUISanctum\Livewire\PersonalAccessTokens;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class FluxUISanctumServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/fluxui-sanctum.php', 'fluxui-sanctum');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'fluxui-sanctum');

        Livewire::component('fluxui-sanctum.personal-access-tokens', PersonalAccessTokens::class);

        if ($this->app->routesAreCached()) {
            return;
        }

        $middleware = config('fluxui-sanctum.middleware', ['web', 'auth', 'verified']);
        if (config('fluxui-sanctum.password_confirm', false)) {
            $middleware = array_merge($middleware, ['password.confirm']);
        }

        Route::middleware($middleware)->group(function (): void {
            Route::view(
                config('fluxui-sanctum.route', 'settings/api-tokens'),
                'fluxui-sanctum::settings.tokens',
            )->name(config('fluxui-sanctum.route_name', 'sanctum.tokens'));
        });

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/fluxui-sanctum.php' => config_path('fluxui-sanctum.php'),
            ], 'fluxui-sanctum-config');
        }
    }
}
