<?php

namespace App\Livewire\Survey;

use App\Models\Survey;
use Livewire\Component;

class SurveyDefination extends Component
{
    public $surveyId;
    public $surveyDetails;
    public $surveyName;
    public $survey_desc;
    public $status;

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;
        $this->surveyDetails = Survey::find($surveyId);
        if ($this->surveyDetails) {
            $this->surveyName = $this->surveyDetails->name;
            $this->survey_desc = $this->surveyDetails->survey_desc;
            $this->status = $this->surveyDetails->status;
        }
    }
    public function updated($property, $value)
    {
        if (in_array($property, ['surveyName', 'survey_desc', 'status'])) {
            Survey::where('id', $this->surveyId)->update([
                'name' => $this->surveyName,
                'survey_desc' => $this->survey_desc,
                'status' => $this->status,
            ]);

            $this->js("toastr.success('Survey Details are Updated')");
        }
    }


    public function render()
    {
        return view('livewire.survey.survey-defination');
    }
}
