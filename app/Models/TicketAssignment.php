<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketAssignment extends Model
{
    protected $fillable = [
        'ticket_id',
        'user_id',
        'team_id',
        'created_at'
    ];

    public $timestamps = false;
}
