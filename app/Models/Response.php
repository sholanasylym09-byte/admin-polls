<?php
namespace App\Models;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class Response extends \Illuminate\Database\Eloquent\Model{
public $timestamps=false;protected $fillable=['duration','created_at','ip','agent','nonce','suspicious'];function link(){return $this->belongsTo(Link::class)->withTrashed();}
function answers(){return $this->hasMany(Answer::class);}
function time(){return sprintf('%02d:%02d',intdiv($this->duration,60),$this->duration%60);}
}
