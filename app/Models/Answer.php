<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    public $timestamps = false;

    protected $fillable = ['question_id', 'question', 'value'];

    public function options()
    {
        return $this->belongsToMany(Option::class, 'choices')->withPivot('label');
    }

    public function display()
    {
        return $this->value ?? $this->options->pluck('pivot.label')->join(' | ');
    }
}
