<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Settings route
    |--------------------------------------------------------------------------
    |
    | Path and route name for the API tokens settings page. Add a matching
    | flux:navlist.item in your settings layout using route($route_name).
    |
    */

    'route' => 'settings/api-tokens',

    'route_name' => 'sanctum.tokens',

    /*
    |--------------------------------------------------------------------------
    | Middleware
    |--------------------------------------------------------------------------
    |
    | Applied to the settings route group. When password_confirm is true,
    | password.confirm is appended (use for stricter deployments).
    |
    | @var list<string>
    */

    'middleware' => ['web', 'auth', 'verified'],

    'password_confirm' => false,

    /*
    |--------------------------------------------------------------------------
    | Token abilities (optional)
    |--------------------------------------------------------------------------
    |
    | When empty, new tokens are created with full access: ['*'].
    |
    | When non-empty, the UI shows checkboxes: label => ability string.
    | Your API must enforce these abilities (e.g. middleware, gates).
    |
    | Example:
    | 'abilities' => [
    |     'Full access' => '*',
    |     'Read only' => 'read',
    | ],
    |
    | @var array<string, string>
    */

    'abilities' => [],

];
