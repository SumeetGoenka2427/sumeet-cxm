<?php

namespace App\Livewire\Survey;

use App\Models\SurveyBehaviorSetting;
use Livewire\Component;

class SurveyBehaviorForm extends Component
{

    public $surveyId;
    public $caption, $sub_caption, $language = 'English';
    public $show_back_next_buttons = true;
    public $incomplete_action = 'save_progress';
    public $error_required, $error_expired, $error_invalid;
    public $success_message;
    public $validity_days;
    public $dedupe_enabled = false;
    public $dedupe_days;
    public $social_enabled = false;
    public $linkedin_url, $youtube_url, $instagram_url, $google_page_url;

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;
        $settings = SurveyBehaviorSetting::where('survey_id', $surveyId)->first();

        if ($settings) {
            $this->fill($settings->toArray());
        }
    }

    public function showSocial()
    {
        $this->social_enabled = !$this->social_enabled;
    }

    public function toggleDedupe()
    {
        $this->dedupe_enabled = !$this->dedupe_enabled;
    }

    public function save()
    {
        $rules = [
            'surveyId' => 'required|integer',
            'caption' => 'nullable|string|max:255',
            'sub_caption' => 'nullable|string|max:255',
            'language' => 'required|string|max:50',
            'show_back_next_buttons' => 'boolean',
            'incomplete_action' => 'required|string',
            'error_required' => 'nullable|string|max:255',
            'error_expired' => 'nullable|string|max:255',
            'error_invalid' => 'nullable|string|max:255',
            'success_message' => 'nullable|string|max:255',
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
            $rules['linkedin_url'] = 'nullable|url';
            $rules['youtube_url'] = 'nullable|url';
            $rules['instagram_url'] = 'nullable|url';
            $rules['google_page_url'] = 'nullable|url';
        }

        $validated = $this->validate($rules);
        $data = collect($validated)->except('surveyId')->toArray();

        SurveyBehaviorSetting::updateOrCreate(
            ['survey_id' => $this->surveyId],
            array_merge($data, ['survey_id' => $this->surveyId])
        );

        session()->flash('message', 'Survey behavior settings saved successfully!');
    }

    public function render()
    {
        return view('livewire.survey.survey-behavior-form');
    }
}
