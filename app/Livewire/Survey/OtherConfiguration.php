<?php

namespace App\Livewire\Survey;

use App\Models\MasterLanguage;
use App\Models\OtherConfig;
use App\Models\Survey;
use App\Models\SurveyLanguage;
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
    public $languages;
    public $is_multilingual;
    public $survey_type;
    public $header_bg_color = '#000000';
    public $header_border_color = '#006400';
    public $footer_color = '';
    public $newLanguageId = '';
    public $primaryLanguage = '';

    public $saved = false;
    public $savedData = [];
    public $selectedLanguages = [];
    public $set_default_language = false;

    protected $rules = [
        'companyName' => 'required|string|max:255',
        'contactNumber' => 'nullable|numeric',
        'companyEmail' => 'nullable|email|max:255',
        'otherDetails' => 'nullable|string|max:500',
        'header_bg_color' => 'required|string',
        'header_border_color' => 'required|string',
        'footer_color' => 'required|string',
    ];

    public function mount()
    {
        $this->languages = MasterLanguage::where('code', '!=', 'en')->get();
        $config = OtherConfig::where('survey_id', $this->surveyId)->first();
        $survey = Survey::find($this->surveyId);

        $surveyLang = SurveyLanguage::where('survey_id', $this->surveyId)
            ->pluck('language_id')
            ->toArray();

        if ($config) {
            $this->companyName    = $config->name;
            $this->contactNumber  = $config->contact_number;
            $this->companyEmail   = $config->email;
            $this->otherDetails   = $config->other_details;
            $this->linkedin       = $config->linkedin;
            $this->facebook       = $config->facebook;
            $this->x              = $config->x;
            $this->instagram      = $config->instagram;
            $this->header_bg_color   = $config->header_bg_color;
            $this->header_border_color   = $config->header_border_color;
            $this->footer_color   = $config->footer_color;
            $this->survey_type    = $survey?->type;
            $this->is_multilingual = $survey?->is_multilingual ?? 0;
            $this->selectedLanguages = $surveyLang ?? [];
            $this->savedData = $config->toArray();
        }
    }

    public function updateMultilingual()
    {
        if (!$this->is_multilingual) {
            $this->selectedLanguages = [];
            $this->newLanguageId = '';
            $this->primaryLanguage = '';
        }
    }
    public function selectLang() {}

    public function addLanguage()
    {
        $this->validate([
            'newLanguageId' => 'required|exists:master_languages,id',
        ]);

        if (in_array($this->newLanguageId, $this->selectedLanguages)) {
            $this->addError('newLanguageId', 'This language is already selected.');
            return;
        }

        $this->selectedLanguages[] = $this->newLanguageId;

        if (count($this->selectedLanguages) === 1) {
            $this->primaryLanguage = $this->newLanguageId;
        }

        $this->newLanguageId = '';

        $this->js("toastr.success('Language added successfully!')");
    }

    public function removeLanguage($index)
    {
        if (isset($this->selectedLanguages[$index])) {
            $removedLanguage = $this->selectedLanguages[$index];

            unset($this->selectedLanguages[$index]);
            $this->selectedLanguages = array_values($this->selectedLanguages);

            if ($this->primaryLanguage == $removedLanguage) {
                $this->primaryLanguage = $this->selectedLanguages[0] ?? '';
            }

            $this->js("toastr.info('Language removed successfully!')");
        }
    }

    public function getAvailableLanguagesProperty()
    {
        return $this->languages->filter(function ($language) {
            return !in_array($language->id, $this->selectedLanguages);
        });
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
                'header_bg_color'  => $this->header_bg_color,
                'header_border_color'  => $this->header_border_color,
                'footer_color'  => $this->footer_color,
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
                'is_multilingual' => $this->is_multilingual,
            ]
        );
        if ($this->is_multilingual) {
            SurveyLanguage::where('survey_id', $this->surveyId)->delete();

            foreach ($this->selectedLanguages as $languageId) {
                SurveyLanguage::create([
                    'survey_id' => $this->surveyId,
                    'language_id' => $languageId,
                ]);
            }
        } else {
            SurveyLanguage::where('survey_id', $this->surveyId)->delete();
        }
        if ($this->survey_type == 'qr') {
            return redirect()->route('survey-landing', ['surveyId' => base64_encode($this->surveyId)]);
        } else {
            return redirect()->route('create-survey', ['surveyId' => base64_encode($this->surveyId)]);
        }
    }

    public function render()
    {
        return view('livewire.survey.other-configuration');
    }
}
