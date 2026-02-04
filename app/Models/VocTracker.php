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


    public function conversations()
    {
        return $this->hasMany(VocTicketConversation::class, 'tracker_id', 'id')
            ->orderBy('created_at');
    }

    public function employees()
    {
        return $this->hasOne(Employee::class, 'emp_id', 'emp_id');
    }
}
