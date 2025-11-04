<?php

namespace App\Livewire\Survey;

use App\Models\Survey;
use App\Models\Question;
use App\Models\SurveyQuestionLogic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TemplateBrowser extends Component
{
    public $categories = [];
    public $selectedCategory = 'Customer Feedback';
    public $selectedSubcategory = 'Service Feedback NPS';
    public $subcategories = [];
    public $designs = [];
    public $selectedDesign = 1;
    public $previewSurveyId = null;

    public function mount()
    {
        $this->categories = [
            'Customer Feedback' => [
                'Service Feedback NPS' => [
                    ['id' => 1, 'name' => 'Modern Blue', 'thumbnail' => 'dashboard-img/nps-1.png'],
                    ['id' => 5, 'name' => 'Minimal White', 'thumbnail' => 'dashboard-img/nps-1.png'],
                    ['id' => 7, 'name' => 'Gradient Glow', 'thumbnail' => 'dashboard-img/nps-1.png'],
                ],
                'Service Feedback CSAT' => [
                    ['id' => 2, 'name' => 'Classic Survey', 'thumbnail' => 'dashboard-img/nps-1.png'],
                    ['id' => 3, 'name' => 'Soft Pastel', 'thumbnail' => 'dashboard-img/nps-1.png'],
                ],
            ],
            'Bank Feedback' => [
                'Service Feedback NPS' => [
                    ['id' => 10, 'name' => 'Modern Blue', 'thumbnail' => 'dashboard-img/nps-1.png'],
                ],
                'Service Feedback CSAT' => [
                    ['id' => 12, 'name' => 'Classic Survey', 'thumbnail' => 'dashboard-img/nps-1.png'],
                ],
            ],
        ];

        // Default: first category and subcategory
        $this->selectedCategory = array_key_first($this->categories);
        $firstSubcategory = array_key_first($this->categories[$this->selectedCategory]);

        // Call existing method to apply logic
        $this->selectSubcategory($firstSubcategory);
    }


    public function selectCategory($category = null)
    {
        $this->selectedCategory = $category;
        $this->selectedSubcategory = null;
        $this->designs = [];
        $this->previewSurveyId = null;
    }

    public function updatedSurveyId($value)
    {
        $this->loadSurvey();
    }

    public function selectSubcategory($subcategory)
    {
        $this->selectedSubcategory = $subcategory;
        $this->designs = $this->categories[$this->selectedCategory][$subcategory] ?? [];
        $this->previewSurveyId = null;
        $this->selectedDesign = null;
    }

    public function selectDesign($designId)
    {
        $this->selectedDesign = $designId;

        $survey = Survey::withoutGlobalScope('excludeTemplates')->find($designId);
        $this->previewSurveyId = $survey?->id ?? null;
    }

    public function useTemplate($surveyId)
    {
        DB::beginTransaction();

        try {
            $templateSurvey = Survey::withoutGlobalScope('excludeTemplates')
                ->findOrFail($surveyId);

            $userId = Auth::id();
            $newSurvey = Survey::create([
                'name' => $templateSurvey->name . ' (Copy)',
                'client_id' => $userId,
                'detailed_page' => $templateSurvey->detailed_page,
            ]);

            $questionMap = [];

            $templateQuestions = $templateSurvey->questions()->with('options')->orderBy('sort_order')->get();

            foreach ($templateQuestions as $question) {
                $newQuestion = $question->replicate(['survey_id']);
                $newQuestion->survey_id = $newSurvey->id;
                $newQuestion->save();

                $questionMap[$question->id] = $newQuestion->id;

                foreach ($question->options as $option) {
                    $newOption = $option->replicate(['question_id']);
                    $newOption->question_id = $newQuestion->id;
                    $newOption->save();
                }
            }

            $templateLogic = SurveyQuestionLogic::whereIn('question_id', array_keys($questionMap))
                ->orWhereIn('next_question_id', array_keys($questionMap))
                ->get();

            foreach ($templateLogic as $logic) {
                $newLogic = $logic->replicate();
                $newLogic->survey_id = $newSurvey->id;
                $newLogic->question_id = $questionMap[$logic->question_id] ?? null;
                $newLogic->next_question_id = $questionMap[$logic->next_question_id] ?? null;
                $newLogic->save();
            }

            DB::commit();
            return redirect()->route('create-survey', ['surveyId' => base64_encode($newSurvey->id)]);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
        }
    }

    public function render()
    {
        return view('livewire.survey.template-browser');
    }
}
