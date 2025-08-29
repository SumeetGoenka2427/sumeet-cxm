<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['survey_id', 'survey_page_id', 'page_number', 'type', 'question', 'rating_scale', 'slug', 'scale', 'design', 'sort_order'];

    public function options()
    {
        return $this->hasMany(Option::class);
    }
    public function nextJumpQuestion()
    {
        return $this->hasMany(SurveyQuestionLogic::class, 'question_id', 'id');
    }

    public function translations()
    {
        return $this->hasMany(SurveyQuestionsLanguage::class, 'question_id', 'id');
    }
}
