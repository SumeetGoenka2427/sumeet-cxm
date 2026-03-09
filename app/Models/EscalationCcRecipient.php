<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EscalationCcRecipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'escalation_level_id',
        'email'
    ];

    public function escalationLevel()
    {
        return $this->belongsTo(EscalationLevel::class);
    }
}
