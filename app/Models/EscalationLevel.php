<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EscalationLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'level_number',
        'tat_hours',
        'escalate_to',
        'email_template',
        'email_subject',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'escalate_to', 'id');
    }
    public function ccRecipients()
    {
        return $this->hasMany(EscalationCcRecipient::class);
    }
}
