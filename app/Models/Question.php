<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    public $timestamps = false;

    protected $fillable = ['text', 'type', 'required', 'position', 'scale_max', 'min_choices', 'max_choices', 'condition_id'];

    public function options()
    {
        return $this->hasMany(Option::class)->orderBy('position');
    }
}
