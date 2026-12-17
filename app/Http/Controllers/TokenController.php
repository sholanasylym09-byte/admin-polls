<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class TokenController {
function index(){return view('tokens',['tokens'=>Token::all()]);}
function create(){$key=bin2hex(random_bytes(32));Token::create(['digest'=>hash('sha256',$key),'created_at'=>now()]);return back()->with('ok','Скопируйте токен сейчас · '.$key);}
function revoke(Token $token){$token->delete();return back()->with('ok','Токен отозван');}
function stats($poll,\App\Services\Reports $reports){
$t=Token::whereDigest(hash('sha256',request()->bearerToken()??''))->first();
if(!$t)return response()->json(['error'=>'Unauthorized'],401);
if(!\Illuminate\Support\Facades\RateLimiter::attempt("api:$t->id",60,fn()=>true))return response()->json(['error'=>'Too many requests'],429);
$p=Poll::find($poll);return $p?response()->json($reports->stats($p)):response()->json(['error'=>'Not found'],404);
}
}
