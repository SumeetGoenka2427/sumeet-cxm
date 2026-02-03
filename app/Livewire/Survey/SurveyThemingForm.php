<?php

namespace App\Livewire\Survey;

use App\Models\SurveyThemingSetting;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Joelwmale\LivewireQuill\Traits\HasQuillEditor;

class SurveyThemingForm extends Component
{
    use WithFileUploads, HasQuillEditor;

    public $surveyId;
    public $theme_name;
    public $show_next_prev = true;
    public $thankyou_screen_text;
    public $font_family;
    public $font_size;
    public $logo_alignment = 'start';
    public $header_text;
    public $footer_text;
    public $branding_text;
    public $already_attempted_screen;
    public $expired_screen;
    public $header_color = '#000000';
    public $footer_color = '#000000';
    public $header_text_color = '#000000';
    public $footer_text_color = '#000000';
    public $color_mode = 'solid';
    public $logo;
    public $existing_logo;
    public $survey_page = 'multi';
    public $gradient_opacity;

    // Gradient
    public $gradient_start = '#2a7b9b';
    public $gradient_middle = '#57c785';
    public $gradient_end = '#eddd53';
    public $gradient_angle = 90;

    public $livePreview = false;

    public $themes = ['Classic' => ['font_family' => 'Times New Roman', 'font_size' => 16, 'header_color' => '#003366', 'footer_color' => '#003366', 'header_text_color' => '#FFFFFF', 'footer_text_color' => '#FFFFFF',], 'Modern' => ['font_family' => 'Montserrat', 'font_size' => 18, 'header_color' => '#1A1A1A', 'footer_color' => '#333333', 'header_text_color' => '#FFFFFF', 'footer_text_color' => '#CCCCCC',], 'Elegant' => ['font_family' => 'Georgia', 'font_size' => 18, 'header_color' => '#4B0082', 'footer_color' => '#2E0854', 'header_text_color' => '#FFFFFF', 'footer_text_color' => '#FFFFFF',], 'Minimal' => ['font_family' => 'Arial', 'font_size' => 14, 'header_color' => '#F8F9FA', 'footer_color' => '#F8F9FA', 'header_text_color' => '#212529', 'footer_text_color' => '#212529',], 'Vibrant' => ['font_family' => 'Verdana', 'font_size' => 16, 'header_color' => '#FF5733', 'footer_color' => '#FFC300', 'header_text_color' => '#FFFFFF', 'footer_text_color' => '#000000',], 'Dark' => ['font_family' => 'Roboto Mono', 'font_size' => 16, 'header_color' => '#121212', 'footer_color' => '#1F1F1F', 'header_text_color' => '#E0E0E0', 'footer_text_color' => '#B3B3B3',], 'Light' => ['font_family' => 'Open Sans', 'font_size' => 15, 'header_color' => '#FFFFFF', 'footer_color' => '#F1F1F1', 'header_text_color' => '#333333', 'footer_text_color' => '#555555',], 'Corporate' => ['font_family' => 'Helvetica Neue', 'font_size' => 16, 'header_color' => '#005B96', 'footer_color' => '#03396C', 'header_text_color' => '#FFFFFF', 'footer_text_color' => '#DDEEFF',], 'Playful' => ['font_family' => 'Comic Sans MS', 'font_size' => 17, 'header_color' => '#FFB6C1', 'footer_color' => '#87CEFA', 'header_text_color' => '#000000', 'footer_text_color' => '#333333',], 'Romantic' => ['font_family' => 'Dancing Script', 'font_size' => 18, 'header_color' => '#E75480', 'footer_color' => '#FFC0CB', 'header_text_color' => '#FFFFFF', 'footer_text_color' => '#7A003C',],];

    public function mount($surveyId)
    {
        $this->surveyId = $surveyId;
        $this->themeData();
    }
    public function themeData()
    {
        if ($settings = SurveyThemingSetting::where('survey_id',  $this->surveyId)->first()) {
            $this->fill(collect($settings->toArray())->except('logo')->toArray());
            $this->existing_logo = $settings->logo;
        }
    }

