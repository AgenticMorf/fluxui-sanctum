<div class="space-y-6">
    <div class="flex flex-wrap items-center gap-3">
        <flux:button type="button" variant="primary" icon="plus" wire:click="openCreateModal">
            {{ __('Create token') }}
        </flux:button>
    </div>

    @if ($tokens->isEmpty())
        <flux:text variant="subtle">{{ __('No tokens yet.') }}</flux:text>
    @else
        <div class="divide-y divide-zinc-200 overflow-hidden rounded-xl border border-zinc-200 dark:divide-white/10 dark:border-white/10">
            @foreach ($tokens as $token)
                <div
                    class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between"
                    wire:key="token-row-{{ $token->id }}"
                >
                    <div class="min-w-0 flex-1 space-y-1">
                        <flux:text class="font-medium">{{ $token->name }}</flux:text>
                        <flux:text variant="subtle" class="font-mono text-xs">
                            {{ is_array($token->abilities) && $token->abilities !== [] ? implode(', ', $token->abilities) : '—' }}
                        </flux:text>
                        <flux:text variant="subtle" class="text-xs">
                            {{ __('Last used') }}:
                            {{ $token->last_used_at ? $token->last_used_at->diffForHumans() : __('Never') }}
                            ·
                            {{ __('Created') }} {{ $token->created_at->diffForHumans() }}
                        </flux:text>
                    </div>
                    <flux:button
                        type="button"
                        variant="ghost"
                        size="sm"
                        icon="trash"
                        wire:click="confirmRevoke({{ $token->id }})"
                    >
                        {{ __('Revoke') }}
                    </flux:button>
                </div>
            @endforeach
        </div>
    @endif

    <flux:modal wire:model.self="showCreateModal" class="max-w-lg">
        <form wire:submit.prevent="createToken" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Create token') }}</flux:heading>
                <flux:subheading class="mt-1">{{ __('Give the token a memorable name. You will only see the secret once.') }}</flux:subheading>
            </div>

            <flux:field>
                <flux:label>{{ __('Token name') }}</flux:label>
                <flux:input wire:model="name" :placeholder="__('e.g. CLI, CI, mobile app')" autocomplete="off" />
                <flux:error name="name" />
            </flux:field>

            @if ($abilitiesMap !== [])
                <flux:field>
                    <flux:label>{{ __('Permissions') }}</flux:label>
                    <div class="space-y-2">
                        @foreach ($abilitiesMap as $label => $ability)
                            <flux:checkbox
                                wire:model="selectedAbilities"
                                value="{{ $ability }}"
                                :label="$label"
                            />
                        @endforeach
                    </div>
                    <flux:error name="selectedAbilities" />
                </flux:field>
            @endif

            <div class="flex justify-end gap-2">
                <flux:button type="button" variant="ghost" wire:click="closeCreateModal">{{ __('Cancel') }}</flux:button>
                <flux:button type="submit" variant="primary">{{ __('Create') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal wire:model.self="showPlainTextModal" class="max-w-lg">
        <div class="space-y-4">
            <div>
                <flux:heading size="lg">{{ __('Token created') }}</flux:heading>
                <flux:subheading class="mt-1">
                    {{ __('Copy this token now. For security reasons, it cannot be shown again.') }}
                </flux:subheading>
            </div>

            @if ($plainTextToken)
                <flux:field>
                    <flux:label>{{ __('Your token') }}</flux:label>
                    <div class="flex gap-2">
                        <flux:input readonly :value="$plainTextToken" class="font-mono text-sm" />
                        <flux:button
                            type="button"
                            variant="subtle"
                            icon="clipboard-document"
                            x-on:click="navigator.clipboard.writeText(@js($plainTextToken))"
                        >
                            {{ __('Copy') }}
                        </flux:button>
                    </div>
                </flux:field>

                <flux:callout variant="warning">
                    {{ __('Store this token in a secure location. If you lose it, revoke it and create a new one.') }}
                </flux:callout>
            @endif

            <div class="flex justify-end">
                <flux:button type="button" variant="primary" wire:click="closePlainTextModal">{{ __('Done') }}</flux:button>
            </div>
        </div>
    </flux:modal>

    <flux:modal wire:model.self="showRevokeModal" class="max-w-md">
        <div class="space-y-4">
            <flux:heading size="lg">{{ __('Revoke token?') }}</flux:heading>
            <flux:text>{{ __('Any clients using this token will stop working immediately.') }}</flux:text>
            <div class="flex justify-end gap-2">
                <flux:button type="button" variant="ghost" wire:click="cancelRevoke">{{ __('Cancel') }}</flux:button>
                <flux:button type="button" variant="danger" wire:click="revokeToken">{{ __('Revoke') }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
