<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunicationLog extends Model
{
    protected $fillable = ['tenant_id', 'channel', 'vendor', 'recipient', 'status', 'request_payload', 'error_message'];
    protected $casts = ['request_payload' => 'array'];
}
