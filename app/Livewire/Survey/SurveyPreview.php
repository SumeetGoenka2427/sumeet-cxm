<?php

namespace App\Livewire\Survey;

use App\Models\Question;
use App\Models\Survey;
use App\Models\SurveyQuestionLogic;
use App\Models\SurveyQuestionsLanguage;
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
    public $selectedTemplate = 'default';
    public string $selectedLanguage = 'en';
    public $showQuestions = false;

    
    public $previewDevice = 'desktop';
    public $previewWidth = '100%';
    public $previewHeight = '600px';
    public $previewMaxWidth = '1200px';


    public function startSurvey()
    {
        $this->language();
        $this->changeTemplate($this->selectedTemplate);
        $this->showQuestions = true;
        $this->setPreviewDevice('desktop'); 
    }


    public function setPreviewDevice($device)
    {
        $this->previewDevice = $device;

        switch ($device) {
            case 'mobile':
                $this->previewWidth = '375px';
                $this->previewHeight = '667px';
                $this->previewMaxWidth = '375px';
                break;

            case 'tablet':
                $this->previewWidth = '768px';
                $this->previewHeight = '1024px';
                $this->previewMaxWidth = '768px';
                break;

            case 'desktop':
            default:
                $this->previewWidth = '100%';
                $this->previewHeight = '600px';
                $this->previewMaxWidth = '1200px';
                break;
        }
    }

    public function getDeviceDisplayText()
    {
        switch ($this->previewDevice) {
            case 'mobile':
                return 'Width: 375px | Height: 667px (iPhone)';
            case 'tablet':
                return 'Width: 768px | Height: 1024px (iPad)';
            case 'desktop':
            default:
                return 'Width: 100% | Height: 600px (Desktop)';
        }
    }


    public function mount($surveyId)
    {
        $this->survey_id = $surveyId;
        $this->selectedLanguage = session('locale', 'en');

        $this->loadQuestions();
    }
    public function changeTemplate($template)
    {
        $this->selectedTemplate = $template;
    }
    public function language()
    {
        if ($this->survey->is_multilingual == 1) {

            session(['locale' => $this->selectedLanguage]);
            app()->setLocale($this->selectedLanguage);
        } else {
            session(['locale' => 'en']);
            app()->setLocale('en');
        }

        $this->loadQuestions();
    }
    public function loadQuestions()
    {
        $this->survey = Survey::with('languages')->find($this->survey_id);

        if ($this->survey->is_multilingual == 0) {
            $this->showQuestions = false;
        } else {
            $savedTranslations = SurveyQuestionsLanguage::where('survey_id', $this->survey_id)
                ->exists();
            if (!$savedTranslations) {
                session()->flash('error', 'First Convert all Languages');
                return redirect()->route('surveyList', ['surveyId' => $this->survey_id]);
            }
        }

        $savedTranslations = SurveyQuestionsLanguage::where('survey_id', $this->survey_id)
            ->get()
            ->groupBy('language_code');

        $allQuestions = Question::where('survey_id', $this->survey_id)
            ->orderBy('sort_order')
            ->with(['options', 'nextJumpQuestion'])
            ->get()
            ->map(function ($question) use ($savedTranslations) {
                $text = $question->question;

                if ($this->selectedLanguage && isset($savedTranslations[$this->selectedLanguage])) {
                    $questionTranslation = $savedTranslations[$this->selectedLanguage]
                        ->where('question_id', $question->id)
                        ->whereNull('option_id')
                        ->first();

                    if ($questionTranslation) {
                        $text = $questionTranslation->translated_text;
                    }
                }

                return [
                    'id' => $question->id,
                    'type' => $question->type,
                    'displayType' => $question->type, 
                    'scale' => $question->scale,
                    'design' => $question->design,
                    'question_text' => $text,
                    'options' => $question->options->map(function ($opt) use ($savedTranslations) {
                        $translated = $opt->option;

                        if ($this->selectedLanguage && isset($savedTranslations[$this->selectedLanguage])) {
                            $optTranslation = $savedTranslations[$this->selectedLanguage]
                                ->where('option_id', $opt->id)
                                ->first();

                            if ($optTranslation) {
                                $translated = $optTranslation->translated_text;
                            }
                        }

                        return [
                            'id' => $opt->id,
                            'option' => $translated,
                            'image' => $opt->image,
                        ];
                    })->toArray(),
                    'matrixColumn' => $question->options
                        ->where('option_type', 'matrix_column')
                        ->pluck('option')
                        ->toArray(),
                    'matrixRow' => $question->options
                        ->where('option_type', 'matrix_row')
                        ->pluck('option')
                        ->toArray(),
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
            $this->resetErrorBag(); 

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
        $logicQuestionIndex = collect($this->logicQuestions)->search(function ($q) use ($questionId) {
            return $q['id'] === $questionId;
        });

        if ($logicQuestionIndex !== false) {
            $logicQuestion = $this->logicQuestions[$logicQuestionIndex];
            $this->returnToNormalIndex = $this->currentQuestionIndex + 1;

            $this->currentQuestions = [$logicQuestion];
            $this->currentQuestionIndex = 0;
            return;
        }

        
        $normalQuestionIndex = collect($this->normalQuestions)->search(function ($q) use ($questionId) {
            return $q['id'] === $questionId;
        });

        if ($normalQuestionIndex !== false) {
            $this->currentQuestions = $this->normalQuestions;
            $this->currentQuestionIndex = $normalQuestionIndex;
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
        return view('livewire.survey.survey-preview', [
            'templateView' => "livewire.survey.survey-templates.{$this->selectedTemplate}",
        ]);
    }
}
