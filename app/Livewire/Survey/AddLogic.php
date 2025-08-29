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
    public $questionIndex = [];
    public $logicQuestion = false;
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

    // Add All functionality
    public $addAllChecked = false;
    public $addAllLogicQuestion = false;
    public $selectedAllLogicQuestion = null;
    public $selectAllRequired = null;

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;

        $this->questions = Question::where('survey_id', $surveyId)
            ->whereIn('type', ['nps', 'radio'])
            ->get();
        if ($this->questions->isNotEmpty()) {
            $this->currentQuestion = $this->questions->first();
            if ($this->currentQuestion->type === 'radio') {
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
    public function loadQuestion()
    {
        $this->resetLogicState();
        $this->reset(['selectedOptionText', 'selectRequired']);

        $question = Question::find($this->questionId);
        $this->currentQuestion = $question;
        $this->options = Option::where('question_id', $question->id)->get();

        $this->loadLogicQuestionList();
        $this->loadLogicData();
        $this->loadTable();
    }

    public function selectOptionAndLoadLogic($optionId, $optionText, $type)
    {
        // Reset Add All mode when individual option is selected
        $this->resetAddAllState();

        $this->selectedOptionId = $optionId;
        $this->selectedOptionText = $optionText;
        $this->selectedQuestionType = $type;
        $this->loadLogicQuestion($optionText, $type);
    }

    public function selectNpsOptionAndLoadLogic($optionText, $type)
    {
        // Reset Add All mode when individual NPS option is selected
        $this->resetAddAllState();

        $this->selectedOptionText = $optionText;
        $this->selectedQuestionType = $type;
        $this->loadLogicQuestion($optionText, $type);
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
        $excludeQuestionIds = array_unique(
            array_merge($normalQuestionIds, $logicQuestionIds, [$this->currentQuestion->id])
        );

        $this->nextQuestionsListing = Question::where('survey_id', $this->surveyId)
            ->whereNotIn('id', $excludeQuestionIds)
            ->get();

        $this->selectedQuestionType = $type ?? $this->currentQuestion->type;
        $this->logicQuestion = true;
    }



    public function submitLogic()
    {
        $option = $this->currentQuestion->type === 'radio' ? $this->selectedOptionId : $this->selectedOptionText;
        $existingLogic = SurveyQuestionLogic::where('survey_id', $this->surveyId)
            ->where(function ($query) use ($option) {
                $query->where('next_question_id', $this->selectedLogicQuestion)
                    ->orWhere(function ($subQuery) use ($option) {
                        $subQuery->where('question_id', $this->currentQuestion->id)
                            ->where('trigger_option', $option);
                    });
            })
            ->first();

        if ($existingLogic) {
            $this->js("toastr.warning('This logic already exists.')");
            return;
        }

        SurveyQuestionLogic::create(
            [
                'survey_id' => $this->surveyId,
                'question_id' => $this->currentQuestion->id,
                'trigger_option' => $option,
                'next_question_id' => $this->selectedLogicQuestion,
                'is_required' => $this->selectRequired,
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
            $this->logicQuestion = false; // Disable individual logic
        } else {
            $this->resetAddAllState();
        }
    }

    /**
     * Submit logic for all options
     */
    public function submitAddAllLogic()
    {
        if (!$this->selectedAllLogicQuestion || $this->selectAllRequired === null) {
            $this->js("toastr.warning('Please select a logic question and required field.')");
            return;
        }

        $createdCount = 0;
        $skippedCount = 0;
        $triggerOptions = [];

        // Handle different question types
        if ($this->currentQuestion->type === 'radio') {
            if (!$this->options || $this->options->isEmpty()) {
                $this->js("toastr.warning('No options available for this question.')");
                return;
            }

            // For radio questions, use actual option IDs
            foreach ($this->options as $option) {
                $triggerOptions[] = [
                    'value' => $option->id,
                    'label' => $option->option
                ];
            }
        } elseif ($this->currentQuestion->type === 'nps') {
            // For NPS questions, use predefined categories
            $triggerOptions = [
                ['value' => 'Promoter(9-10)', 'label' => 'Promoter (9-10)'],
                ['value' => 'Passive(7-8)', 'label' => 'Passive (7-8)'],
                ['value' => 'Detractor(0-6)', 'label' => 'Detractor (0-6)']
            ];
        }

        foreach ($triggerOptions as $triggerOption) {
            // Check if logic already exists for this option
            $existingLogic = SurveyQuestionLogic::where('survey_id', $this->surveyId)
                ->where('question_id', $this->currentQuestion->id)
                ->where('trigger_option', $triggerOption['value'])
                ->where('next_question_id', $this->selectedAllLogicQuestion)
                ->first();

            if (!$existingLogic) {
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

        if ($createdCount > 0) {
            $questionType = $this->currentQuestion->type === 'nps' ? 'NPS categories' : 'options';
            $this->js("toastr.success('Logic saved for {$createdCount} {$questionType} successfully.')");
        }

        if ($skippedCount > 0) {
            $questionType = $this->currentQuestion->type === 'nps' ? 'NPS categories' : 'options';
            $this->js("toastr.info('{$skippedCount} {$questionType} already had logic rules and were skipped.')");
        }

        $this->loadTable();
        $this->resetAddAllState();
    }

    /**
     * Reset Add All state
     */
    public function resetAddAllState()
    {
        $this->addAllChecked = false;
        $this->addAllLogicQuestion = false;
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
