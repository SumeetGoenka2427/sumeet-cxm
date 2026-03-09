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
    public $body_color = '#ffffff';
    public $header_text_color = '#000000';
    public $body_text_color = '#000000';
    public $footer_text_color = '#000000';
    public $color_mode = 'solid';
    public $logo;
    public $existing_logo;
    public $survey_page = 'multi';
    public $gradient_opacity;
    public $bg_image;
    public $existing_bg_image;

    // Gradient
    public $gradient_start = '#2a7b9b';
    public $gradient_middle = '#57c785';
    public $gradient_end = '#eddd53';
    public $gradient_angle = 90;

    public $livePreview = false;

    public $themes = [

        'Banking Midnight' => [
            'font_family' => 'Inter, system-ui',
            'font_size' => 16,
            'header_color' => '#0B132B',
            'body_color' => '#E6EEF8',
            'footer_color' => '#1C2541',
            'header_text_color' => '#FFFFFF',
            'body_text_color' => '#1C2541',
            'footer_text_color' => '#A9BCD0',
            'bg_image' => 'survey-backgrounds/banking-dark.jpg',
        ],

        'Fintech Neo' => [
            'font_family' => 'Plus Jakarta Sans, sans-serif',
            'font_size' => 16,
            'header_color' => '#b5acdb',
            'body_color' => '#ECFEFF',
            'footer_color' => '#134E4A',
            'header_text_color' => '#FFFFFF',
            'body_text_color' => '#ffffff',
            'footer_text_color' => '#99F6E4',
            'bg_image' => 'survey-backgrounds/fintech.jpg',
        ],

        'Hospital Serene' => [
            'font_family' => 'Outfit, sans-serif',
            'font_size' => 16,
            'header_color' => '#8fd6e8',
            'body_color' => '#F8FAFC',
            'footer_color' => '#0369A1',
            'header_text_color' => '#075985',
            'body_text_color' => '#ffffff',
            'footer_text_color' => '#BAE6FD',
            'bg_image' => 'survey-backgrounds/medical.jpg',
        ],

        'Corporate Slate' => [
            'font_family' => 'Manrope, sans-serif',
            'font_size' => 16,
            'header_color' => '#1F2937',
            'body_color' => '#F9FAFB',
            'footer_color' => '#111827',
            'header_text_color' => '#F9FAFB',
            'body_text_color' => '#374151',
            'footer_text_color' => '#9CA3AF',
            'bg_image' => 'survey-backgrounds/corporate.jpg',
        ],

        'Startup Electric' => [
            'font_family' => 'Urbanist, sans-serif',
            'font_size' => 17,
            'header_color' => '#7C3AED',
            'body_color' => '#F5F3FF',
            'footer_color' => '#4C1D95',
            'header_text_color' => '#FFFFFF',
            'body_text_color' => '#312E81',
            'footer_text_color' => '#DDD6FE',
            'bg_image' => 'survey-backgrounds/abstract-dynamic.jpg',
        ],

        'Consulting Minimal' => [
            'font_family' => 'Playfair Display, serif',
            'font_size' => 18,
            'header_color' => '#2C2C2C',
            'body_color' => '#FFFFFF',
            'footer_color' => '#1A1A1A',
            'header_text_color' => '#FAFAFA',
            'body_text_color' => '#333333',
            'footer_text_color' => '#A3A3A3',
            'bg_image' => 'survey-backgrounds/office-minimal.jpg',
        ],

        'Eco Growth' => [
            'font_family' => 'Sora, sans-serif',
            'font_size' => 16,
            'header_color' => '#14532D',
            'body_color' => '#F0FDF4',
            'footer_color' => '#052E16',
            'header_text_color' => '#DCFCE7',
            'body_text_color' => '#064E3B',
            'footer_text_color' => '#86EFAC',
            'bg_image' => 'survey-backgrounds/nature-abstract.jpg',
        ],

        'Venture Dark' => [
            'font_family' => 'Satoshi, sans-serif',
            'font_size' => 16,
            'header_color' => '#18181B',
            'body_color' => '#27272A',
            'footer_color' => '#09090B',
            'header_text_color' => '#F4F4F5',
            'body_text_color' => '#E4E4E7',
            'footer_text_color' => '#A1A1AA',
            'bg_image' => 'survey-backgrounds/dark-gradient.jpg',
        ],

        'Health Tech Soft' => [
            'font_family' => 'DM Sans, sans-serif',
            'font_size' => 16,
            'header_color' => '#E0F2FE',
            'body_color' => '#FFFFFF',
            'footer_color' => '#0284C7',
            'header_text_color' => '#075985',
            'body_text_color' => '#334155',
            'footer_text_color' => '#BAE6FD',
            'bg_image' => 'survey-backgrounds/soft-medical.jpg',
        ],

        'Luxury Estate' => [
            'font_family' => 'Cormorant Garamond, serif',
            'font_size' => 18,
            'header_color' => '#3F3F46',
            'body_color' => '#FAF9F7',
            'footer_color' => '#27272A',
            'header_text_color' => '#F5F5F4',
            'body_text_color' => '#292524',
            'footer_text_color' => '#D6D3D1',
            'bg_image' => 'survey-backgrounds/luxury-interior.jpg',
        ],

        'Cyber Security' => [
            'font_family' => 'JetBrains Mono, monospace',
            'font_size' => 15,
            'header_color' => '#020617',
            'body_color' => '#020617',
            'footer_color' => '#020617',
            'header_text_color' => '#22C55E',
            'body_text_color' => '#4ADE80',
            'footer_text_color' => '#16A34A',
            'bg_image' => 'survey-backgrounds/matrix-grid.jpg',
        ],

        'Creative Studio' => [
            'font_family' => 'Clash Display, sans-serif',
            'font_size' => 17,
            'header_color' => '#F97316',
            'body_color' => '#FFF7ED',
            'footer_color' => '#7C2D12',
            'header_text_color' => '#FFFFFF',
            'body_text_color' => '#7C2D12',
            'footer_text_color' => '#FED7AA',
            'bg_image' => 'survey-backgrounds/abstract-art.jpg',
        ],
    ];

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
            // $this->existing_bg_image = $setting->bg_image ?? null;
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

        if (isset($this->themes[$theme])) {
            $this->existing_bg_image = $this->themes[$theme]['bg_image'];
        }
        $this->fill($this->themes[$theme]);
        $this->livePreview = true;
        $this->save();
        $this->themeData();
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
            'body_color' => 'nullable|string|max:20',
            'footer_color' => 'nullable|string|max:20',
            'header_text_color' => 'nullable|string|max:20',
            'body_text_color' => 'nullable|string|max:20',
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
            // 'bg_image' => 'nullable|image|max:2048',
        ]);
        // 🖼️ Handle file upload
        if ($this->logo instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $validated['logo'] = $this->logo->store('logos', 'public');
        }

        // Background image upload
        if ($this->bg_image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $validated['bg_image'] = $this->bg_image->store('survey-backgrounds', 'public');
        }

        if ($this->existing_bg_image) {
            $validated['bg_image'] = $this->bg_image;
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
