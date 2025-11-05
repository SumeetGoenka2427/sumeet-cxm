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
    public $categories;
    public $subcategories;
    public $designs;

    public $selectedCategory = null;
    public $selectedSubcategory = null;
    public $selectedDesign = null;
    public $previewSurveyId = null;

    // For showing description panel/modal
    public $showDescriptionId = null;

    public function mount()
    {
        $this->categories = Category::whereNull('parent_id')->get();
        $this->subcategories = collect();
        $this->designs = collect();

        if ($this->categories->isNotEmpty()) {
            $this->selectedCategory = $this->categories->first()->id;
            $this->loadSubcategories();
        }
    }

    public function selectCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
        $this->selectedSubcategory = null;
        $this->designs = collect();
        $this->previewSurveyId = null;
        $this->showDescriptionId = null;

        $this->loadSubcategories();
    }

    public function selectSubcategory($subcategoryId)
    {
        $this->selectedSubcategory = $subcategoryId;
        $this->designs = collect();
        $this->previewSurveyId = null;
        $this->showDescriptionId = null;

        $this->loadDesigns();
    }

    protected function loadSubcategories()
    {
        $this->subcategories = Category::where('parent_id', $this->selectedCategory)->get();

        if ($this->subcategories->isNotEmpty()) {
            // default to first subcategory
            $this->selectedSubcategory = $this->subcategories->first()->id;
            $this->loadDesigns();
        } else {
            $this->designs = collect();
        }
    }

    protected function loadDesigns()
    {
        // fetch templates in the selected subcategory
        $this->designs = SurveyTemplate::where('category_id', $this->selectedSubcategory)
            ->get();
    }

    /**
     * When user clicks Preview — select the template and set previewSurveyId
     * so the preview component can mount.
     *
     * We look up a Survey that references this template via `template` column.
     */
    public function selectDesign($templateId)
    {
        $this->selectedDesign = $templateId;

        $survey = Survey::withoutGlobalScope('excludeTemplates')
            ->where('template', $templateId)
            ->first();

        $this->previewSurveyId = $survey?->id;
        $this->showDescriptionId = null; // close description when previewing
    }

    /** Toggle description display for a template */
    public function toggleDescription($templateId = null)
    {
        if ($this->showDescriptionId === $templateId) {
            $this->showDescriptionId = null;
        } else {
            $this->showDescriptionId = $templateId;
        }
    }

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
