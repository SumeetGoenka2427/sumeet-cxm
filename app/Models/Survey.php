<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Survey extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'surveys';

    protected $guarded = [];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }
    public function otherConfig()
    {
        return $this->hasOne(OtherConfig::class, 'survey_id');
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
