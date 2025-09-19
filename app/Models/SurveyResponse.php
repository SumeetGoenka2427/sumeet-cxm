<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    use HasFactory;
    protected $table = 'survey_responses';

    protected $guarded = [];

    public function surveyEntry()
    {
        return $this->belongsTo(SurveyEntry::class, 'survey_entry_id');
    }
}
