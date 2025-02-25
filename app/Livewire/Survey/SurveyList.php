<?php

namespace App\Livewire\Survey;

use Livewire\Component;
use App\Models\Survey;

class SurveyList extends Component
{
    public $surveys;
    public $showModal = false;
    public $surveyName = '';

    public function mount()
    {
        $this->loadSurveys();
    }

    public function loadSurveys()
    {
        $this->surveys = Survey::all();
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset('surveyName');
    }

    public function saveSurvey()
    {
        $this->validate([
            'surveyName' => 'required|string|max:255',
        ]);

        $survey = Survey::create([
            'name' => $this->surveyName,
        ]);

        return redirect()->route('create-survey', ['surveyId' => $survey->id]);

        $this->closeModal();
        $this->loadSurveys();
    }

    public function render()
    {
        return view('livewire.survey.survey-list');
    }
}
