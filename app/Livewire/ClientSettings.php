<?php

namespace App\Livewire;

use App\Models\VocAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ClientSettings extends Component
{
    public $showModal = false;
    public $selectedVocId;
    public $selectedVoc;
    public $vocData;
    public function mount()
    {
        $this->vocData = VocAlert::with('tracker')->get();
    }
    public function selectVoc($id)
    {
        $this->selectedVoc = VocAlert::with('tracker')->find($id);
        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedVoc = null;
    }


    public function render()
    {
        return view('livewire.client-settings');
    }
}
