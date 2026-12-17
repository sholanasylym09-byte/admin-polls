<?php
namespace App\Http\Requests;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class LoginRequest extends \Illuminate\Foundation\Http\FormRequest{
function rules():array{return ['name'=>'required|string|max:255','password'=>'required|string'];}
}
