<?php

namespace App\Livewire\Survey;

use App\Models\Survey;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LandingPage extends Component
{
    public $surveyId;



    public function render()
    {
        $userId = Auth::id();

        $query = Survey::query()
            ->where('client_id', $userId)
            ->latest();
        $surveys = $query->get();

        return view('livewire.survey.landing-page', compact('surveys'));
    }
}
