<?php

namespace App\Livewire\dashboard;

use Livewire\Component;
use App\Models\Campaign;
use App\Models\Survey;

class SentimentAnalysis extends Component
{
    public $campaignId = null;
    public $campaignSentimentsByTouchpoint = null;
    public $campaignSentimentsByProduct = null;

    public function mount($campaignId = null)
    {
        $this->campaignId = $campaignId;
        $this->campaignSentimentsByTouchpoint = Survey::all();
    }

    public function render()
    {
        return view('livewire.dashboard.sentiment-analysis');
    }
}
