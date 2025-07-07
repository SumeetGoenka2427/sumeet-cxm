<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyEntry extends Model
{
    protected $table = 'survey_entries';

    protected $guarded = [];

    public function responses()
    {
        return $this->hasMany(SurveyResponse::class, 'survey_entry_id');
    }
}
