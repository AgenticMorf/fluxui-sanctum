<?php

namespace AgenticMorf\FluxUISanctum\Tests;

use AgenticMorf\FluxUISanctum\FluxUISanctumServiceProvider;
use AgenticMorf\FluxUISanctum\Tests\Models\User;
use Flux\FluxServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        if (! class_exists(\App\Models\User::class, false)) {
            class_alias(User::class, \App\Models\User::class);
        }

        parent::setUp();

        config([
            'auth.providers.users.model' => User::class,
        ]);
    }

    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            FluxServiceProvider::class,
            FluxUISanctumServiceProvider::class,
        ];
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');
        $this->loadMigrationsFrom($this->sanctumMigrationsPath());
    }

    protected function sanctumMigrationsPath(): string
    {
        $localToPackage = dirname(__DIR__).'/vendor/laravel/sanctum/database/migrations';
        if (is_dir($localToPackage)) {
            return $localToPackage;
        }

        $monorepoVendor = dirname(__DIR__, 3).'/vendor/laravel/sanctum/database/migrations';
        if (is_dir($monorepoVendor)) {
            return $monorepoVendor;
        }

        throw new \RuntimeException('Cannot find laravel/sanctum migrations. Run composer install.');
    }

    protected function defineRoutes($router): void
    {
        $router->get('/login', fn () => redirect('/'))->name('login');
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('app.key', 'base64:zqBVSGyZ+JsMwmFNRe6m7gKM/zB+5hkwrf1ds6phzEw=');
        $app['config']->set('fluxui-sanctum.middleware', ['web', 'auth']);
        $app['view']->addLocation(__DIR__.'/views');
    }
}
