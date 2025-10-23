<?php

namespace App\Livewire\Survey;

use App\Models\MasterLanguage;
use App\Models\Survey;
use App\Models\SurveyLanguage;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class SurveyLanding extends Component
{
    public $surveyId;
    public $languages;
    public $selected_languages = [];
    public $is_multilingual = false;
    public $set_default_language = false;
    public $default_language_id = null;
    public $fields = [
        ['label' => '', 'type' => 'text', 'options' => [], 'is_required' => false, 'otp_verification' => false]
    ];
    protected $listeners = ['languagesUpdated' => 'updateSelectedLanguages'];

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;

        $survey = Survey::findOrFail($surveyId);
        $this->fields = json_decode($survey->user_info_fields ?? '[]', true) ?: $this->fields;
    }
    public function updateMultilingual()
    {
        $this->languages = MasterLanguage::where('code', '!=', 'en')->get();
        $this->is_multilingual = true;
    }
    public function addField()
    {
        $this->fields[] = ['label' => '', 'type' => 'text', 'options' => [], 'is_required' => false, 'otp_verification' => false];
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
    public function onTypeChanged($index, $value)
    {
        if (in_array($value, ['select', 'radio'])) {
            if (empty($this->fields[$index]['options'])) {
                $this->fields[$index]['options'] = [''];
            }
        } else {
            $this->fields[$index]['options'] = [];
        }
    }
    public function updateSelectedLanguages($languages)
    {
        // Ensure we're working with an array
        $this->selected_languages = is_array($languages) ? $languages : [$languages];

        // This will preserve the selection through re-renders
        $this->dispatch('preserveChoicesSelection');
    }

    // public function updatedFields($value, $name)
    // {
    //     if (str_ends_with($name, '.type')) {
    //         $index = explode('.', $name)[1]; // correct index

    //         if (in_array($value, ['select', 'radio'])) {
    //             if (empty($this->fields[$index]['options'])) {
    //                 $this->fields[$index]['options'] = [''];
    //             }
    //         } else {
    //             $this->fields[$index]['options'] = [];
    //         }
    //     }
    // }


    public function saveConfig()
    {
        // dd($this->fields);
        $rules = [
            'fields.*.label' => 'nullable|string',
            'fields.*.type' => 'nullable|in:text,date,select,radio,number,email',
        ];

        if ($this->is_multilingual) {
            $rules['selected_languages'] = 'required|array|min:1';
            $rules['default_language_id'] = $this->set_default_language
                ? 'required|in:' . implode(',', $this->selected_languages)
                : 'nullable';
        }
        foreach ($this->fields as $index => $field) {
            if (in_array($field['type'], ['select', 'radio'])) {
                $rules["fields.$index.options"] = 'required|array|min:1';
                $rules["fields.$index.options.*"] = 'required|string';
            }

            if ($field['type'] === 'date') {
                $rules["fields.$index.default_date"] = 'nullable|date';
            }
        }

        $this->validate($rules);


        DB::transaction(function () {
            $survey = Survey::findOrFail($this->surveyId);

            $survey->update([
                'info_fields' => json_encode($this->fields),
                'is_multilingual' => $this->is_multilingual,
            ]);

            if ($this->is_multilingual) {
                SurveyLanguage::where('survey_id', $this->surveyId)->delete();

                foreach ($this->selected_languages as $languageId) {
                    SurveyLanguage::create([
                        'survey_id' => $this->surveyId,
                        'language_id' => $languageId,
                    ]);
                }
            } else {
                SurveyLanguage::where('survey_id', $this->surveyId)->delete();
            }
        });

        return redirect()
            ->route('create-survey', ['surveyId' => base64_encode($this->surveyId)])
            ->with('message', 'Survey configuration saved successfully!');
    }


    public function render()
    {
        return view('livewire.survey.survey-landing');
    }
}
