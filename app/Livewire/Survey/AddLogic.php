<?php

namespace App\Livewire\Survey;

use App\Models\Option;
use App\Models\Question;
use App\Models\SurveyQuestionLogic;
use Illuminate\Support\Facades\Redirect;
use Livewire\Component;

class AddLogic extends Component
{
    public $surveyId;
    public $terminate = 'off';
    public $questionIndex = [];
    public $logicQuestion = false;
    public $logicTerminateQuestion = false;
    public $currentQuestion;
    public $selectedQuestion = null;
    public $options = null;
    public $questions, $questionId;
    public $selectedOptionId;
    public $selectedOptionText = null;
    public $selectedLogicQuestion;
    public $selectedQuestionType;
    public $selectedOption;
    public $selectRequired;
    public $nextQuestionsListing = [];
    public $surveyQuestionLogic;
    public $logicToDelete = null;
    public $tableLightQuestion = null;
    public $logicQuestions = [];
    public array $selectedRatingGroups = [];
    public $selectedQuestionId = null;

    // Add All functionality
    public $addAllChecked = false;
    public $closeSkip = false;
    public $terminateSurvey = false;
    public $addAllLogicQuestion = false;
    public $selectedAllLogicQuestion = null;
    public $selectAllRequired = null;
    public $selectedQuestionText = null;
    public $addAllResetTime = null;

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;
        $this->addAllResetTime = time();

