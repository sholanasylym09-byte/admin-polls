<?php
namespace App\Http\Requests;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class FilterRequest extends \Illuminate\Foundation\Http\FormRequest{
function rules():array{return ['link'=>'nullable|integer','from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d','suspect'=>'nullable|boolean','user'=>'nullable|integer','entity'=>'nullable|string'];}
}
