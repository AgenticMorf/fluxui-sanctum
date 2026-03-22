<x-layouts.app :title="__('API tokens')">
    <section class="w-full">
        @includeIf('partials.settings-heading')

        <x-settings.layout
            :heading="__('API tokens')"
            :subheading="__('Create and revoke tokens for API clients, CLIs, and integrations')"
        >
            <livewire:fluxui-sanctum.personal-access-tokens />
        </x-settings.layout>
    </section>
</x-layouts.app>
