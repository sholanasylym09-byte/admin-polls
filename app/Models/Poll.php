<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Poll extends Model
{
    protected $fillable = ['title', 'description', 'category_id', 'starts_at', 'ends_at'];

    use SoftDeletes;

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('position');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function links()
    {
        return $this->hasMany(Link::class);
    }

    public function responses()
    {
        return $this->hasManyThrough(Response::class, Link::class)->withTrashedParents();
    }
}
