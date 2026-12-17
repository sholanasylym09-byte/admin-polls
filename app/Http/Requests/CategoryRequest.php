<?php
namespace App\Http\Requests;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class CategoryRequest extends \Illuminate\Foundation\Http\FormRequest{
function rules():array{return ['title'=>['required','string','min:3','max:255',\Illuminate\Validation\Rule::unique('categories')->ignore($this->route('category')?->id)]];}
}
