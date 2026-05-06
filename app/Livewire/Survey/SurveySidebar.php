<?php

namespace App\Livewire\Survey;

use App\Models\Question;
use App\Models\SurveyPage;
use Livewire\Component;

class SurveySidebar extends Component
{
    public $pageNumber = 1;
    public $askNextPage = false;
    public string|null $questionTypeToAdd = null;

    public $surveyId;
    public $campaignId;
    public $firstPageQuestion = false;
    public $allPages;
    public $title;
    public $description;
    public $showModal = false;
    public $surveyIdForModal;
    public $selectedPageNumber;

    public function mount($surveyId = null,$campaignId = null)
    {
        $this->surveyId = $surveyId;
        $this->campaignId = $campaignId;
        $this->loadSurveyPages();
    }

    public function loadSurveyPages()
    {
        $this->allPages = SurveyPage::where('survey_id', $this->surveyId)->get();

        if ($this->allPages->isEmpty()) {
            $this->surveyPageModel($this->surveyId);
            $this->pageNumber = 1;
            $this->askNextPage = true;
            $this->firstPageQuestion = false;
            return;
        }
        $this->pageNumber = $this->allPages->max('page_number');
        $pageIds = $this->allPages->pluck('id')->toArray();
        $pageNumbers = $this->allPages->pluck('page_number')->toArray();

        $questions = Question::where('survey_id', $this->surveyId)
            ->whereIn('survey_page_id', $pageIds)
            ->whereIn('page_number', $pageNumbers)
            ->get();
        if ($questions->isNotEmpty()) {
            $this->selectedPageNumber = $questions->last()->page_number;
        }
        if ($questions->isEmpty()) {
            $this->firstPageQuestion = true;
            $this->askNextPage = false;
        } else {
            $this->firstPageQuestion = false;
        }
    }

    public function addQuestion($type)
    {
        $this->loadSurveyPages();
        $this->questionTypeToAdd = $type;

        // if ($this->firstPageQuestion) {
        $page = $this->allPages->firstWhere('page_number', $this->pageNumber) ?? $this->allPages->last();
        $this->dispatch('question-added', type: $this->questionTypeToAdd, page: $page);
        return;
        // }

        // if (!$this->showModal) {
        //     $this->firstPageQuestion = false;
        //     $this->surveyPageModel($this->surveyId);
        // }
    }

    public function surveyPageModel($surveyId): bool
    {
        $this->surveyIdForModal = $surveyId;
        $this->showModal = true;

        return true;
    }

    public function savePages()
    {
        if ($this->askNextPage == true && !$this->allPages->isEmpty()) {
            $this->pageNumber++;
        }
        $page = SurveyPage::create([
            'survey_id' => $this->surveyIdForModal,
            'page_number' => $this->pageNumber,
            'title' => $this->title,
            'description' => $this->description,
        ]);

        $this->js("toastr.success('Page saved successfully.')");
        if ($this->questionTypeToAdd) {
            $this->dispatch('question-added', type: $this->questionTypeToAdd, page: $page);
        }
        $this->loadSurveyPages();

        $this->askNextPage = false;
        $this->showModal = false;
        $this->title = '';
        $this->description = '';
    }


    public function addAnotherPage($answer)
    {
        if ($answer === 'no' && $this->selectedPageNumber) {
            $page = $this->allPages->firstWhere('page_number', $this->selectedPageNumber);
            $this->dispatch('question-added', type: $this->questionTypeToAdd, page: $page);
            $this->showModal = false;
        } elseif ($answer === 'yes') {
            $this->askNextPage = true;
        } elseif ($answer === 'skip') {
            $this->showModal = false;
            $this->pageNumber = $this->selectedPageNumber;
            $page = $this->allPages->firstWhere('page_number', $this->pageNumber);
            $this->dispatch('question-added', type: $this->questionTypeToAdd, page: $page);
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->askNextPage = false;
    }

    public function resetPageFields()
    {
        $this->askNextPage = false;
        $this->title = '';
        $this->description = '';
        $this->surveyIdForModal = null;
    }

    public function render()
    {
        return view('livewire.survey.survey-sidebar');
    }
}