        $this->questions = Question::where('survey_id', $surveyId)
            ->whereIn('type', ['nps', 'radio', 'csat', 'ces', 'rating'])
            ->get();
        if ($this->questions->isNotEmpty()) {
            $this->currentQuestion = $this->questions->first();
            $this->selectedQuestionId =  $this->currentQuestion->id;
            $this->selectedQuestionText =  $this->currentQuestion->question;
            if (in_array($this->currentQuestion->type, ['radio', 'mcq'])) {
                $this->options = Option::where('question_id', $this->currentQuestion->id)->get();
            }
            $this->loadLogicQuestionList();
            $this->loadTable();
        }
    }

    public function loadLogicData()
    {
        $this->surveyQuestionLogic = SurveyQuestionLogic::where('survey_id', $this->surveyId)
            ->where('question_id', $this->currentQuestion->id)
            ->get()
            ->toArray();
    }

    public function loadTable()
    {
        $this->questionIndex = SurveyQuestionLogic::with(['nextQuestion', 'question', 'option'])->where('survey_id',  $this->surveyId)
            ->get();
        $this->tableLightQuestion =  $this->currentQuestion->id;
    }

    public function loadQuestion($id)
    {
        $this->resetLogicState();
        $this->reset([
            'selectedOptionText',
            'selectedOptionId',
            'selectRequired',
            'selectedLogicQuestion',
            'selectedRatingGroups',
            'terminate',
        ]);

        $question = Question::find($id);

        $this->currentQuestion = $question;
        $this->selectedQuestionText = $question->question;

        if (in_array($question->type, ['radio', 'mcq'])) {
            $this->options = Option::where('question_id', $question->id)->get();
        } else {
            $this->options = null;
        }

        $this->loadLogicQuestionList();
        $this->loadLogicData();
        $this->loadTable();
    }

    protected function loadOptionLogic($triggerOption)
    {
        $logic = SurveyQuestionLogic::where('survey_id', $this->surveyId)
            ->where('question_id', $this->currentQuestion->id)
            ->where('trigger_option', $triggerOption)
            ->first();
        // dd($this->selectedQuestionType);
        // UI must always open when CLICK any option
        if (!empty($this->selectedRatingGroups)) {
            $this->logicQuestion = true;
            $this->logicTerminateQuestion = true;
            $this->terminateSurvey = true;
            $this->closeSkip = false;
        } elseif (in_array($this->selectedQuestionType, ['nps', 'radio'])) {
            $this->logicQuestion = true;
            $this->logicTerminateQuestion = true;
            $this->terminateSurvey = true;
            $this->closeSkip = true;
        } else {
            $this->logicQuestion = false;
            $this->logicTerminateQuestion = false;
            $this->terminateSurvey = false;
            $this->closeSkip = true;
        }
        if ($logic) {
            // Prefill values
            $this->terminate = $logic->terminate ? 'on' : 'off';
            $this->selectedLogicQuestion = $logic->next_question_id;
            $this->selectRequired = $logic->is_required;
        } else {
            // Blank when no logic exists
            $this->terminate = 'off';
            $this->selectedLogicQuestion = null;
            $this->selectRequired = null;
        }

        // Update dropdown using JS
        $this->dispatch('logicUpdated', [
            'selectedLogicQuestion' => $this->selectedLogicQuestion,
            'terminate'             => $this->terminate,
            'required'              => $this->selectRequired,
        ]);
    }

    protected function resetOptionState()
    {
        $this->selectedOptionId = null;
        $this->selectedOptionText = null;
        $this->selectedLogicQuestion = null;
        $this->selectRequired = null;
        $this->terminate = 'off';

        $this->logicQuestion = true;
        $this->logicTerminateQuestion = true;
        $this->terminateSurvey = true;

        $this->closeSkip = false;
    }



    public function selectOptionAndLoadLogic($optionId, $optionText, $type)
    {
        // Step 1: Clean previous UI state
        $this->resetAddAllState();

        // Step 2: Set current selection
        $this->selectedOptionId = $optionId;
        $this->selectedOptionText = $optionText;
        $this->selectedQuestionType = $type;
        $this->currentQuestion->type = $type;

        // Step 3: Load logic based on current option
        $this->loadOptionLogic($optionId);

        // Step 4: Force UI update
        $this->dispatch('$refresh');
    }


    public function selectNpsOptionAndLoadLogic($optionText, $type)
    {

        // $this->resetAddAllState();
        $this->selectedOptionId = null;
        $this->selectedOptionText = $optionText;
        $this->selectedQuestionType = $type;
        $this->currentQuestion->type = $type;

        $this->loadOptionLogic($optionText);
    }
    public function selectRatingGroup($values, $label, $type)
    {
        $this->selectedOptionText = $label;
        $this->currentQuestion->type = $type;

        // $this->resetAddAllState();
        $this->loadOptionLogic($label);
    }


    public function loadLogicQuestionList()
    {
        $this->nextQuestionsListing = Question::where('survey_id', $this->surveyId)->get();
    }

    public function loadLogicQuestion($optionText = null, $type = null)
    {
        $this->selectedOptionText = $optionText;
        $normalQuestionIds = collect($this->questionIndex)->pluck('question_id')->toArray();
        $logicQuestionIds = collect($this->questionIndex)->pluck('next_question_id')->toArray();

        $this->nextQuestionsListing = Question::where('survey_id', $this->surveyId)
            ->whereNot('id', $this->currentQuestion->id)
            ->get();

        $this->selectedQuestionType = $type ?? $this->currentQuestion->type;
        $this->logicQuestion = true;
    }

    public function submitLogic()
    {
        $option = in_array($this->currentQuestion->type, ['radio', 'mcq'])
            ? $this->selectedOptionId
            : $this->selectedOptionText;

        SurveyQuestionLogic::updateOrCreate(
            [
                'survey_id'     => $this->surveyId,
                'question_id'   => $this->currentQuestion->id,
                'trigger_option' => $option,
            ],
            [
                'next_question_id' => $this->selectedLogicQuestion,
                'is_required'      => $this->selectRequired ? 1 : 0,
                'terminate'        => 0,
            ]
        );

        $this->js("toastr.success('Logic saved successfully.')");

        $this->loadTable();
        $this->resetLogicState();
    }


    public function resetLogicState()
    {
        $this->logicQuestion = false;
        $this->selectedOptionText = null;
        $this->selectedLogicQuestion = null;
        $this->resetAddAllState();
    }

    /**
     * Handle Add All checkbox toggle
     */
    public function toggleAddAll()
    {
        if ($this->addAllChecked) {
            // Reuse existing logic question loading method
            $this->loadLogicQuestion();
            $this->addAllLogicQuestion = true;
            $this->terminateSurvey = true;
            $this->logicQuestion = false; // Disable individual logic
        } else {
            $this->resetAddAllState();
        }
    }


    public function submitAddAllLogic()
    {
        try {
            if (!$this->selectedAllLogicQuestion || $this->selectAllRequired == null) {
                $this->js("toastr.warning('Please select a logic question and required field.')");
                return;
            }

            $triggerOptions = [];

            switch ($this->currentQuestion->type) {
                case 'radio':
                case 'mcq':
                    if ($this->options && $this->options->isNotEmpty()) {
                        foreach ($this->options as $opt) {
                            $triggerOptions[] = ['value' => $opt->id, 'label' => $opt->option];
                        }
                    }
                    break;

                case 'nps':
                    $triggerOptions = [
                        ['value' => 'Promoter(9-10)', 'label' => 'Promoter (9-10)'],
                        ['value' => 'Passive(7-8)', 'label' => 'Passive (7-8)'],
                        ['value' => 'Detractor(0-6)', 'label' => 'Detractor (0-6)'],
                    ];
                    break;

                case 'csat':
                case 'ces':
                case 'rating':
                    $scale = (int)($this->currentQuestion->scale ?? 5);
                    for ($i = 1; $i <= $scale; $i++) {
                        $triggerOptions[] = ['value' => (string)$i, 'label' => "Rating {$i}"];
                    }
                    break;
            }

            $createdCount = 0;
            $skippedCount = 0;
            foreach ($triggerOptions as $triggerOption) {
                $exists = SurveyQuestionLogic::where('survey_id', $this->surveyId)
                    ->where('question_id', $this->currentQuestion->id)
                    ->where('trigger_option', $triggerOption['value'])
                    ->where('next_question_id', $this->selectedAllLogicQuestion)
                    ->first();

                if (!$exists) {
                    SurveyQuestionLogic::create([
                        'survey_id' => $this->surveyId,
                        'question_id' => $this->currentQuestion->id,
                        'trigger_option' => $triggerOption['value'],
                        'next_question_id' => $this->selectedAllLogicQuestion,
                        'is_required' => $this->selectAllRequired,
                    ]);
                    $createdCount++;
                } else {
                    $skippedCount++;
                }
            }

            if ($createdCount > 0)
                $this->js("toastr.success('Logic added for {$createdCount} options successfully.')");

            if ($skippedCount > 0)
                $this->js("toastr.info('{$skippedCount} options already had logic and were skipped.')");

            $this->loadTable();
            $this->resetAddAllState();
        } catch (\Exception $e) {
            $this->js("toastr.error('Something went wrong')");
            return;
        }
    }
    public function disableSkip()
    {
        if ($this->closeSkip) {
            $this->closeSkip = false;
        } else {
            $this->closeSkip = true;
        }
    }
    public function disableTerminate()
    {
        $this->closeSkip = false;
        $this->terminateSurvey = false;
        $this->logicTerminateQuestion = false;
    }
    public function saveTerminateLogic()
    {
        $option = in_array($this->currentQuestion->type, ['radio', 'mcq'])
            ? $this->selectedOptionId
            : $this->selectedOptionText;

        SurveyQuestionLogic::updateOrCreate(
            [
                'survey_id'     => $this->surveyId,
                'question_id'   => $this->currentQuestion->id,
                'trigger_option' => $option,
            ],
            [
                'next_question_id' => null,
                'terminate'        => $this->terminate == 'on' ? 1 : 0,
                'is_required'      => 0,
            ]
        );

        $this->js("toastr.success('Terminate logic saved successfully.')");
        $this->loadTable();
        $this->resetLogicState();
    }


    /**
     * Reset Add All state
     */
    public function resetAddAllState()
    {
        $this->addAllChecked = false;
        $this->addAllLogicQuestion = false;

        // 🚫 DO NOT RESET THESE THREE FLAGS ANYMORE
        // $this->logicQuestion = false;
        $this->logicTerminateQuestion = false;
        $this->terminateSurvey = false;
        $this->selectedRatingGroups = [];
        $this->selectedAllLogicQuestion = null;
        $this->selectAllRequired = null;
    }


    protected $listeners = [
        'deleteConfirmed' => 'deleteLogic'
    ];

    public function confirmDelete($logicId)
    {
        $this->logicToDelete = $logicId;
        $this->dispatch('showDeleteConfirmation');
    }

    public function deleteLogic()
    {
        if ($this->logicToDelete) {
            SurveyQuestionLogic::find($this->logicToDelete)->delete();
            $this->loadTable();
            $this->dispatch('hideDeleteConfirmation');
            $this->dispatch('alert', [
                'type' => 'success',
                'message' => 'Logic rule deleted successfully.'
            ]);
            $this->logicToDelete = null;
            return redirect()->to(request()->header('Referer'));
        }
    }
    public function render()
    {
        $this->dispatch('livewire:load');
        return view('livewire.survey.add-logic');
    }
}
