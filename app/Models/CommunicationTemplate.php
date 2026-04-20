<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunicationTemplate extends Model
{
    protected $fillable = ['tenant_id', 'vendor_key', 'channel', 'content', 'subject', 'variables', 'is_active'];
    protected $casts = ['variables' => 'array'];
}
