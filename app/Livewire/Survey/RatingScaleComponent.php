<?php

namespace App\Livewire\Survey;

use Livewire\Component;

class RatingScaleComponent extends Component
{
    public $ratingScale;
    public $index;
    public $selectedRating = 1;
    public $ratingDesign = 'buttons';

    protected $listeners = ['updateRatingScale', 'updateRatingDesign'];

    public function mount($ratingScale, $ratingDesign, $index)
    {
        $this->ratingScale = $ratingScale;
        $this->ratingDesign = $ratingDesign;
        $this->index = $index;
    }

    public function updatedRatingScale()
    {
        $this->selectedRating = 1; // Reset rating when scale changes
    }

    public function setRating($score)
    {
        $this->selectedRating = $score;
    }

    public function updateRatingScale($index, $scale)
    {
        if ($index == $this->index) {
            $this->ratingScale = (int) $scale;
        }
    }

    public function updateRatingDesign($index, $design)
    {
        if ($index == $this->index) {
            $this->ratingDesign = $design;
        }
    }

    public function render()
    {
        return view('livewire.survey.rating-scale-component');
    }
}
