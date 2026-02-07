<?php

namespace App\Livewire;

use App\Models\VocTicketConversation;
use App\Models\VocTracker;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class TicketOveriew extends Component
{
    use WithFileUploads;
    public $attachments = [];

    public $id;
    public $vocTracker;
    public $agents = [];
    public $selectedAgent = null;
    public $closingMessage = 'Ticket has been closed.';
    public $replyMessage = '';
    public $showAllConversations = false;

    public function prepareReply()
    {
        $this->replyMessage = '';
    }
    public function showAllChats()
    {
        $this->showAllConversations = true;
    }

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
    public function closeTicket()
    {
        if (!$this->vocTracker) return;

        $this->vocTracker->update([
            'action_status' => 'CLOSED',
        ]);

        VocTicketConversation::create([
            'voc_id' => $this->vocTracker->voc_id,
            'tracker_id' => $this->vocTracker->id,
            'survey_id' => null,
            'message_type' => 'SYSTEM',
            'sender_type' => 'SYSTEM',
            'sender_id' => Auth::id(),
            'sender_name' => 'System',
            'message' => 'Ticket has been closed.',
            'is_internal' => 0,
            'is_customer_visible' => 1,
            'attachment_path' => null,
        ]);

        $this->vocTracker->load('conversations');
    }
    public function sendReply()
    {
        $this->validate([
            'replyMessage' => 'required|string',
            'attachments.*' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,mp3,wav,mp4,pdf'
        ]);

        $savedFiles = [];

        if ($this->attachments) {
            foreach ($this->attachments as $file) {
                $path = $file->store('ticket_replies', 'public');
                $savedFiles[] = $path;
            }
        }
        VocTicketConversation::create([
            'voc_id' => $this->vocTracker->voc_id,
            'tracker_id' => $this->vocTracker->id,
            'survey_id' => null,
            'message_type' => 'REPLY',
            'sender_type' => 'AGENT',
            'sender_id' => Auth::id(),
            'sender_name' => Auth::user()->name,
            'message' => $this->replyMessage,
            'is_internal' => 0,
            'attachment_path' => json_encode($savedFiles),
            'is_customer_visible' => 1,
        ]);

        $this->replyMessage = '';

        $this->vocTracker->load('conversations');

        $this->dispatch('closeReplyModal');
    }
    public function removeAttachment($index)
    {
        unset($this->attachments[$index]);
        $this->attachments = array_values($this->attachments);
    }

    public function render()
    {
        return view('livewire.ticket-overiew');
    }
}
