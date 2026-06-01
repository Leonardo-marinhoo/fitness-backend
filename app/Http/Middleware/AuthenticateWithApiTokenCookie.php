<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateWithApiTokenCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        $cookieName = config('auth_api.cookie_name');

        if (! $request->bearerToken() && $request->cookie($cookieName)) {
            $request->headers->set(
                'Authorization',
                'Bearer '.$request->cookie($cookieName)
            );
        }

        return $next($request);
    }
}
