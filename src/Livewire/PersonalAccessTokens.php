<?php

namespace AgenticMorf\FluxUISanctum\Livewire;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class PersonalAccessTokens extends Component
{
    public string $name = '';

    /**
     * Selected ability strings when `abilities` config is non-empty.
     *
     * @var list<string>
     */
    public array $selectedAbilities = [];

    public bool $showCreateModal = false;

    public bool $showPlainTextModal = false;

    public ?string $plainTextToken = null;

    public bool $showRevokeModal = false;

    public ?int $revokingId = null;

    public function mount(): void
    {
        $user = auth()->user();
        abort_unless($user instanceof Authenticatable, 403);
        abort_unless(method_exists($user, 'createToken'), 500, 'User model must use Laravel\\Sanctum\\HasApiTokens');
    }

    /**
     * @return array<string, string>
     */
    protected function abilitiesMap(): array
    {
        $raw = config('fluxui-sanctum.abilities', []);

        return is_array($raw) ? $raw : [];
    }

    /**
     * @return list<string>
     */
    protected function resolveAbilitiesForCreate(): array
    {
        $map = $this->abilitiesMap();
        if ($map === []) {
            return ['*'];
        }

        $allowed = array_values($map);
        $chosen = array_values(array_intersect($this->selectedAbilities, $allowed));

        if ($chosen === []) {
            throw ValidationException::withMessages([
                'selectedAbilities' => [__('Select at least one permission.')],
            ]);
        }

        return $chosen;
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->name = '';
        $this->selectedAbilities = [];
        $this->showCreateModal = true;
    }

    public function closeCreateModal(): void
    {
        $this->showCreateModal = false;
    }

    public function createToken(): void
    {
        $user = auth()->user();
        abort_unless($user !== null && method_exists($user, 'createToken'), 403);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
        ];

        $map = $this->abilitiesMap();
        if ($map !== []) {
            $rules['selectedAbilities'] = ['required', 'array', 'min:1'];
        }

        Validator::make(
            [
                'name' => $this->name,
                'selectedAbilities' => $this->selectedAbilities,
            ],
            $rules,
        )->validate();

        $abilities = $this->resolveAbilitiesForCreate();

        $newAccessToken = $user->createToken($this->name, $abilities);

        $this->plainTextToken = $newAccessToken->plainTextToken;
        $this->showCreateModal = false;
        $this->showPlainTextModal = true;
        $this->name = '';
        $this->selectedAbilities = [];
    }

    public function closePlainTextModal(): void
    {
        $this->plainTextToken = null;
        $this->showPlainTextModal = false;
    }

    public function confirmRevoke(int $tokenId): void
    {
        $this->revokingId = $tokenId;
        $this->showRevokeModal = true;
    }

    public function cancelRevoke(): void
    {
        $this->revokingId = null;
        $this->showRevokeModal = false;
    }

    public function revokeToken(): void
    {
        $user = auth()->user();
        abort_unless($user !== null && method_exists($user, 'tokens'), 403);

        $id = $this->revokingId;
        abort_unless($id !== null, 404);

        $deleted = $user->tokens()->whereKey($id)->delete();
        abort_if($deleted === 0, 404);

        $this->revokingId = null;
        $this->showRevokeModal = false;
    }

    public function render(): View
    {
        $user = auth()->user();
        abort_unless($user !== null && method_exists($user, 'tokens'), 403);

        return view('fluxui-sanctum::livewire.fluxui-sanctum.personal-access-tokens', [
            'tokens' => $user->tokens()->orderByDesc('created_at')->get(),
            'abilitiesMap' => $this->abilitiesMap(),
        ]);
    }
}
