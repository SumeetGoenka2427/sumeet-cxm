<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Survey extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'surveys';

    protected $guarded = [];

    protected static function booted()
    {
        static::addGlobalScope('excludeTemplates', function (Builder $builder) {
            $builder->where('is_template', '!=', 'Y');
        });
    }
    public function campaign()
    {
        return $this->belongsToMany(Campaign::class, 'campaign_survey', 'survey_id', 'campaign_id');
    }
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
    public function otherConfig()
    {
        return $this->hasOne(OtherConfig::class, 'survey_id');
    }
    public function surveyBehaviour()
    {
        return $this->hasOne(SurveyBehaviorSetting::class, 'survey_id');
    }
    public function surveyTheme()
    {
        return $this->hasOne(SurveyThemingSetting::class, 'survey_id');
    }

    public function languages()
    {
        return $this->belongsToMany(
            MasterLanguage::class,
            'survey_languages',
            'survey_id',
            'language_id'
        );
    }
}
