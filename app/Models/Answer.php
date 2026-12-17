<?php
namespace App\Models;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class Answer extends \Illuminate\Database\Eloquent\Model{
public $timestamps=false;protected $fillable=['question_id','question','value'];function options(){return $this->belongsToMany(Option::class,'choices')->withPivot('label');}
function display(){return $this->value??$this->options->pluck('pivot.label')->join(' | ');}
}
