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


    protected $fillable = [
        'survey_link_qrcode','hit_count','is_published'
     ];

     public function getSurveyQuestion() {
        return $this->hasMany(SurveyQuestion::class);
     }
}
