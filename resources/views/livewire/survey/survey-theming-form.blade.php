    <div class="container">
        @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])
        <div class="dashboardMain mainSection pb-4">
            @include('layouts.survey-nav-header')
            <form wire:submit.prevent="save" class="surveyForm" enctype="multipart/form-data">
                <div class="row px-md-1">
                    <div class="col-md-12 px-md-2">
                        <div class="row px-md-1">

                            {{-- LEFT COLUMN --}}
                            <div class="col-lg-7 px-md-2">

                                {{-- BASIC THEMING --}}
                                <div class="cardBox mb-3">
                                    <h5 class="fs-6 mb-3">Basic Theming</h5>

                                    {{-- Theme Selector --}}
                                    <div class="mb-4">
                                        <label class="form-label">Theme Name</label>
                                        <select wire:model.lazy="theme_name" class="form-select">
                                            <option value="custom">Custom</option>
                                            @foreach (array_keys($themes) as $theme)
                                                <option value="{{ $theme }}">{{ $theme }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Show Next/Prev Buttons --}}
                                    {{-- <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="fs-8 fw-medium">Show Next/Previous Buttons</span>
                                        <input type="checkbox" id="showNextPrev" class="d-none"
                                            wire:model.lazy="show_next_prev">
                                        <label for="showNextPrev" class="form-check-label toggleSwitch"></label>
                                    </div> --}}
                                </div>
                                <div class="cardBox mb-3">
                                    <h5 class="fs-6 mb-3">Survey Pages</h5>

                                    {{-- Theme Selector --}}
                                    <div class="mb-4">
                                        <label class="form-label">Survey Page Type</label>
                                        <select wire:model.lazy="survey_page" class="form-select">
                                            <option value="single">Single Page</option>
                                            <option value="multi">Multi Page</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- FONTS --}}
                                <div class="cardBox mb-3">
                                    <h5 class="fs-6 mb-3">Fonts</h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Font Family</label>
                                            <select wire:model.lazy="font_family"
                                                wire:key="font_family-{{ $font_family }}" class="form-select">
                                                <option value="">Select Font</option>
                                                @foreach (['Arial', 'Verdana', 'Times New Roman', 'Georgia', 'Helvetica Neue', 'Courier New', 'Dancing Script', 'Tahoma', 'Open Sans', 'Trebuchet MS', 'Comic Sans MS', 'Lucida Sans', 'Montserrat', 'Roboto Mono'] as $font)
                                                    <option value="{{ $font }}">{{ $font }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Font Size (8-30px)</label>

                                            <input type="number" min="8" max="30" step="1"
                                                wire:model.lazy="font_size" wire:key="font_size-{{ $font_size }}"
                                                class="form-control @error('font_size') is-invalid @enderror"
                                                placeholder="e.g. 16">
                                            @error('font_size')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                        </div>
                                    </div>
                                </div>

                                {{-- HEADER & FOOTER --}}
                                <div class="cardBox mb-3">
                                    <h5 class="fs-6 mb-3">Header & Footer</h5>

                                    <div class="mb-3">
                                        <label class="form-label">Header Content</label>
                                        @livewire('livewire-quill', [
                                            'quillId' => 'header_text',
                                            'data' => $header_text,
                                            'placeholder' => 'Enter header content...',
                                            'classes' => 'bg-white text-primary',
                                        ])
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Footer Content</label>
                                        @livewire('livewire-quill', [
                                            'quillId' => 'footer_text',
                                            'data' => $footer_text,
                                            'placeholder' => 'Enter footer content...',
                                            'classes' => 'bg-white text-primary',
                                        ])
                                    </div>

                                    {{-- 🎨 COLOR MODE --}}
                                    <h5 class="fs-6 fw-semibold mb-1">Colors</h5>
                                    <div class=" mb-3">
                                        <div class="mb-3">
                                            <label class="form-label d-block mb-2">Color Mode</label>
                                            <div class="d-flex align-items-center gap-4 customRadioGroup">
                                                <div>
                                                    <input type="radio" id="solidMode" name="color_mode"
                                                        value="solid" wire:model="color_mode"
                                                        wire:change="updateColorMode" class="d-none">
                                                    <label for="solidMode" class="ms-1">Solid</label>
                                                </div>
                                                <div>
                                                    <input type="radio" id="gradientMode" name="color_mode"
                                                        value="gradient" wire:model="color_mode"
                                                        wire:change="updateColorMode" class="d-none">
                                                    <label for="gradientMode" class="ms-1">Gradient</label>
                                                </div>
                                                <div>
                                                    <input type="radio" id="imageBgMode" name="color_mode"
                                                        value="bgImage" wire:model="color_mode"
                                                        wire:change="updateColorMode" class="d-none">
                                                    <label for="imageBgMode" class="ms-1">Background Image</label>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 🧱 SOLID MODE --}}
                                        @if ($color_mode === 'solid')
                                            <div class="row g-3 colorOption mb-3">
                                                @foreach ([
                                                        'header_color' => 'Header Background',
                                                        'body_color' => 'Body Background',
                                                        'footer_color' => 'Footer Background',
                                                    ] as $field => $label)
                                                    <div class="col-md-6">
                                                        <label class="form-label d-block mb-1">
                                                            {{ $label }} Color
                                                        </label>

                                                        <div class="input-group align-items-center">
                                                            <input type="color" wire:model.lazy="{{ $field }}"
                                                                class="form-control form-control-color"
                                                                title="Select {{ $label }} Color">

                                                            <span class="input-group-text small px-2">
                                                                {{ $$field }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        {{-- ✍️ TEXT COLORS (always visible) --}}
                                        <div class="row g-3 colorOption  mb-3">
                                            @foreach ([
                                                    'header_text_color' => 'Header Text',
                                                    'body_text_color' => 'Body Text',
                                                    'footer_text_color' => 'Footer Text',
                                                ] as $field => $label)
                                                <div class="col-md-6">
                                                    <label class="form-label d-block mb-1">{{ $label }}
                                                        Color</label>
                                                    <div class="input-group align-items-center">
                                                        <input type="color" wire:model.lazy="{{ $field }}"
                                                            class="form-control form-control-color">
                                                        <span
                                                            class="input-group-text small px-2">{{ $$field }}</span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        {{-- 🌈 GRADIENT MODE --}}
                                        @if ($color_mode === 'gradient')
                                            <div class="gradient-picker colorOption mb-3">
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label small">Start Color</label>
                                                        <div class="input-group">
                                                            <input type="color" wire:model="gradient_start"
                                                                class="form-control form-control-color">
                                                            <span
                                                                class="input-group-text">{{ $gradient_start }}</span>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label small">Middle Color (Optional)</label>
                                                        <div class="input-group">
                                                            <input type="color" wire:model="gradient_middle"
                                                                class="form-control form-control-color">
                                                            <span
                                                                class="input-group-text">{{ $gradient_middle }}</span>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label small">End Color</label>
                                                        <div class="input-group">
                                                            <input type="color" wire:model="gradient_end"
                                                                class="form-control form-control-color">
                                                            <span class="input-group-text">{{ $gradient_end }}</span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-2 slider-rating">
                                                        <label class="form-label small">Angle (°)</label>

                                                        <input type="range" min="0" max="360"
                                                            wire:model.lazy="gradient_angle" class="range-slider">
                                                        <small class="text-muted">{{ $gradient_angle }}°</small>
                                                    </div>

                                                    {{-- Opacity for Gradient --}}
                                                    <div class="col-12 slider-rating">
                                                        <label class="form-label small">Gradient Opacity</label>
                                                        <input type="range" min="0" max="1"
                                                            step="0.05" wire:model.lazy="gradient_opacity"
                                                            class="range-slider">
                                                        <small class="text-muted">Opacity:
                                                            {{ $gradient_opacity * 100 }}%</small>
                                                    </div>

                                                    {{-- Live Gradient Preview --}}
                                                    <div class="col-12 mt-3">
                                                        <div class="p-2 rounded border"
                                                            style="height:45px;
                                                                    background: linear-gradient({{ $gradient_angle }}deg,
                                                                        {{ $gradient_start }} 0%,
                                                                        @if ($gradient_middle) {{ $gradient_middle }} 50%, @endif
                                                                        {{ $gradient_end }} 100%);
                                                                    opacity: {{ $gradient_opacity }};
                                                                ">
                                                        </div>
                                                        <small class="text-muted d-block mt-1">
                                                            Preview: linear-gradient({{ $gradient_angle }}deg,
                                                            {{ $gradient_start }} 0%,
                                                            @if ($gradient_middle)
                                                                {{ $gradient_middle }} 50%,
                                                            @endif
                                                            {{ $gradient_end }} 100%) • Opacity
                                                            {{ $gradient_opacity * 100 }}%
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                            <label class="form-label d-block mb-1">Background Image</label>
                                        <input type="file"  class="form-control mb-3">
                                    </div>

                                </div>

                                {{-- CUSTOM SCREENS --}}
                                <div class="cardBox mb-3">
                                    <h5 class="fs-6 mb-3">Custom Screens</h5>

                                    <div class="mb-3">
                                        <label class="form-label">Already Attempted Screen</label>
                                        <textarea wire:model.lazy="already_attempted_screen" class="form-control" rows="2"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Expired Screen</label>
                                        <textarea wire:model.lazy="expired_screen" class="form-control" rows="2"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Thank You Screen Message</label>
                                        <textarea wire:model.lazy="thankyou_screen_text" class="form-control" rows="2"
                                            placeholder="Enter your thank you message"></textarea>
                                    </div>
                                </div>

                                {{-- BRANDING --}}
                                <div class="cardBox mb-3">
                                    <h5 class="fs-6 mb-3">Branding</h5>

                                    <div class="mb-3">
                                        <label class="form-label">Branding Text</label>
                                        @livewire('livewire-quill', [
                                            'quillId' => 'branding_text',
                                            'data' => $branding_text,
                                            'placeholder' => 'Enter branding text...',
                                            'classes' => 'bg-white text-primary',
                                        ])
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Branding Logo</label>
                                        <input type="file" wire:model.lazy="logo" class="form-control mb-3">

                                        <div class="row">
                                            @if ($existing_logo)
                                                <div class="col-md-6">
                                                    <div>Current Logo:</div>
                                                    <img src="{{ Storage::url($existing_logo) }}" width="100"
                                                        class="img-thumbnail mt-2" alt="Logo">
                                                </div>
                                            @endif

                                            <div class="col-md-6">
                                                <label class="form-label">Logo Alignment</label>
                                                <select wire:model.lazy="logo_alignment" class="form-select">
                                                    <option value="start">Left</option>
                                                    <option value="center">Center</option>
                                                    <option value="end">Right</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                    <div class="cardBox mb-3">
                                        <h5 class="fs-6 mb-3">Background Image</h5>

                                        <div class="mb-3">
                                            <label class="form-label">Upload Background Image</label>
                                            <input type="file" wire:model="bg_image" class="form-control">

                                            @error('bg_image')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        @if ($existing_bg_image)
                                            <div class="mt-2">
                                                <label class="form-label">Current Background</label>
                                                <div>
                                                    <img src="{{ Storage::url($existing_bg_image) }}"
                                                        class="img-thumbnail" width="200">
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Preview new upload --}}
                                        @if ($bg_image)
                                            <div class="mt-2">
                                                <label class="form-label">Preview</label>
                                                <div class="col-md-6">
                                                    <div>Bg Image:</div>
                                                    <img src="{{ Storage::url($bg_image) }}" width="100"
                                                        class="img-thumbnail mt-2" alt="Logo">
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                            </div>

                            {{-- RIGHT COLUMN: PREVIEW --}}
                            <div class="col-lg-5 mb-3 px-md-2">
                                <div class="surveyPreview position-sticky surveyPreviewRight" style="top: 69px;">
                                    <livewire:survey.survey-preview :surveyId="$surveyId" :onlyMobile="true" />
                                </div>
                            </div>

                            {{-- SAVE BUTTON --}}
                            <div class="col-md-12 pt-4 text-center">
                                <button type="submit" class="btn orangeBtn px-4">Save Settings</button>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
