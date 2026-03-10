<?php

namespace App\Livewire;

use Livewire\Component;

class ActionPlanning extends Component
{
    public $survey_id;
    public $category_id;

    public $rule_type = 'priority';
    public $priority;

    public $incident_count = 3;

    public $grouping = [];

    public $action = 'reply';

    public $notifications = [
        'customer_auto_reply' => false,
        'support_initiation' => false,
        'support_closure' => false,
        'customer_initiation' => false,
        'customer_closure' => false
    ];

    public function render()
    {
        return view('livewire.action-planning');
    }
}
