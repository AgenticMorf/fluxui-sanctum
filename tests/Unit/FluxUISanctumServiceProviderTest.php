<?php

namespace AgenticMorf\FluxUISanctum\Tests\Unit;

use AgenticMorf\FluxUISanctum\Tests\TestCase;
use Illuminate\Support\Facades\Route;

class FluxUISanctumServiceProviderTest extends TestCase
{
    public function test_config_is_registered(): void
    {
        $this->assertSame('settings/api-tokens', config('fluxui-sanctum.route'));
        $this->assertSame('sanctum.tokens', config('fluxui-sanctum.route_name'));
    }

    public function test_named_route_is_registered(): void
    {
        $this->assertTrue(Route::has('sanctum.tokens'));
    }
}
