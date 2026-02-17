<?php

namespace App\Livewire\survey;

use Livewire\Component;

class QrCode extends Component
{
    public $surveyId;

    public function render()
    {
        return view('livewire.survey.qr-code');
    }
}
