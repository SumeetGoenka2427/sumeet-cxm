<?php

namespace App\Livewire\Survey;

use App\Models\SurveyThemingSetting;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class SurveyThemingForm extends Component
{
    use WithFileUploads;

    public $surveyId;
    public $theme_name;
    public $show_next_prev = true;
    public $show_thankyou_customization = false;
    public $thankyou_screen_text;
    public $font_family;
    public $font_size;
    public $header_color = '#000000';
    public $footer_color = '#000000';
    public $header_text;
    public $footer_text;
    public $branding_text;
    public $already_attempted_screen;
    public $expired_screen;
    public $logo;
    public $existing_logo;

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;
        $settings = SurveyThemingSetting::where('survey_id', $surveyId)->first();

        if ($settings) {
            $this->fill($settings->toArray());
            $this->existing_logo = $settings->logo ?? null;
        }
    }

    public function preview()
    {
        $this->save();
        $this->dispatch('refreshPreview', $this->surveyId);
    }

    public function save()
    {
        try {
            $rules = [
                'surveyId' => 'required|integer',
                'theme_name' => 'nullable|string|max:255',
                'show_next_prev' => 'boolean',
                'show_thankyou_customization' => 'boolean',
                'font_family' => 'nullable|string|max:255',
                'font_size' => 'nullable|integer',
                'header_color' => 'nullable|string|max:20',
                'footer_color' => 'nullable|string|max:20',
                'header_text' => 'nullable|string',
                'footer_text' => 'nullable|string',
                'branding_text' => 'nullable|string|max:255',
                'already_attempted_screen' => 'nullable|string',
                'expired_screen' => 'nullable|string',
                // 'logo' => 'nullable|image|max:2048',
            ];

            if ($this->show_thankyou_customization) {
                $rules['thankyou_screen_text'] = 'required|string';
            }

            $validated = $this->validate($rules);

            // if ($this->logo) {
            //     try {
            //         $path = $this->logo->store('logos', 'public');
            //         $validated['logo'] = $path;
            //     } catch (\Exception $uploadError) {
            //         $this->js("toastr.error('Logo upload failed. Please try again.')");
            //         return;
            //     }
            // }

            $data = collect($validated)->except('surveyId')->toArray();

            SurveyThemingSetting::updateOrCreate(
                ['survey_id' => $this->surveyId],
                array_merge($data, ['survey_id' => $this->surveyId])
            );

            $this->js("toastr.success('Theming settings saved successfully!')");

            $this->dispatch('refreshPreview', $this->surveyId);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->js("toastr.error('Please fix the validation errors and try again.')");
        } catch (\Exception $e) {
            $this->js("toastr.error('Something went wrong while saving settings. Please try again later.')");
        }
    }

    public function render()
    {
        return view('livewire.survey.survey-theming-form');
    }
}
