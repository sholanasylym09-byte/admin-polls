<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    public $timestamps = false;

    protected $fillable = ['duration', 'created_at', 'ip', 'agent', 'nonce', 'suspicious'];

    public function link()
    {
        return $this->belongsTo(Link::class)->withTrashed();
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function time()
    {
        return sprintf('%02d:%02d', intdiv($this->duration, 60), $this->duration % 60);
    }
}
