<?php

namespace App\Support\Auth;

use Symfony\Component\HttpFoundation\Cookie;

class ApiTokenCookieFactory
{
    public static function make(string $token): Cookie
    {
        $maxAge = config('auth_api.max_age_minutes') * 60;

        $domain = config('auth_api.domain');

        return Cookie::create(
            config('auth_api.cookie_name'),
            $token,
            time() + $maxAge,
            config('auth_api.path', '/'),
            is_string($domain) && $domain !== '' ? $domain : null,
            (bool) config('auth_api.secure'),
            (bool) config('auth_api.http_only'),
            false,
            config('auth_api.same_site', 'lax')
        );
    }

    public static function forget(): Cookie
    {
        $domain = config('auth_api.domain');

        return Cookie::create(
            config('auth_api.cookie_name'),
            null,
            1,
            config('auth_api.path', '/'),
            is_string($domain) && $domain !== '' ? $domain : null,
            (bool) config('auth_api.secure'),
            (bool) config('auth_api.http_only'),
            false,
            config('auth_api.same_site', 'lax')
        );
    }
}
