<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VocAlert extends Model
{
    public $guarded = [];

    public function tracker()
    {
        return $this->hasOne(VocTracker::class, 'voc_id', 'id')->where('instance_count', 2);
    }
}
