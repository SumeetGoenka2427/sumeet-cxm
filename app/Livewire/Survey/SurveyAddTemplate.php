<?php

namespace App\Livewire\Survey;

use Livewire\Component;
use App\Models\SurveyTemplate;

class SurveyAddTemplate extends Component
{
    public $category_id;
    public $template_name;
    public $short_description;
    public $long_description;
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

    private function resetInput()
    {
        $this->edit_id = null;
        $this->template_name = '';
        $this->short_description = '';
        $this->long_description = '';
    }

    public function render()
    {

        return view('livewire.survey.survey-add-template');
    }
}
