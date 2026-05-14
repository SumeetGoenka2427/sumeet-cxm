<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertTemplate extends Model
{
    protected $guarded = [];
    protected $casts = [
        'channels' => 'array',
    ];

    public function variables()
    {
        return $this->hasMany(AlertTemplateVariable::class);
    }
}
