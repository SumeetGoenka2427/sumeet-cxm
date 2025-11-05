<?php

namespace App\Livewire\Survey;

use App\Models\Category;
use App\Models\Survey;
use App\Models\SurveyTemplate;
use App\Models\SurveyQuestionLogic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TemplateBrowser extends Component
{
    public $categories = [];
    public $subcategories = [];
    public $designs = [];

    public $selectedCategory = null;
    public $selectedSubcategory = null;
    public $selectedDesign = null;
    public $previewSurveyId = null;

    public function mount()
    {
        // Load top-level categories (parent_id = null)
        $this->categories = Category::whereNull('parent_id')->get();

        if ($this->categories->isNotEmpty()) {
            $this->selectedCategory = $this->categories->first()->id;
            $this->loadSubcategories();
        }
    }

    /** Select a main category */
    public function selectCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
        $this->selectedSubcategory = null;
        $this->designs = [];
        $this->previewSurveyId = null;

        $this->loadSubcategories();
    }

    /** Select a subcategory */
    public function selectSubcategory($subcategoryId)
    {
        $this->selectedSubcategory = $subcategoryId;
        $this->loadDesigns();
    }

    /** Load subcategories for selected category */
    protected function loadSubcategories()
    {
        $this->subcategories = Category::where('parent_id', $this->selectedCategory)->get();

        if ($this->subcategories->isNotEmpty()) {
            $this->selectedSubcategory = $this->subcategories->first()->id;
            $this->loadDesigns();
        } else {
            $this->designs = collect();
        }
    }

    /** Load survey templates ("designs") for selected subcategory */
    protected function loadDesigns()
    {
        $this->designs = SurveyTemplate::where('category_id', $this->selectedSubcategory)
            ->with(['surveys' => fn($q) => $q->withoutGlobalScope('excludeTemplates')])
            ->get();
    }

    /** Select a design (template) */
    public function selectDesign($templateId)
    {
        $this->selectedDesign = $templateId;

        $survey = Survey::withoutGlobalScope('excludeTemplates')
            ->where('template', $templateId)
            ->first();

        $this->previewSurveyId = $survey?->id;
    }

    /** Clone a selected template into a new survey */
    public function useTemplate($surveyId)
    {
        DB::beginTransaction();

        try {
            $templateSurvey = Survey::withoutGlobalScope('excludeTemplates')->findOrFail($surveyId);
            $userId = Auth::id();

            $newSurvey = Survey::create([
                'name' => $templateSurvey->name . ' (Copy)',
                'client_id' => $userId,
                'detailed_page' => $templateSurvey->detailed_page,
                'template' => $templateSurvey->template,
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
