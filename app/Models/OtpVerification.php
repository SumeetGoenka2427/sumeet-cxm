<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtpVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_id',
        'mobile_number',
        'otp',
        'expires_at',
    ];
    public $timestamps = false;

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    // Scope to get valid OTPs
    public function scopeValid($query)
    {
        return $query->where('expires_at', '>', now())
            ->where('is_verified', false);
    }
}
