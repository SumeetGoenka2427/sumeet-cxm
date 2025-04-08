<?php

namespace App\Livewire\Survey;

use Livewire\Component;

class NpsQuestion extends Component
{
    public $index;
    public $ratingScale;
    public $reverseRating = false;

    protected $listeners = [
        'updateNPSScale',
        'updateNPSReverseRating',
    ];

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

    public function updateNPSReverseRating($index, $value)
    {
        if ($index == $this->index) {
            $this->reverseRating = $value;
        }
    }

    public function render()
    {
        return view('livewire.survey.nps-question');
    }
}
