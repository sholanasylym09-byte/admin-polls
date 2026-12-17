<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Link extends Model
{
    public $timestamps = false;

    protected $fillable = ['code', 'name', 'cap', 'expires_at'];

    use SoftDeletes;

    public function poll()
    {
        return $this->belongsTo(Poll::class)->withTrashed();
    }

    public function responses()
    {
        return $this->hasMany(Response::class);
    }

    public function state()
    {
        return ! $this->active ? 'неактивна' : ($this->expires_at && $this->expires_at <= now() ? 'истёк срок' : ($this->cap && $this->responses_count >= $this->cap ? 'лимит исчерпан' : 'активна'));
    }
}
