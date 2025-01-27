<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class SurveyQuestionOption extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
       'survey_question_id',
       'option_value',
       'image',
       'extra_option_field',
       'next_question_id'
    ];

    public function nextQuestion() {
        return $this->belongsTo(SurveyQuestion::class,'next_question_id','id');
     }
}
