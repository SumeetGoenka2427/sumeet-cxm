<?php

namespace App\Livewire;

use App\Models\VocAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ClientSettings extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $showModal = false;
    public $selectedVoc = null;

    public function selectVoc($id)
    {
        $this->selectedVoc = VocAlert::with(['tracker', 'customer'])->find($id);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedVoc = null;
    }

    public function render()
    {
        $vocData = VocAlert::with(['tracker', 'customer'])
            ->latest()
            ->paginate(10);

        return view('livewire.client-settings', compact('vocData'));
    }
}
