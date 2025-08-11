<?php

namespace App\Livewire\Survey;

use App\Models\Survey;
use Livewire\Component;

class SurveyLanding extends Component
{
    public $surveyId;
    public $fields = [
        ['label' => '', 'type' => 'text', 'options' => []]
    ];

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;

        $survey = Survey::findOrFail($surveyId);
        $this->fields = json_decode($survey->user_info_fields ?? '[]', true) ?: $this->fields;
    }

    public function addField()
    {
        $this->fields[] = ['label' => '', 'type' => 'text', 'options' => []];
    }

    public function removeField($index)
    {
        unset($this->fields[$index]);
        $this->fields = array_values($this->fields); // reindex
    }

    public function addOption($fieldIndex)
    {
        if (!isset($this->fields[$fieldIndex]['options']) || !is_array($this->fields[$fieldIndex]['options'])) {
            $this->fields[$fieldIndex]['options'] = [];
        }

        $this->fields[$fieldIndex]['options'][] = '';
    }

    public function removeOption($fieldIndex, $optionIndex)
    {
        unset($this->fields[$fieldIndex]['options'][$optionIndex]);
        $this->fields[$fieldIndex]['options'] = array_values($this->fields[$fieldIndex]['options']);
    }

    public function updatedFields($value, $name)
    {
        if (str_ends_with($name, '.type')) {
            $index = explode('.', $name)[0];

            if (in_array($value, ['select', 'radio'])) {
                if (empty($this->fields[$index]['options'])) {
                    $this->fields[$index]['options'] = [''];
                }
            } else {
                $this->fields[$index]['options'] = [];
            }
        }
    }

    public function saveConfig()
    {
        $this->validate([
            'fields.*.label' => 'required|string',
            'fields.*.type' => 'required|in:text,date,select,radio',
            'fields.*.options' => 'nullable|array',
            'fields.*.options.*' => 'nullable|string'
        ]);

        $survey = Survey::findOrFail($this->surveyId);

        $survey->info_fields = json_encode($this->fields);
        $survey->save();

        return redirect()->route('create-survey', ['surveyId' => $survey->id]);
    }

    public function render()
    {
        return view('livewire.survey.survey-landing');
    }
}
