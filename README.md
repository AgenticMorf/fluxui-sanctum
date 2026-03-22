# agenticmorf/fluxui-sanctum

Documentation is available on [GitHub Pages](https://agenticmorf.github.io/fluxui-sanctum/).

Flux UI (Livewire) settings screens for managing [Laravel Sanctum](https://laravel.com/docs/sanctum) personal access tokens.

## Requirements

- Laravel 11+ or 12+
- Laravel Sanctum 4+
- Livewire 3+ or 4+
- Livewire Flux 2+
- Your `User` (or tokenable model) must use `Laravel\Sanctum\HasApiTokens`
- The Sanctum `personal_access_tokens` table migration must be installed
- Blade components `x-layouts.app` and `x-settings.layout` (as in the Laravel Livewire starter kit or your own settings shell)

## Installation

```bash
composer require agenticmorf/fluxui-sanctum
```

Optionally publish configuration:

```bash
php artisan vendor:publish --tag=fluxui-sanctum-config
```

## Documentation

Full guides (installation, configuration, usage, Docit build) live under [docs/](docs/). The static site is built with [Docit](https://github.com/christhompsontldr/laravel-docit).

## Settings navigation

Register a link in your settings sidebar (route name defaults to `sanctum.tokens`):

```blade
<flux:navlist.item :href="route(config('fluxui-sanctum.route_name', 'sanctum.tokens'))" wire:navigate>
    {{ __('API tokens') }}
</flux:navlist.item>
```

## Configuration (summary)

See `config/fluxui-sanctum.php` and [docs/configuration.md](docs/configuration.md) for:

- `route` / `route_name` — URL under `/settings`
- `middleware` — default includes `verified`; adjust if your app does not use email verification
- `password_confirm` — when `true`, appends `password.confirm` to the route middleware group
- `abilities` — optional map of `label => ability` for checkbox-based token scopes; when empty, new tokens use `['*']`

## Development (monorepo)

This package may live inside a larger application repository. To publish to GitHub as `AgenticMorf/fluxui-sanctum`:

1. Create the empty repository on GitHub (for example with `gh repo create AgenticMorf/fluxui-sanctum --public --source=. --remote=origin` from a checkout that contains only this package, or use the GitHub UI).
2. From a directory that contains only the package files (`composer.json`, `config/`, `resources/`, `src/`, `tests/`, `docs/`, `README.md`, `.gitignore`, `phpunit.xml`, `docit.json`), run `git init`, commit, add `origin`, and `git push -u origin main`.
3. Alternatively, from the monorepo root, use `git subtree split` on the `plugins/fluxui-sanctum` prefix and push the resulting branch to `origin`.

Enable **GitHub Pages** in the package repository: Settings → Pages → Source: **GitHub Actions** (not “Deploy from a branch”). The workflow [`.github/workflows/docs.yml`](.github/workflows/docs.yml) builds and deploys the Docit site.

## License

MIT
