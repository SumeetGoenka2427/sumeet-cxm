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
    public int $currentQuestionIndex = 0;
    public array $answers = [];
    public $receivedRating;

    protected $listeners = ['ratingSelected'];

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
                $formatted = [
                    'id' => $question->id,
                    'type' => $question->type,
                    'scale' => $question->scale,
                    'question_text' => $question->question,
                    'design' => $question->design,
                    'selected' => null,
                ];
                if ($question->type === 'matrix') {
                    $formatted['rows'] = $question->options->where('option_type', 'row')->pluck('option')->toArray();
                    $formatted['columns'] = $question->options->where('option_type', 'column')->pluck('option')->toArray();
                } else {
                    $formatted['options'] = $question->options->pluck('option')->toArray();
                }
                return $formatted;
            })
            ->toArray();
    }

    public function nextQuestion()
    {
        $current = $this->questions[$this->currentQuestionIndex];
        $answered = false;

        if (in_array($current['type'], ['text', 'input'])) {
            $answered = !empty($current['text'] ?? $current['selected'] ?? null);
        } elseif (in_array($current['type'], ['radio', 'rating', 'nps'])) {
            if ($current['type'] === 'nps') {
                $answered = !is_null($this->receivedRating);
            }
            else {
                $answered = !is_null($current['selected'] ?? null);
            }
        } elseif ($current['type'] === 'mcq') {
            $this->currentQuestionIndex++;
            $answered = is_array($current['selected'] ?? null) && count($current['selected']) > 0;
        }

        if ($answered) {
            $this->answers[$this->currentQuestionIndex] = $current;
            if ($this->currentQuestionIndex < count($this->questions) - 1) {
                $this->currentQuestionIndex++;
            }
        } else {
        }
    }

    public function ratingSelected($rating)
    {
        $this->receivedRating = $rating;
    }

    public function submitSurvey()
    {
        dd($this->answers);
    }

    public function render()
    {
        return view('livewire.survey.survey-preview');
    }
}
