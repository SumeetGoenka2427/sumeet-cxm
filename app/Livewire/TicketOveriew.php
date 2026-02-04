<?php

namespace App\Livewire;

use App\Models\VocTicketConversation;
use App\Models\VocTracker;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TicketOveriew extends Component
{
    public $id;
    public $vocTracker;
    public $agents = [];
    public $selectedAgent = null;

    public function mount($id)
    {
        $this->id = $id;

        $this->vocTracker = VocTracker::with([
            'vocAlerts.customer',
            'conversations',
            'employees'
        ])->findOrFail($id);

        $this->agents = [
            (object)['emp_id' => 1, 'name' => 'Sarah Mitchell'],
            (object)['emp_id' => 2, 'name' => 'Alex Thompson'],
            (object)['emp_id' => 3, 'name' => 'Sam Anderson'],
            (object)['emp_id' => 4, 'name' => 'Priya Sharma'],
        ];
    }

    public function assignAgent()
    {
        if (!$this->selectedAgent) return;

        $agent = collect($this->agents)
            ->firstWhere('emp_id', $this->selectedAgent);

        if (!$agent) return;

        // Update tracker
        $this->vocTracker->update([
            'emp_id' => $agent->emp_id,
            'assigned_to' => $agent->name,
            'action_status' => 'OPEN',
        ]);

        // Save conversation event
        VocTicketConversation::create([
            'voc_id' => $this->vocTracker->voc_id,
            'tracker_id' => $this->vocTracker->id,
            'survey_id' => null,
            'message_type' => 'SYSTEM',
            'sender_type' => 'SYSTEM',
            'sender_id' => Auth::id(),
            'sender_name' => 'System',
            'message' => "Ticket assigned to {$agent->name}",
            'is_internal' => 0,
            'is_customer_visible' => 1,
            'attachment_path' => null,
        ]);

        // Reload conversations
        $this->vocTracker->load('conversations', 'employees');

        $this->dispatch('closeAssignModal');
    }

    public function render()
    {
        return view('livewire.ticket-overiew');
    }
}
