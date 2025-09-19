<?php

namespace App\Livewire\Survey;

use App\Models\OtherConfig;
use App\Models\Survey;
use Livewire\Component;
use Livewire\WithFileUploads;

class OtherConfiguration extends Component
{

    use WithFileUploads;

    public $surveyId = 1; // you can set dynamically
    public $companyName;
    public $contactNumber;
    public $companyEmail;
    public $companyLogo;
    public $otherDetails;
    public $linkedin;
    public $facebook;
    public $x;
    public $instagram;
    public $survey_type;

    public $saved = false;
    public $savedData = [];

    protected $rules = [
        'companyName' => 'required|string|max:255',
        'contactNumber' => 'nullable|numeric',
        'companyEmail' => 'nullable|email|max:255',
        'otherDetails' => 'nullable|string|max:500',
    ];
    public function mount()
    {
        $config = OtherConfig::where('survey_id', $this->surveyId)->first();
        $survey = Survey::find($this->surveyId);
        if ($config) {
            $this->companyName    = $config->name;
            $this->contactNumber  = $config->contact_number;
            $this->companyEmail   = $config->email;
            $this->otherDetails   = $config->other_details;
            $this->linkedin       = $config->linkedin;
            $this->facebook       = $config->facebook;
            $this->x              = $config->x;
            $this->instagram      = $config->instagram;
            $this->survey_type      = $survey->type;
            $this->savedData      = $config->toArray();
        }
    }
    public function save()
    {
        $this->validate();

        $logoPath = optional(OtherConfig::where('survey_id', $this->surveyId)->first())->logo;

        if ($this->companyLogo) {
            $fileName = preg_replace('/[^A-Za-z0-9\-]/', '_', $this->companyName)
                . '_' . time()
                . '.' . $this->companyLogo->getClientOriginalExtension();

            $logoPath = $this->companyLogo->storeAs('company-logos', $fileName, 'public');
        }

        OtherConfig::updateOrCreate(
            ['survey_id' => $this->surveyId],
            [
                'name'           => $this->companyName,
                'contact_number' => $this->contactNumber,
                'email'          => $this->companyEmail,
                'logo'           => $logoPath,
                'other_details'  => $this->otherDetails,
                'linkedin'       => $this->linkedin ?? null,
                'facebook'       => $this->facebook ?? null,
                'x'              => $this->x ?? null,
                'instagram'      => $this->instagram ?? null,
            ]
        );
        Survey::updateOrCreate(
            ['id' => $this->surveyId],
            [
                'type'           => $this->survey_type,
            ]
        );

        $this->js("toastr.success('Configurations saved successfully!')");
    }




    public function render()
    {
        return view('livewire.survey.other-configuration');
    }
}
