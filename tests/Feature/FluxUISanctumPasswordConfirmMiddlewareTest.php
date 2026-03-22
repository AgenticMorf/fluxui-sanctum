<?php

namespace AgenticMorf\FluxUISanctum\Tests\Feature;

use AgenticMorf\FluxUISanctum\Tests\TestCase;
use Illuminate\Support\Facades\Route;

class FluxUISanctumPasswordConfirmMiddlewareTest extends TestCase
{
    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('fluxui-sanctum.password_confirm', true);
    }

    public function test_settings_route_appends_password_confirm_middleware_when_config_enabled(): void
    {
        $route = Route::getRoutes()->getByName('sanctum.tokens');
        $this->assertNotNull($route);
        $this->assertContains('password.confirm', $route->gatherMiddleware());
    }
}
