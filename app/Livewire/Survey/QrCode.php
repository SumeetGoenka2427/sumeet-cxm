<?php

namespace App\Livewire\Survey;

use Livewire\Component;

class QrCode extends Component
{
    public $surveyId;
    public $surveyUrlId;
    public function mount($surveyId)
    {
        $this->surveyUrlId = base64_encode($surveyId);
    }
    public function render()
    {
        return view('livewire.survey.qr-code');
    }
}
