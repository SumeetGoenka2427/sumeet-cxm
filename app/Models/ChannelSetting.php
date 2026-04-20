<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChannelSetting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'sms' => 'array',
        'email' => 'array',
    ];
}
