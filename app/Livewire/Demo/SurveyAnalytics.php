<?php

namespace App\Livewire\Demo;

use Livewire\Component;

class SurveyAnalytics extends Component
{
    public $chartLabels = [];
    public $npsData = [];
    public $csatData = [];

    public function mount()
    {
        $this->chartLabels = ['Oct 1', 'Oct 5', 'Oct 10', 'Oct 15', 'Oct 20', 'Oct 25', 'Oct 30'];
        $this->npsData = [65, 68, 64, 72, 74, 75, 73];
        $this->csatData = [82, 84, 87, 85, 86, 90, 88];
    }

    public function refreshChart()
    {
        $this->dispatch('updateChart', [
            'labels' => $this->chartLabels,
            'nps' => $this->npsData,
            'csat' => $this->csatData
        ]);
    }

    public function render()
    {
        return view('livewire.demo.survey-analytics');
    }
}
