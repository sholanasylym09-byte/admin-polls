<?php
namespace App\Models;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class Question extends \Illuminate\Database\Eloquent\Model{
public $timestamps=false;protected $fillable=['text','type','required','position','scale_max','min_choices','max_choices','condition_id'];function options(){return $this->hasMany(Option::class)->orderBy('position');}
}
