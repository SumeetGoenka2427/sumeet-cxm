<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $guarded = [];


    public function surveys()
    {
        return $this->belongsToMany(Survey::class, 'campaign_survey', 'campaign_id', 'survey_id')->with('questions');
    }
}
