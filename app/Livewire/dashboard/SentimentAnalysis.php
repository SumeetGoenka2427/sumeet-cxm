<?php

namespace App\Livewire\dashboard;

use Livewire\Component;

class SentimentAnalysis extends Component
{
     public $campaignId = null;

      public function mount($campaignId = null)
    {
        $this->campaignId = $campaignId;
    }

    public function render()
    {
        return view('livewire.dashboard.sentiment-analysis');
    }
}
