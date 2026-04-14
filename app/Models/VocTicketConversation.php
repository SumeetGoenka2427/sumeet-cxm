<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VocTicketConversation extends Model
{
    public $guarded = [];
    public function members()
    {
        return $this->belongsTo(TeamMember::class, 'assigned_to', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
