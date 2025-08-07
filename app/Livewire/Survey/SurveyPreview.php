<?php

namespace App\Livewire\Survey;

use App\Models\Question;
use App\Models\Survey;
use App\Models\SurveyQuestionLogic;
use Livewire\Component;
use Livewire\WithFileUploads;

class SurveyPreview extends Component
{
    use WithFileUploads;

    public int $survey_id;
    public $survey;
    public $logicQuestions;
    public $currentQuestions;
    public $triggeredLogicQuestions;
    public $returnToNormalIndex;
    public $pendingLogicQuestions;
    public $normalQuestions;
    public $questions = [];
    public $currentQuestionIndex = 0;
    public $completed = false;
    public $showingLogicQuestion = false;
    public array $visibleQuestionIds = [];
    public $jumpedLogicQuestionId = null;

    public function mount($surveyId)
    {
        $this->survey_id = $surveyId;
        $this->loadQuestions();
    }

    public function loadQuestions()
    {
        $this->survey = Survey::find($this->survey_id);

        $allQuestions = Question::where('survey_id', $this->survey_id)
            ->orderBy('sort_order')
            ->with(['options', 'nextJumpQuestion'])
            ->get()
            ->map(function ($question) {
                return [
                    'id' => $question->id,
                    'type' => $question->type,
                    'scale' => $question->scale,
                    'design' => $question->design,
                    'question_text' => $question->question,
                    'options' => $question->options->select('id', 'option', 'image')->toArray(),
                    'matrixColumn' => $question->options->where('option_type', 'matrix_column')->pluck('option')->toArray(),
                    'matrixRow' => $question->options->where('option_type', 'matrix_row')->pluck('option')->toArray(),
                    'nextJumpQuestion' => $question->nextJumpQuestion,
                    'selected' => [],
                ];
            })
            ->toArray();

        $this->normalQuestions = [];
        $this->logicQuestions = [];
        $this->triggeredLogicQuestions = [];

        $logicQuestionIds = SurveyQuestionLogic::where('survey_id', $this->survey_id)
            ->pluck('next_question_id')
            ->unique()
            ->toArray();

        foreach ($allQuestions as $question) {
            if (in_array($question['id'], $logicQuestionIds)) {
                $this->logicQuestions[] = $question;
            } else {
                $this->normalQuestions[] = $question;
            }
        }
        $this->currentQuestions = $this->normalQuestions;
        $this->currentQuestionIndex = 0;
        $this->completed = false;
        $this->returnToNormalIndex = 0;
    }

    public function nextQuestion($answer = null)
    {
        if ($this->completed) {
            return;
        }
        $currentQuestion = $this->currentQuestions[$this->currentQuestionIndex];
        $isRequired = SurveyQuestionLogic::where('next_question_id', $currentQuestion['id'])->first();

        if ($isRequired && $isRequired->is_required) {
            $this->resetErrorBag(); // Clear previous errors before new validation

            switch ($currentQuestion['type']) {
                case 'text':
                    $this->validate([
                        "currentQuestions.{$this->currentQuestionIndex}.answer" => 'required',
                    ]);
                    break;

                case 'datetime':
                    $this->validate([
                        "currentQuestions.{$this->currentQuestionIndex}.datetime" => 'required',
                    ]);
                    break;

                case 'file':
                    $this->validate([
                        "currentQuestions.{$this->currentQuestionIndex}.file" => 'required',
                    ]);
                    break;

                case 'mcq':
                    $this->validate([
                        "currentQuestions.{$this->currentQuestionIndex}.selected" => 'required|array|min:1',
                    ]);
                    break;

                case 'matrix':
                    // Initialize selected array if not exists
                    if (!isset($this->currentQuestions[$this->currentQuestionIndex]['selected'])) {
                        $this->currentQuestions[$this->currentQuestionIndex]['selected'] = [];
                    }
                    $selectedValues = $this->currentQuestions[$this->currentQuestionIndex]['selected'];
                    $hasErrors = false;
                    foreach ($currentQuestion['matrixRow'] as $rowIndex => $row) {
                        if (!isset($selectedValues[$rowIndex])) {
                            $this->addError(
                                "currentQuestions.{$this->currentQuestionIndex}.selected.{$rowIndex}",
                                'Please select an option for: ' . $row
                            );
                            $hasErrors = true;
                        }
                    }

                    if ($hasErrors) {
                        return;
                    }
                    break;
            }
        }

        // Handle question jumps
        $jumped = false;
        if ($currentQuestion['type'] === 'nps') {
            $jumped = $this->handleNpsJump($currentQuestion, $answer);
        } elseif ($currentQuestion['type'] === 'radio' && $currentQuestion['nextJumpQuestion']) {
            $jumped = $this->handleRadioJump($currentQuestion, $answer);
        }

        if (!$jumped) {
            $this->moveToNextQuestion();
        }
    }

    protected function handleNpsJump($currentQuestion, $answer)
    {
        $surveyLogic = $currentQuestion['nextJumpQuestion'];

        if ($answer >= 0 && $answer <= 6) {
            $segment = 'Detractor(0-6)';
        } elseif ($answer >= 7 && $answer <= 8) {
            $segment = 'Passive(7-8)';
        } elseif ($answer >= 9 && $answer <= 10) {
            $segment = 'Promoter(9-10)';
        } else {
            $segment = null;
        }

        if ($segment && $surveyLogic) {
            $matchingLogic = $surveyLogic->firstWhere('trigger_option', $segment);
            if ($matchingLogic) {
                $this->triggeredLogicQuestions[$matchingLogic->next_question_id] = true;
                $this->jumpToQuestion($matchingLogic->next_question_id);
                return true;
            }
        }
        return false;
    }

    protected function handleRadioJump($currentQuestion, $answer)
    {
        $surveyLogic = $currentQuestion['nextJumpQuestion'];
        $matchingLogic = $surveyLogic->firstWhere('trigger_option', $answer);

        if ($matchingLogic) {
            $this->triggeredLogicQuestions[$matchingLogic->next_question_id] = true;
            $this->jumpToQuestion($matchingLogic->next_question_id);
            return true;
        }
        return false;
    }

    protected function jumpToQuestion($questionId)
    {
        $index = collect($this->logicQuestions)->search(function ($q) use ($questionId) {
            return $q['id'] === $questionId;
        });
        if ($index !== false) {
            $this->returnToNormalIndex = $this->currentQuestionIndex + 1;
            $this->currentQuestions = [$this->logicQuestions[$index]];
            $this->currentQuestionIndex = 0;
            return;
        }

        $index = collect($this->normalQuestions)->search(function ($q) use ($questionId) {
            return $q['id'] === $questionId;
        });

        if ($index !== false) {
            $this->currentQuestions = $this->normalQuestions;
            $this->currentQuestionIndex = $index;
        } else {
            $this->completed = true;
        }
    }

    protected function moveToNextQuestion()
    {
        $this->currentQuestionIndex++;

        if (
            $this->currentQuestionIndex >= count($this->currentQuestions) &&
            count($this->currentQuestions) === 1 &&
            isset($this->triggeredLogicQuestions[$this->currentQuestions[0]['id']])
        ) {

            $this->currentQuestions = $this->normalQuestions;
            $this->currentQuestionIndex = $this->returnToNormalIndex;
        }

        if ($this->currentQuestionIndex >= count($this->currentQuestions)) {
            if ($this->currentQuestions === $this->normalQuestions) {

                $this->completed = true;
            } else {
                $this->completed = true;
            }
        }
    }
    public function render()
    {
        return view('livewire.survey.survey-preview');
    }
}
