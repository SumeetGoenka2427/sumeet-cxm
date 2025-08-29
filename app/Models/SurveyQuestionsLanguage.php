<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyQuestionsLanguage extends Model
{
    protected $table = 'survey_questions_languages';

    protected $fillable = [
        'survey_id',
        'question_id',
        'language_code',
        'translated_text',
        'option_id',
        'translated_option'
    ];

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function option()
    {
        return $this->belongsTo(Option::class, 'option_id');
    }
}
