<?php
namespace App\Models;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class Poll extends \Illuminate\Database\Eloquent\Model{
protected $fillable=['title','description','category_id','starts_at','ends_at'];use \Illuminate\Database\Eloquent\SoftDeletes;
function questions(){return $this->hasMany(Question::class)->orderBy('position');}
function category(){return $this->belongsTo(Category::class);}
function links(){return $this->hasMany(Link::class);}
function responses(){return $this->hasManyThrough(Response::class,Link::class)->withTrashedParents();}
}
