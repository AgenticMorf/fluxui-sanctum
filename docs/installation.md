---
title: Installation
---

# Installation

## Requirements

- PHP ^8.2
- Laravel ^11.0 or ^12.0
- [Laravel Sanctum](https://laravel.com/docs/sanctum) ^4.0
- Livewire ^3.0 or ^4.0
- [livewire/flux](https://fluxui.dev) ^2.0
- Authenticatable model using `Laravel\Sanctum\HasApiTokens`
- `personal_access_tokens` table (Sanctum migration published and run)
- Blade layout `x-layouts.app` and settings shell `x-settings.layout` (for example from the Laravel Livewire starter kit)

## Composer

```bash
composer require agenticmorf/fluxui-sanctum
```

[Packagist](https://packagist.org/packages/agenticmorf/fluxui-sanctum)

## Publish configuration (optional)

```bash
php artisan vendor:publish --tag=fluxui-sanctum-config
```

## Settings navigation

Add a link in your settings sidebar (default route name `sanctum.tokens`):

```blade
<flux:navlist.item :href="route(config('fluxui-sanctum.route_name', 'sanctum.tokens'))" wire:navigate>
    {{ __('API tokens') }}
</flux:navlist.item>
```
