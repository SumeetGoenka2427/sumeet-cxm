<?php

namespace App\Livewire\Survey;

use App\Models\Survey;
use Livewire\Component;
use App\Models\SurveyTemplate;

class SurveyAddTemplate extends Component
{
    public $category_id;
    public $template_name = null;
    public $short_description = null;
    public $long_description = null;
    public $templates;

    public $edit_id = null;

    protected $rules = [
        'template_name' => 'required|string|max:255',
        'short_description' => 'nullable|string|max:255',
        'long_description' => 'nullable|string',
    ];

    public function mount($category_id)
    {
        $this->$category_id = $category_id;
        $this->loadTemplates();
        $this->resetInput();
    }

    public function saveTemplate()
    {
        $this->validate();

        SurveyTemplate::updateOrCreate(
            ['id' => $this->edit_id],
            [
                'category_id' => $this->category_id,
                'template_name' => $this->template_name,
                'short_description' => $this->short_description,
                'long_description' => $this->long_description,
            ]
        );

        $this->loadTemplates();
        $this->resetInput();
    }
    public function loadTemplates()
    {
        $this->templates = SurveyTemplate::where('category_id', $this->category_id)
            ->orderBy('id', 'desc')
            ->get();
    }
    public function editTemplate($id)
    {
        $template = SurveyTemplate::findOrFail($id);
        $this->edit_id = $template->id;
        $this->category_id = $template->category_id;
        $this->template_name = $template->template_name;
        $this->short_description = $template->short_description;
        $this->long_description = $template->long_description;
    }

    public function deleteTemplate($id)
    {
        SurveyTemplate::findOrFail($id)->delete();
        $this->loadTemplates();
    }

    public function addSurvey($id)
    {
        $survey = Survey::withoutGlobalScope('excludeTemplates')->where('template', $id)->first();
        $template = SurveyTemplate::where('id',$id)->first();
        if (!$survey) {
            $survey = Survey::create([
                'name' => $template->template_name,
                'template' => $id,
                'is_template' => 'Y'
            ]);
        }

        return redirect()->route(
            'create-survey',
            ['surveyId' => base64_encode($survey->id)]
        );
    }

    private function resetInput()
    {
        $this->edit_id = null;
        $this->template_name = null;
        $this->short_description = null;
        $this->long_description = null;
    }

    public function render()
    {

        return view('livewire.survey.survey-add-template');
    }
}
