<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantVendorConfig extends Model
{
    protected $guarded = [];
    protected $casts = [
        'config_json' => 'encrypted:array', // Auto-encrypts on save, decrypts on retrieval
    ];
}
