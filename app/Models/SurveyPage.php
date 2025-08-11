<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyPage extends Model
{
    protected $fillable = [
        'survey_id',
        'title',
        'description',
        'page_number',
        'other',
    ];
}
