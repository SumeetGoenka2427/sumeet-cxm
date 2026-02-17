<?php

namespace App\Livewire\Survey;

use Livewire\Component;

class LandingPage extends Component
{
    public $surveyId;
    public function render()
    {
        return view('livewire.survey.landing-page');
    }
}
