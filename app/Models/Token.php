<?php
namespace App\Models;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class Token extends \Illuminate\Database\Eloquent\Model{
public $timestamps=false;protected $fillable=['digest','created_at'];
}
