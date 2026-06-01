<?php

return [

    /*
    |--------------------------------------------------------------------------
    | API authentication cookie (Sanctum personal access token)
    |--------------------------------------------------------------------------
    */

    'cookie_name' => env('AUTH_COOKIE_NAME', 'auth_token'),

    'http_only' => env('AUTH_COOKIE_HTTP_ONLY', true),

    'secure' => env('AUTH_COOKIE_SECURE', false),

    'same_site' => env('AUTH_COOKIE_SAME_SITE', 'lax'),

    'path' => env('AUTH_COOKIE_PATH', '/'),

    // Vazio = cookie só para o host atual (ex.: 192.168.x.x no celular). "localhost" quebra teste na LAN.
    'domain' => ($domain = env('AUTH_COOKIE_DOMAIN')) !== null && $domain !== ''
        ? $domain
        : null,

    'max_age_minutes' => (int) env('AUTH_COOKIE_MAX_AGE_MINUTES', 60 * 24 * 365 * 20),

];
