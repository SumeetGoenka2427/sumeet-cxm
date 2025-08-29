<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterLanguage extends Model
{
    protected $fillable = [
        'name',
        'code',
        'is_active'
    ];

    public function surveyLanguages()
    {
        return $this->hasMany(SurveyLanguage::class, 'language_id');
    }
}
