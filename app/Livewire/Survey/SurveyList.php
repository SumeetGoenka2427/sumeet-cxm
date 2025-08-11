<?php

namespace App\Livewire\Survey;

use Livewire\Component;
use App\Models\Survey;

class SurveyList extends Component
{
    public $surveys;
    public $showModal = false;
    public $surveyName = '';
    public $detailedPage ;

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
            'detailed_page' => $this->detailedPage,
        ]);

        $this->closeModal();
        $this->loadSurveys();

        return redirect()->route(
            $this->detailedPage ? 'survey-landing' : 'create-survey',
            ['surveyId' => $survey->id]
        );
    }

    public function render()
    {
        return view('livewire.survey.survey-list');
    }
}
