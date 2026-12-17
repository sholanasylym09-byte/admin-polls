<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\{Auth,RateLimiter};
class LoginController {
function login(\App\Http\Requests\LoginRequest $r){
$key='login:'.hash('sha256',mb_strtolower($r->name).'|'.$r->ip());
if(!RateLimiter::tooManyAttempts($key,5)){
if(Auth::attempt($r->validated())){RateLimiter::clear($key);$r->session()->regenerate();return redirect('/admin');}
RateLimiter::hit($key,60);
}
return back()->withInput($r->only('name'))->withErrors(['name'=>RateLimiter::tooManyAttempts($key,5)?'Повторите через '.RateLimiter::availableIn($key).' сек.':'Неверный логин или пароль']);
}
function logout(){Auth::logout();session()->invalidate();session()->regenerateToken();return redirect('/admin/login');}
}
