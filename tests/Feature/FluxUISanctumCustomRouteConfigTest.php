<?php

namespace AgenticMorf\FluxUISanctum\Tests\Feature;

use AgenticMorf\FluxUISanctum\Tests\TestCase;
use Illuminate\Support\Facades\Route;

class FluxUISanctumCustomRouteConfigTest extends TestCase
{
    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('fluxui-sanctum.route', 'integrations/pat');
        $app['config']->set('fluxui-sanctum.route_name', 'api.integrations.tokens');
    }

    public function test_custom_route_path_and_name_are_registered(): void
    {
        $this->assertTrue(Route::has('api.integrations.tokens'));

        $route = Route::getRoutes()->getByName('api.integrations.tokens');
        $this->assertNotNull($route);
        $this->assertSame('integrations/pat', $route->uri());
    }
}
