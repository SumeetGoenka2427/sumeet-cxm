<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VocTracker extends Model
{
    protected $table = 'emp_voc_behaviour_tracker';
    public $guarded = [];


    public function vocAlerts()
    {
        return $this->hasOne(VocAlert::class, 'id', 'voc_id')->with('customer');
    }
    public function vocTicket()
    {
        return $this->hasOne(VocTicketConversation::class, 'tracker_id', 'id');
    }
}
