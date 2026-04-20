<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChannelTemplate extends Model
{
    protected $table = 'channel_templates';
    protected $guarded = [];
    protected $casts = [
        'variables' => 'array',
    ];


    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }
}
