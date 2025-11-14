<?php

namespace App\Livewire\Survey;

use App\Models\Question;
use App\Models\Survey;
use App\Models\SurveyQuestionLogic;
use App\Models\SurveyQuestionsLanguage;
use App\Models\SurveyThemingSetting;
use Livewire\Component;
use Livewire\WithFileUploads;

class SurveyPreview extends Component
{
    use WithFileUploads;

    public int $survey_id;
    public $survey;
    public $selectedScore;
    public $currentQuestions;
    public $currentQuestionIndex = 0;
    public $completed = false;
    public $selectedTemplate = 'default';
    public string $selectedLanguage = 'en';
    public $showQuestions = false;

    public $previewDevice = 'mobile';
    public $previewWidth = '100%';
    public $previewHeight = '600px';
    public $previewMaxWidth = '1200px';
    public $infoFields = false;
    public $infoFieldsData;
    public $userInfo = [];
    public $theme;
    public  $onlyMobile = false;
    public  $onlyLanguage = null;

    protected $listeners = ['refreshPreview' => 'reloadPreview'];

    public function startSurvey()
    {
        $this->language();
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

    public function mount($surveyId, $onlyMobile = false, $onlyLanguage = null)
    {
        $this->survey_id = $surveyId;
        $this->onlyMobile = $onlyMobile;
        $this->onlyLanguage = $onlyLanguage;

        $this->selectedLanguage = 'en';
        if ($this->onlyMobile) {
            $this->previewDevice = 'mobile';
            $this->previewWidth = '375px';
        }
        if ($this->onlyLanguage) {
            // session(['locale' => $this->onlyLanguage]);
            // app()->setLocale($this->onlyLanguage);
            $this->selectedLanguage = $onlyLanguage;
        }

        $this->loadQuestions();
        $this->setPreviewDevice('mobile');
        $this->theme = SurveyThemingSetting::where('survey_id', $this->survey_id)->first();
    }

    public function reloadPreview()
    {
        $this->mount($this->survey_id, true);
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
        $this->survey = Survey::withoutGlobalScope('excludeTemplates')->with('languages')->find($this->survey_id);
        if ($this->survey->info_fields != null && empty($this->userInfo)) {
            $this->infoFields = true;
            $this->infoFieldsData = json_decode($this->survey->info_fields);
        }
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
        $requiredByQuestionId = SurveyQuestionLogic::where('survey_id', $this->survey_id)
            ->get()
            ->groupBy('next_question_id')
            ->map(function ($group) {
                return (bool) $group->max('is_required');
            })
            ->toArray();

        $allQuestions = Question::where('survey_id', $this->survey_id)
            ->orderBy('sort_order')
            ->with(['options', 'nextJumpQuestion'])
            ->get()
            ->map(function ($question) use ($savedTranslations, $requiredByQuestionId) {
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
                    'is_required' => $requiredByQuestionId[$question->id] ?? false,
                    'selected' => [],
                    'score' => null,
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

        $this->currentQuestions = $allQuestions;
        $this->currentQuestionIndex = 0;
        $this->completed = false;
    }

    public function saveUserInfo()
    {
        $rules = [];
        $messages = [];
        foreach ($this->infoFieldsData as $index => $field) {
            if ($field->is_required) {
                $rules["userInfo.$index"] = 'required';
                $messages["userInfo.$index.required"] = "{$field->label} is required.";
            }
        }
        if (!empty($rules)) {
            $this->validate($rules, $messages);
        }
        $this->infoFields = false;
        $this->js("toastr.success('Information saved successfully!')");
    }


    public function nextQuestion($answer = null)
    {
        // dd(1);
        if ($this->completed) {
            return;
        }

        $currentQuestion = $this->currentQuestions[$this->currentQuestionIndex];
        $isRequired = $currentQuestion['is_required'] ?? false;

        if ($isRequired) {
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

        if (!$segment || !$surveyLogic) {
            return false;
        }

        $matchingLogic = null;
        if ($surveyLogic instanceof \Illuminate\Support\Collection) {
            $matchingLogic = $surveyLogic->firstWhere('trigger_option', $segment);
        } elseif (is_array($surveyLogic)) {
            foreach ($surveyLogic as $logic) {
                if (($logic['trigger_option'] ?? null) === $segment) {
                    $matchingLogic = $logic;
                    break;
                }
            }
        }

        if (!$matchingLogic) {
            return false;
        }

        $nextQuestionId = is_array($matchingLogic) ? ($matchingLogic['next_question_id'] ?? null) : $matchingLogic->next_question_id;

        if (!$nextQuestionId) {
            return false;
        }

        $targetIndex = collect($this->currentQuestions)->search(function ($q) use ($nextQuestionId) {
            return $q['id'] === $nextQuestionId;
        });

        if ($targetIndex !== false) {
            $this->currentQuestionIndex = $targetIndex;
            return true;
        }

        $this->completed = true;
        return true;
    }

    protected function handleRadioJump($currentQuestion, $answer)
    {
        $surveyLogic = $currentQuestion['nextJumpQuestion'];

        if (!$surveyLogic) {
            return false;
        }

        $matchingLogic = null;
        if ($surveyLogic instanceof \Illuminate\Support\Collection) {
            $matchingLogic = $surveyLogic->firstWhere('trigger_option', $answer);
        } elseif (is_array($surveyLogic)) {
            foreach ($surveyLogic as $logic) {
                if (($logic['trigger_option'] ?? null) === $answer) {
                    $matchingLogic = $logic;
                    break;
                }
            }
        }

        if (!$matchingLogic) {
            return false;
        }

        $nextQuestionId = is_array($matchingLogic) ? ($matchingLogic['next_question_id'] ?? null) : $matchingLogic->next_question_id;

        if (!$nextQuestionId) {
            return false;
        }

        $targetIndex = collect($this->currentQuestions)->search(function ($q) use ($nextQuestionId) {
            return $q['id'] === $nextQuestionId;
        });

        if ($targetIndex !== false) {
            $this->currentQuestionIndex = $targetIndex;
            return true;
        }

        $this->completed = true;
        return true;
    }

    protected function moveToNextQuestion()
    {

        $this->currentQuestionIndex++;

        if ($this->currentQuestionIndex >= count($this->currentQuestions)) {
            $this->completed = true;
        }
    }

    public function render()
    {
        return view('livewire.survey.survey-preview', [
            'templateView' => "livewire.survey.survey-templates.{$this->selectedTemplate}",
        ]);
    }
}
