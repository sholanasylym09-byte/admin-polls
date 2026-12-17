<?php

use App\Http\Controllers\AdminController as A;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\TokenController as T;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');
Route::get('api/polls/{poll}/stats', [T::class, 'stats']);
Route::prefix('admin')->group(function () {
    Route::view('login', 'login')->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::middleware('auth')->group(function () {
        Route::post('logout', [LoginController::class, 'logout']);
        foreach (['' => 'index', 'polls' => 'index', 'trash' => 'index', 'categories' => 'categories', 'audit' => 'audit', 'polls/{poll}/links' => 'links'] as $uri => $method) {
            Route::get($uri, [A::class, $method]);
        }
        foreach (['responses', 'responses/export', 'stats'] as $page) {
            Route::get("polls/{poll}/$page", [A::class, 'report'])->withTrashed();
        }
        Route::middleware('can:write')->group(function () {
            Route::get('tokens', [T::class, 'index']);
            Route::post('tokens', [T::class, 'create']);
            Route::post('tokens/{token}', [T::class, 'revoke']);
            Route::get('polls/create', [A::class, 'edit']);
            Route::get('polls/{poll}/edit', [A::class, 'edit']);
            foreach (['categories/{category?}' => 'category', 'categories/{category}/delete' => 'remove', 'polls/{poll?}' => 'save', 'polls/{poll}/links' => 'link', 'polls/{poll}/{op}' => 'action', 'links/{link}/{op}' => 'toggle', 'responses/{response}/exclude' => 'exclude'] as $path => $method) {
                Route::post($path, [A::class, $method]);
            }
        });
    });
});
Route::get('{code}', [SurveyController::class, 'show'])->where('code', '[a-z0-9]{8}');
Route::post('{code}', [SurveyController::class, 'send'])->where('code','[a-z0-9]{8}')->middleware('throttle:survey');
