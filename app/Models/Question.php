<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['survey_id', 'type', 'question', 'rating_scale', 'slug', 'scale','design'];

    public function options()
    {
        return $this->hasMany(Option::class);
    }
}
