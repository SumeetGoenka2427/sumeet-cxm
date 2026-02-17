<?php

namespace App\Livewire\survey;

use Livewire\Component;

class AiAnalysis extends Component
{
    public $surveyId;
    public function render()
    {
        return view('livewire.survey.ai-analysis');
    }
}
