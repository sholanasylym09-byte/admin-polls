<?php
namespace App\Http\Requests;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class SubmitRequest extends \Illuminate\Foundation\Http\FormRequest{
function rules():array{return ['answers'=>'nullable|array','nonce'=>'required|string|size:40|alpha_num'];}
}
