<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use function Pest\Laravel\options;

class SurveyQuestionLogic extends Model
{
    protected $fillable = [
        'survey_id',
        'question_id',
        'trigger_option',
        'terminate',
        'next_question_id',
        'is_required',
    ];
    public function question()
    {
        return $this->hasOne(Question::class, 'id', 'question_id');
    }
    public function nextQuestion()
    {
        return $this->hasOne(Question::class, 'id', 'next_question_id');
    }
    public function option()
    {
        return $this->hasOne(Option::class, 'id', 'trigger_option');
    }
}
