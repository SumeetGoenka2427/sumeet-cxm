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
    public $header_text_color = '#000000';
    public $footer_text_color = '#000000';
    public $logo;
    public $existing_logo;
    public $livePreview = false;

    public $themes = [
        'Classic' => [
            'font_family' => 'Times New Roman',
            'font_size' => 16,
            'header_color' => '#003366',
            'footer_color' => '#003366',
            'header_text_color' => '#FFFFFF',
            'footer_text_color' => '#FFFFFF',
        ],
        'Modern' => [
            'font_family' => 'Montserrat',
            'font_size' => 18,
            'header_color' => '#1A1A1A',
            'footer_color' => '#333333',
            'header_text_color' => '#FFFFFF',
            'footer_text_color' => '#CCCCCC',
        ],
        'Elegant' => [
            'font_family' => 'Georgia',
            'font_size' => 18,
            'header_color' => '#4B0082',
            'footer_color' => '#2E0854',
            'header_text_color' => '#FFFFFF',
            'footer_text_color' => '#FFFFFF',
        ],
        'Minimal' => [
            'font_family' => 'Arial',
            'font_size' => 14,
            'header_color' => '#F8F9FA',
            'footer_color' => '#F8F9FA',
            'header_text_color' => '#212529',
            'footer_text_color' => '#212529',
        ],
        'Vibrant' => [
            'font_family' => 'Verdana',
            'font_size' => 16,
            'header_color' => '#FF5733',
            'footer_color' => '#FFC300',
            'header_text_color' => '#FFFFFF',
            'footer_text_color' => '#000000',
        ],
        'Dark' => [
            'font_family' => 'Roboto Mono',
            'font_size' => 16,
            'header_color' => '#121212',
            'footer_color' => '#1F1F1F',
            'header_text_color' => '#E0E0E0',
            'footer_text_color' => '#B3B3B3',
        ],
        'Light' => [
            'font_family' => 'Open Sans',
            'font_size' => 15,
            'header_color' => '#FFFFFF',
            'footer_color' => '#F1F1F1',
            'header_text_color' => '#333333',
            'footer_text_color' => '#555555',
        ],
        'Corporate' => [
            'font_family' => 'Helvetica Neue',
            'font_size' => 16,
            'header_color' => '#005B96',
            'footer_color' => '#03396C',
            'header_text_color' => '#FFFFFF',
            'footer_text_color' => '#DDEEFF',
        ],
        'Playful' => [
            'font_family' => 'Comic Sans MS',
            'font_size' => 17,
            'header_color' => '#FFB6C1',
            'footer_color' => '#87CEFA',
            'header_text_color' => '#000000',
            'footer_text_color' => '#333333',
        ],
        'Romantic' => [
            'font_family' => 'Dancing Script',
            'font_size' => 18,
            'header_color' => '#E75480',
            'footer_color' => '#FFC0CB',
            'header_text_color' => '#FFFFFF',
            'footer_text_color' => '#7A003C',
        ],
    ];

    public function mount($surveyId)
    {

        $this->surveyId = $surveyId;

        $settings = SurveyThemingSetting::where('survey_id', $surveyId)->first();

        if ($settings) {
            $this->fill(collect($settings->toArray())->except('logo')->toArray());
            $this->existing_logo = $settings->logo ?? null;
        }
    }
    public function contentChanged($editorId, $content)
    {
        $this->livePreview = true;  
        if ($editorId === 'header_text') {
            $this->header_text = $content;
        }
        if ($editorId === 'footer_text') {
            $this->footer_text = $content;
        }
        if ($editorId === 'branding_text') {
            $this->branding_text = $content;
        }
        $this->save();
    }
    public function updated($propertyName)
    {
        $this->livePreview = true;
        $this->save();
    }


    public function updatedThemeName($value)
    {
        $this->livePreview = true;

        if (!$value || !isset($this->themes[$value])) {
            return;
        }

        $theme = $this->themes[$value];

        // Set dynamic theme attributes 
        $this->font_family = $theme['font_family'];
        $this->font_size = $theme['font_size'];
        $this->header_color = $theme['header_color'];
        $this->footer_color = $theme['footer_color'];
        $this->header_text_color = $theme['header_text_color'];
        $this->footer_text_color = $theme['footer_text_color'];
        $this->save();
    }

    public function save()
    {
        try {
            $validated = $this->validate([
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
            ]);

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
            if (!$this->livePreview) {
                $this->js("toastr.success('Theming settings saved successfully!')");
            }
            $this->dispatch('refreshPreview', $this->surveyId);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->js("toastr.error('Please fix the validation errors and try again.')");
        } catch (\Exception $e) {
            $this->js("toastr.error('Something went wrong while saving settings.')");
        }
    }

    public function render()
    {
        return view('livewire.survey.survey-theming-form');
    }
}
