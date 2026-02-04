<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VocAlert extends Model
{
    public $guarded = [];

    public function tracker()
    {
        return $this->hasOne(VocTracker::class, 'voc_id', 'id')->where('instance_count', 1);
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'id', 'cust_id');
    }
    public function employees()
    {
        return $this->hasOne(Employee::class, 'id', 'emp_id');
    }
}