    public function updateColorMode()
    {
        if ($this->color_mode === 'solid') {
            $this->fill([
                'header_color' => '#ffffff',
                'footer_color' => '#ffffff',
                'header_text_color' => '#000000',
                'footer_text_color' => '#000000',
            ]);
        } else {
            $this->fill([
                'gradient_start' => '#2a7b9b',
                'gradient_middle' => '#57c785',
                'gradient_end' => '#eddd53',
                'gradient_angle' => 90,
            ]);
        }
    }

    public function updatedThemeName($theme)
    {
        if ($theme == 'custom') {
            return;
        }
        if (!$theme || !isset($this->themes[$theme])) return;

        $this->fill($this->themes[$theme]);
        $this->livePreview = true;
        $this->save();
        $this->themeData();
        // dd($this->font_family, $this->font_size);
    }

    public function contentChanged($editorId, $content)
    {
        $this->{$editorId} = $content;
        $this->livePreview = true;
        $this->save();
    }

    public function updated($name, $value)
    {
        if ($name == 'font_size') {

            if ($value === null || $value === '') {
                $this->resetErrorBag('font_size');
                return;
            }

            if ($value < 8 || $value > 30) {
                $this->addError('font_size', 'Font size must be between 8 and 30.');
                return;
            } else {
                $this->resetErrorBag('font_size');
            }
        }
        $this->livePreview = true;
        $this->save();
    }

    public function save()
    {
        // dd($this->logo);
        $validated = $this->validate([
            'theme_name' => 'nullable|string|max:255',
            'show_next_prev' => 'boolean',
            'font_family' => 'nullable|string|max:255',
            'font_size' => 'nullable|integer',
            'header_text' => 'nullable|string',
            'footer_text' => 'nullable|string',
            'header_color' => 'nullable|string|max:20',
            'footer_color' => 'nullable|string|max:20',
            'header_text_color' => 'nullable|string|max:20',
            'footer_text_color' => 'nullable|string|max:20',
            'branding_text' => 'nullable|string',
            'already_attempted_screen' => 'nullable|string',
            'expired_screen' => 'nullable|string',
            'thankyou_screen_text' => 'nullable|string',
            'logo_alignment' => 'nullable|string|in:start,center,end',

            // 🎨 New gradient fields
            'color_mode' => 'required|string|in:solid,gradient',
            'gradient_start' => 'nullable|string|max:20',
            'gradient_middle' => 'nullable|string|max:20',
            'gradient_end' => 'nullable|string|max:20',
            'gradient_angle' => 'nullable|integer|min:0|max:360',
            'gradient_opacity' => 'nullable',
            'survey_page' => 'nullable',
        ]);
        // 🖼️ Handle file upload
        if ($this->logo instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $validated['logo'] = $this->logo->store('logos', 'public');
        }

        // 🧾 Render Quill editor fields
        foreach (['header_text', 'footer_text', 'branding_text'] as $field) {
            if (is_array($this->$field)) {
                $validated[$field] = $this->quillRender($this->$field);
            }
        }

        // 🧠 Handle gradient vs solid logic
        if ($this->color_mode === 'gradient') {
            $validated['background_style'] = "linear-gradient({$this->gradient_angle}deg, {$this->gradient_start} 0%, " .
                ($this->gradient_middle ? "{$this->gradient_middle} 50%, " : "") .
                "{$this->gradient_end} 100%)";
        } else {
            $validated['background_style'] = $this->header_color; // fallback for solid
        }

        SurveyThemingSetting::updateOrCreate(
            ['survey_id' => $this->surveyId],
            array_merge($validated, ['survey_id' => $this->surveyId])
        );

        // ✅ Feedback and refresh
        if (!$this->livePreview) {
            $this->js("toastr.success('Theming settings saved successfully!')");
        }

        $this->dispatch('refreshPreview', $this->surveyId);
    }


    public function render()
    {
        return view('livewire.survey.survey-theming-form');
    }
}
