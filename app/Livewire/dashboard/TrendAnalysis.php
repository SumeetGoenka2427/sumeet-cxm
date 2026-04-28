<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class TrendAnalysis extends Component
{
    public $campaignId = null;

    public function mount($campaignId = null)
    {
        $this->campaignId = $campaignId;
    }

    public function render()
    {
        return view('livewire.dashboard.trend-analysis');
    }
}
