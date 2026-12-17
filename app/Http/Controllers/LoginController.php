<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController
{
    public function login(LoginRequest $r)
    {
        $key = 'login:'.hash('sha256', mb_strtolower($r->name).'|'.$r->ip());
        if (! RateLimiter::tooManyAttempts($key, 5)) {
            if (Auth::attempt($r->validated())) {
                RateLimiter::clear($key);
                $r->session()->regenerate();

                return redirect('/admin');
            }
            RateLimiter::hit($key, 60);
        }

        return back()->withInput($r->only('name'))->withErrors(['name' => RateLimiter::tooManyAttempts($key, 5) ? 'Повторите через '.RateLimiter::availableIn($key).' сек.' : 'Неверный логин или пароль']);
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/admin/login');
    }
}
