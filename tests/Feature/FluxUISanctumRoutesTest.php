<?php

namespace AgenticMorf\FluxUISanctum\Tests\Feature;

use AgenticMorf\FluxUISanctum\Tests\Models\User;
use AgenticMorf\FluxUISanctum\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

class FluxUISanctumRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_api_tokens_settings(): void
    {
        $this->get(route('sanctum.tokens'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_api_tokens_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('sanctum.tokens'))
            ->assertOk()
            ->assertSee('API tokens');
    }

    public function test_settings_route_does_not_use_password_confirm_middleware_by_default(): void
    {
        $route = Route::getRoutes()->getByName('sanctum.tokens');
        $this->assertNotNull($route);
        $this->assertNotContains('password.confirm', $route->gatherMiddleware());
    }
}
