<?php

namespace App\Livewire\Survey;

use Livewire\Component;

class NpsQuestion extends Component
{
    public $index;
    public $ratingScale;
    public $selectedScore;
    public $reverseRating = false;
    public $selectedRating = null;

    protected $listeners = [
        'updateNPSScale',
        'updateNPSReverseRating',
        'updateSelectedRating'
    ];

    public function mount($ratingScale, $index)
    {
        $this->ratingScale = $ratingScale;
        $this->index = $index;
    }
    public function selectScore($score)
    {
        $this->selectedScore = $score;
    }
    public function updateNPSScale($index, $scale)
    {
        if ($index == $this->index) {
            $this->ratingScale = (int) $scale;
        }
    }
    public function selectRating($value)
    {
        $this->selectedRating = (int) $value;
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
