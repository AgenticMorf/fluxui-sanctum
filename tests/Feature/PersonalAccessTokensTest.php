<?php

namespace AgenticMorf\FluxUISanctum\Tests\Feature;

use AgenticMorf\FluxUISanctum\Tests\Models\User;
use AgenticMorf\FluxUISanctum\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Livewire\Livewire;

class PersonalAccessTokensTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_mount_component(): void
    {
        Livewire::test('fluxui-sanctum.personal-access-tokens')
            ->assertStatus(403);
    }

    public function test_user_can_create_token_with_full_access_by_default(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $component = Livewire::test('fluxui-sanctum.personal-access-tokens')
            ->call('openCreateModal')
            ->set('name', 'CLI')
            ->call('createToken')
            ->assertSet('showPlainTextModal', true);

        $this->assertNotNull($component->instance()->plainTextToken);

        $this->assertDatabaseHas('personal_access_tokens', [
            'name' => 'CLI',
            'tokenable_id' => (string) $user->getAuthIdentifier(),
        ]);
    }

    public function test_non_array_abilities_config_creates_token_with_full_access(): void
    {
        config(['fluxui-sanctum.abilities' => 'invalid']);

        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test('fluxui-sanctum.personal-access-tokens')
            ->call('openCreateModal')
            ->set('name', 'Full')
            ->call('createToken')
            ->assertSet('showPlainTextModal', true);

        $token = PersonalAccessToken::query()->where('name', 'Full')->first();
        $this->assertNotNull($token);
        $this->assertSame(['*'], $token->abilities);
    }

    public function test_create_token_validates_empty_name(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test('fluxui-sanctum.personal-access-tokens')
            ->call('openCreateModal')
            ->set('name', '')
            ->call('createToken')
            ->assertHasErrors(['name']);
    }

    public function test_user_can_create_token_with_selected_abilities_when_map_configured(): void
    {
        config([
            'fluxui-sanctum.abilities' => [
                'Read only' => 'read',
                'Write' => 'write',
            ],
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test('fluxui-sanctum.personal-access-tokens')
            ->call('openCreateModal')
            ->set('name', 'Scoped')
            ->set('selectedAbilities', ['read'])
            ->call('createToken')
            ->assertSet('showPlainTextModal', true);

        $token = PersonalAccessToken::query()->where('name', 'Scoped')->first();
        $this->assertNotNull($token);
        $this->assertSame(['read'], $token->abilities);
    }

    public function test_create_token_requires_at_least_one_permission_when_abilities_map_non_empty(): void
    {
        config([
            'fluxui-sanctum.abilities' => [
                'Read only' => 'read',
            ],
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test('fluxui-sanctum.personal-access-tokens')
            ->call('openCreateModal')
            ->set('name', 'Needs scope')
            ->set('selectedAbilities', [])
            ->call('createToken')
            ->assertHasErrors(['selectedAbilities']);
    }

    public function test_create_token_rejects_selected_abilities_not_in_map(): void
    {
        config([
            'fluxui-sanctum.abilities' => [
                'Read only' => 'read',
            ],
        ]);

        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test('fluxui-sanctum.personal-access-tokens')
            ->call('openCreateModal')
            ->set('name', 'Bad scope')
            ->set('selectedAbilities', ['not-a-valid-ability'])
            ->call('createToken')
            ->assertHasErrors(['selectedAbilities']);
    }

    public function test_user_can_revoke_own_token(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $token = $user->createToken('revoke-me', ['*']);
        $tokenId = $token->accessToken->getKey();

        Livewire::test('fluxui-sanctum.personal-access-tokens')
            ->call('confirmRevoke', (int) $tokenId)
            ->call('revokeToken');

        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $tokenId,
        ]);
    }

    public function test_user_cannot_revoke_another_users_token(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($other);

        $token = $owner->createToken('secret', ['*']);
        $tokenId = (int) $token->accessToken->getKey();

        Livewire::test('fluxui-sanctum.personal-access-tokens')
            ->call('confirmRevoke', $tokenId)
            ->call('revokeToken')
            ->assertStatus(404);
    }

    public function test_revoke_token_without_confirming_returns_404(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test('fluxui-sanctum.personal-access-tokens')
            ->call('revokeToken')
            ->assertStatus(404);
    }
}
