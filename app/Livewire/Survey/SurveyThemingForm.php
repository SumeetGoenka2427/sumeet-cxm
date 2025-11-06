<?php

namespace App\Livewire\Survey;

use App\Models\SurveyThemingSetting;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Joelwmale\LivewireQuill\Traits\HasQuillEditor;

class SurveyThemingForm extends Component
{
    use WithFileUploads;
    use HasQuillEditor;

    public $surveyId;
    public $theme_name;
    public $show_next_prev = true;
    public $show_thankyou_customization = false;
    public $thankyou_screen_text;
    public $font_family;
    public $font_size;
    public $caption;
    public $sub_caption;
    public $logo_alignment;
    public $header_color = '#000000';
    public $footer_color = '#000000';
    public $header_text;
    public $footer_text;
    public $branding_text;
    public $already_attempted_screen;
    public $expired_screen;
    public $header_text_color;
    public $footer_text_color;
    public $logo;
    public $existing_logo;
    public function contentChanged($editorId, $content)
    {
        if ($editorId === 'header_text') {
            $this->header_text = $content;
        }
        if ($editorId === 'footer_text') {
            $this->footer_text = $content;
        }
        if ($editorId === 'branding_text') {
            $this->branding_text = $content;
        }
    }
    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;
        $settings = SurveyThemingSetting::where('survey_id', $surveyId)->first();

        if ($settings) {
            $this->fill(collect($settings->toArray())->except('logo')->toArray());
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
                'font_family' => 'nullable|string|max:255',
                'font_size' => 'nullable|integer',
                'caption' => 'nullable|string|max:255',
                'sub_caption' => 'nullable|string|max:255',
                'header_text' => 'nullable|string',
                'footer_text' => 'nullable|string',
                'header_color' => 'nullable|string|max:20',
                'footer_color' => 'nullable|string|max:20',
                'header_text_color' => 'nullable|string|max:20',
                'footer_text_color' => 'nullable|string|max:20',
                'branding_text' => 'nullable|string|max:255',
                'already_attempted_screen' => 'nullable|string',
                'expired_screen' => 'nullable|string',
                'thankyou_screen_text' => 'nullable|string',
                'logo_alignment' => 'nullable|string|in:start,center,end',
                // 'logo' => 'nullable|image|max:2048',
            ];

            $validated = $this->validate($rules);

            if ($this->logo instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
                $path = $this->logo->store('logos', 'public');
                $validated['logo'] = $path;
            }
            if (is_array($this->header_text)) {
                $validated['header_text'] = $this->quillRender($this->header_text);
            }
            if (is_array($this->footer_text)) {
                $validated['footer_text'] = $this->quillRender($this->footer_text);
            }
            if (is_array($this->branding_text)) {
                $validated['branding_text'] = $this->quillRender($this->branding_text);
            }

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
            dd($e);
            $this->js("toastr.error('Something went wrong while saving settings. Please try again later.')");
        }
    }

    public function render()
    {
        return view('livewire.survey.survey-theming-form');
    }
}
