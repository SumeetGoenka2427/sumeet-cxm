<?php

namespace App\Livewire\Survey;

use Livewire\Component;
use App\Models\Survey;
use Illuminate\Support\Facades\Auth;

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
        $userId = Auth::id();
        if (!$userId) {
            $this->surveys = collect();
            return;
        }
        $this->surveys = Survey::where('client_id', $userId)->get();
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

        $userId = Auth::id();
        if (!$userId) {
            abort(403);
        }

        $survey = Survey::create([
            'name' => $this->surveyName,
            'client_id' => $userId,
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
