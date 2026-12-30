<?php

namespace App\Http\Middleware;

use Closure;

class SimpleAuthMiddleware
{
    public function handle($request, Closure $next)
    {
        $cookie = $request->cookie('lumen_auth') ?? ($_COOKIE['lumen_auth'] ?? null);
        $expected = hash_hmac(
            'sha256',
            env('APP_AUTH_USER', 'admin'),
            env('APP_AUTH_KEY', 'lumen-crud-secret-key')
        );

        if (!$cookie || !hash_equals($expected, $cookie)) {
            return redirect('/login');
        }

        return $next($request);
    }
}
