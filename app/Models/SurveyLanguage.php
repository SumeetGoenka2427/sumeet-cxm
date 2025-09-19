<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyLanguage extends Model
{
    protected $fillable = [
        'survey_id',
        'language_id',
    ];

    public function language()
    {
        return $this->belongsTo(MasterLanguage::class, 'language_id');
    }

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }
}
