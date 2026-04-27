<?php

namespace App\Livewire;

use Livewire\Component;

class Filters extends Component
{
    public $start_date;
    public $end_date;
    public $channel;
    public $survey;
    public $status;

    public function applyFilters()
    {
        $this->dispatch('filtersApplied', [
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'channel' => $this->channel,
            'survey' => $this->survey,
            'status' => $this->status,
        ]);
    }

    public function resetFilters()
    {
        $this->reset(['start_date', 'end_date', 'channel', 'survey', 'status']);

        $this->dispatch('filtersApplied', []);
    }

    public function export()
    {
        $this->dispatch('exportData');
    }

    public function render()
    {
        return view('livewire.filters');
    }
}
