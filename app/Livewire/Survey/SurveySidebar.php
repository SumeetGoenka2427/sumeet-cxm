<?php

namespace App\Livewire\Survey;

use Livewire\Component;

class SurveySidebar extends Component
{

    public function addQuestion($type)
    {
        $this->dispatch('question-added', type: $type);
    }


    public function render()
    {
        return view('livewire.survey.survey-sidebar');
    }
}
