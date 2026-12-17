<?php
namespace App\Models;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class Category extends \Illuminate\Database\Eloquent\Model{
public $timestamps=false;protected $fillable=['title'];function polls(){return $this->hasMany(Poll::class);}
}
