<?php

namespace App\Livewire\Survey;

use App\Models\MasterLanguage;
use App\Models\Survey;
use App\Models\SurveyBehaviorSetting;
use App\Models\SurveyLanguage;
use Livewire\Component;

class SurveyBehaviorForm extends Component
{

    public $surveyId;
    public $is_multilingual;

    public $caption, $sub_caption, $language = 'English';
    public $show_back_next_buttons = true;
    public $incomplete_action = 'save_progress';
    public $error_required, $error_expired, $error_invalid;
    public $success_message;
    public $validity_days;
    public $dedupe_enabled = false;
    public $dedupe_days;
    public $languages;
    public $social_enabled = false;
    public $linkedin_url, $youtube_url, $instagram_url, $google_page_url;
    public $newLanguageId = '';
    public $primaryLanguage = '';
    public $selectedLanguages = [];

    public function mount($surveyId)
    {
        $this->languages = MasterLanguage::where('code', '!=', 'en')->get();
        $this->surveyId = $surveyId;

        $settings = SurveyBehaviorSetting::where('survey_id', $surveyId)->first();
        $surveyData = Survey::find($this->surveyId);
        $this->is_multilingual = $surveyData->is_multilingual ?? 0;
        $this->social_enabled  = (bool) ($this->social_enabled ?? false);
        $this->dedupe_enabled  = (bool) ($this->dedupe_enabled ??  $settings->dedupe_enabled);
        $surveyLang = SurveyLanguage::where('survey_id', $this->surveyId)
            ->pluck('language_id')
            ->toArray();
        if ($settings) {
            $this->fill($settings->toArray());
        }

        $this->selectedLanguages = $surveyLang;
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


    public function showSocial()
    {
        $this->social_enabled = !$this->social_enabled;
    }

    // public function toggleDedupe()
    // {
    //     $this->dedupe_enabled = !$this->dedupe_enabled;
    // }

    public function save()
    {
        $rules = [
            'surveyId' => 'required|integer',
            'incomplete_action' => 'required|string',
            'validity_days' => 'nullable|integer|min:0',
            'dedupe_enabled' => 'boolean',
            'dedupe_days' => 'nullable|integer|min:1',
            'social_enabled' => 'boolean',
            'linkedin_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'google_page_url' => 'nullable|url|max:255',
        ];

        if ($this->dedupe_enabled) {
            $rules['dedupe_days'] = 'required|integer|min:1';
        }

        if ($this->social_enabled) {
            $rules['linkedin_url'] = 'nullable|url|max:255';
            $rules['youtube_url'] = 'nullable|url|max:255';
            $rules['instagram_url'] = 'nullable|url|max:255';
            $rules['google_page_url'] = 'nullable|url|max:255';
        }

        if ($this->is_multilingual) {
            $rules['selectedLanguages'] = 'required|array|min:1';
            $rules['selectedLanguages.*'] = 'integer|exists:master_languages,id';
        }

        $validated = $this->validate($rules);
        $data = collect($validated)->except('surveyId', 'selectedLanguages')->toArray();

        SurveyBehaviorSetting::updateOrCreate(
            ['survey_id' => $this->surveyId],
            array_merge($data, ['survey_id' => $this->surveyId])
        );

        // Save multilingual settings
        SurveyLanguage::where('survey_id', $this->surveyId)->delete();
        Survey::updateOrCreate(
            ['id' => $this->surveyId],
            ['is_multilingual' => $this->is_multilingual]
        );
        if ($this->is_multilingual) {
            foreach ($this->selectedLanguages as $languageId) {
                SurveyLanguage::create([
                    'survey_id' => $this->surveyId,
                    'language_id' => $languageId,
                ]);
            }
        }

        // session()->flash('message', 'Survey behavior settings saved successfully!');
        $this->js("toastr.success('Survey behavior settings saved successfully!')");
    }


    public function render()
    {
        return view('livewire.survey.survey-behavior-form');
    }
}
