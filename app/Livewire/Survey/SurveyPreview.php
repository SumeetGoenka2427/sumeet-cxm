<?php

namespace App\Livewire\Survey;

use App\Models\Question;
use App\Models\Survey;
use Livewire\Component;

class SurveyPreview extends Component
{
    public int $survey_id;
    public $survey;
    public array $questions = [];

    public function mount($surveyId)
    {
        $this->survey_id = $surveyId;
        $this->loadQuestions();
    }

    public function loadQuestions()
    {
        $this->survey = Survey::where('id', $this->survey_id)->first();
        $this->questions = Question::where('survey_id', $this->survey_id)
            ->with('options')
            ->get()
            ->map(function ($question) {
                return [
                    'id' => $question->id,
                    'type' => $question->type,
                    'scale' => $question->scale,
                    'question_text' => $question->question,
                    'options' => $question->options->pluck('option')->toArray(),
                    'selected' => null,
                ];
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.survey.survey-preview');
    }
}
