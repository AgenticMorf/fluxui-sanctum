---
title: Configuration
---

# Configuration

Configuration file: `config/fluxui-sanctum.php` (publish with `php artisan vendor:publish --tag=fluxui-sanctum-config`).

## route

- **Type:** string
- **Default:** `settings/api-tokens`
- HTTP path for the settings page (no leading slash).

## route_name

- **Type:** string
- **Default:** `sanctum.tokens`
- Named route for `route()` and the settings nav link.

## middleware

- **Type:** array of middleware class names or aliases
- **Default:** `['web', 'auth', 'verified']`

If your application does not use email verification, remove `verified` or replace the list with what your app needs (for example `['web', 'auth']`).

## password_confirm

- **Type:** bool
- **Default:** `false`
- When `true`, the `password.confirm` middleware is appended to the route group so users must confirm their password before loading the page (stricter deployments).

## abilities

- **Type:** array of `label => ability` strings
- **Default:** `[]` (empty)

When **empty**, new tokens are created with full access: `['*']`.

When **non-empty**, the create-token UI shows checkboxes. Each key is the visible label; each value is the ability string stored on the token. The user must select at least one option. Your API routes must enforce these abilities (for example Sanctum ability checks, middleware, or gates). The package only stores the strings; it does not define API behavior.

Example:

```php
'abilities' => [
    'Full access' => '*',
    'Read only' => 'read',
],
```
