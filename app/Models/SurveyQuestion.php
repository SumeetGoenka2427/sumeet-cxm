<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class SurveyQuestion extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
       'survey_id',
       'question',
       'description',
       'is_required',
       'other_option',
       'question_type',
       'option_type',
       'image',
       'sort'
    ];

    public function getSurveyOption() {
        return $this->hasMany('App\Models\SurveyQuestionOption','survey_question_id','id');
     }
     public function getSurveyOptionTime()
     {
         $current_time = Carbon::now()->format('H:i:s');
         return $this->hasMany(SurveyQuestionOption::class, 'survey_question_id', 'id')->where('time', '<', $current_time);
     }
    public function getSurveyOptionWithCondition() {
        return $this->hasMany('App\Models\SurveyQuestionOption','survey_question_id','id')->where('extra_option_field','1');
    }
     public function options()
     {
        return $this->belongsToMany(SurveyQuestionOption::class,'question_logics','question_id','option_id')
                    ->withPivot('next_question_id');
     }

     public function questionTranslations()
     {
         return $this->hasMany(SurveyQuestionsLanguage::class,'question_id','id');
     }
}
