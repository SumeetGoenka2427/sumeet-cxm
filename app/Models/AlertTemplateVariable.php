<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertTemplateVariable extends Model
{
    protected $fillable = [
        'alert_template_id',
        'variable_name'
    ];
}
