<?php

namespace App\Livewire\Survey;

use Livewire\Component;

class QrCode extends Component
{
    public $surveyId;
    public function mount($surveyId) {}
    public function render()
    {
        return view('livewire.survey.qr-code');
    }
}
