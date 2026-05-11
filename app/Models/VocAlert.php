<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VocAlert extends Model
{
    public $guarded = [];
    public function assignedUsers()
    {
        return $this->belongsToMany(
            User::class,
            'ticket_assignments',
            'ticket_id',
            'user_id'
        );
    }
    public function tracker()
    {
        return $this->hasOne(VocTracker::class, 'voc_id', 'id')->where('instance_count', 1);
    }
    public function conversationsReview()
    {
        return $this->hasMany(VocTicketConversation::class, 'ticket_id', 'id')
            ->orderBy('created_at')->with('members');
    }
    public function notificationLogs()
    {
        return $this->hasMany(VocNotificationLog::class, 'voc_id');
    }
    public function customer()
    {
        return $this->hasOne(Customer::class, 'id', 'cust_id');
    }
    public function employees()
    {
        return $this->hasOne(Employee::class, 'id', 'emp_id');
    }
    public function members()
    {
        return $this->hasMany(TeamMember::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function survey()
    {
        return $this->belongsTo(Survey::class, 'survey_id');
    }
}
