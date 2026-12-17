<?php
namespace App\Http\Requests;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class LinkRequest extends \Illuminate\Foundation\Http\FormRequest{
function rules():array{return ['name'=>'required|string|max:64','cap'=>'nullable|integer|min:1','expires_at'=>'nullable|date|after:'.now('Asia/Almaty')->format('Y-m-d H:i:s')];}
}
