<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\Token;
use App\Services\Reports;
use Illuminate\Support\Facades\RateLimiter;

class TokenController
{
    public function index()
    {
        return view('tokens', ['tokens' => Token::all()]);
    }

    public function create()
    {
        $key = bin2hex(random_bytes(32));
        Token::create(['digest' => hash('sha256', $key), 'created_at' => now()]);

        return back()->with('ok', 'Скопируйте токен сейчас · '.$key);
    }

    public function revoke(Token $token)
    {
        $token->delete();

        return back()->with('ok', 'Токен отозван');
    }

    public function stats($poll, Reports $reports)
    {
        $t = Token::whereDigest(hash('sha256', request()->bearerToken() ?? ''))->first();
        if (! $t) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        if (! RateLimiter::attempt("api:$t->id", 60, fn () => true)) {
            return response()->json(['error' => 'Too many requests'], 429);
        }
        $p = Poll::find($poll);

        return $p ? response()->json($reports->stats($p)) : response()->json(['error' => 'Not found'], 404);
    }
}
