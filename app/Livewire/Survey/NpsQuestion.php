<?php

namespace App\Livewire\Survey;

use Livewire\Component;

class NpsQuestion extends Component
{
    public $index;
    public $ratingScale;

    protected $listeners = ['updateNPSScale'];

    public function mount($ratingScale, $index)
    {
        $this->ratingScale = $ratingScale;
        $this->index = $index;
    }

    public function updateNPSScale($index, $scale)
    {
        if ($index == $this->index) {
            $this->ratingScale = (int) $scale;
        }
    }

    public function render()
    {
        return view('livewire.survey.nps-question');
    }
}
