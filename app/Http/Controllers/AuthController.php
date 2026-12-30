<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Cookie;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $cookie = $request->cookie('lumen_auth') ?? ($_COOKIE['lumen_auth'] ?? null);
        $expected = $this->expectedToken();

        if ($cookie && hash_equals($expected, $cookie)) {
            return redirect('/employees');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $username = trim((string) $request->input('username'));
        $password = (string) $request->input('password');

        if (
            $username === env('APP_AUTH_USER', 'admin') &&
            $password === env('APP_AUTH_PASS', '123456')
        ) {
            $cookie = new Cookie(
                'lumen_auth',
                $this->expectedToken(),
                time() + (120 * 60),
                '/',
                null,
                false,
                true,
                false,
                Cookie::SAMESITE_LAX
            );

            return redirect('/employees')->withCookie($cookie);
        }

        return view('auth.login', [
            'error' => 'Username atau password salah.',
            'username' => $username,
        ]);
    }

    public function logout()
    {
        $cookie = new Cookie(
            'lumen_auth',
            '',
            time() - 3600,
            '/',
            null,
            false,
            true,
            false,
            Cookie::SAMESITE_LAX
        );

        return redirect('/login')->withCookie($cookie);
    }

    private function expectedToken(): string
    {
        return hash_hmac(
            'sha256',
            env('APP_AUTH_USER', 'admin'),
            env('APP_AUTH_KEY', 'lumen-crud-secret-key')
        );
    }
}
