<?php

namespace App\Livewire;

use App\Models\VocTracker;
use Livewire\Component;

class TicketOveriew extends Component
{
    public $id;
    public $vocTracker;

    public function mount($id)
    {
        $this->id = $id;
        $this->vocTracker = VocTracker::where('id', $this->id)->with('vocAlerts', 'vocTicket')->first();
    }

    public function render()
    {
        return view('livewire.ticket-overiew');
    }
}
