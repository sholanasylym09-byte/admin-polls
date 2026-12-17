<?php
namespace App\Models;
use Illuminate\Support\Facades\DB;
use App\Models\{Poll,Question,Link,Category,Option,Response,Answer,Token,User};
use Illuminate\Validation\ValidationException;

class Link extends \Illuminate\Database\Eloquent\Model{
public $timestamps=false;protected $fillable=['code','name','cap','expires_at'];use \Illuminate\Database\Eloquent\SoftDeletes;
function poll(){return $this->belongsTo(Poll::class)->withTrashed();}
function responses(){return $this->hasMany(Response::class);}
function state(){return !$this->active?'неактивна':($this->expires_at && $this->expires_at<=now()?'истёк срок':($this->cap && $this->responses_count >= $this->cap?'лимит исчерпан':'активна'));}
}
