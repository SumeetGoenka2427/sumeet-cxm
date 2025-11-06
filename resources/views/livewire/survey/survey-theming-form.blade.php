<div class="dashboardMain mainSection bg-light pb-4  ps-0">
    <div class="container">
        <form wire:submit.prevent="save" class="surveyForm">
            <div class="row px-md-1">
                <div class="col-md-12 px-md-2">
                    <div class="row  px-md-1">
                        <div class="col-12 mb-3 px-md-2">
                            {{-- <div class="cardBox d-flex justify-content-between align-items-center">
                                <h5 class="text-muted d-block mb-0 fs-6 fw-semibold">
                                    After selecting, click on <strong>Preview</strong> to load the changes.
                                </h5>
                                <button type="button" class="btn orangeBtn d-flex align-items-center gap-2"
                                    wire:click="preview">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>Preview</span>
                                </button>
                            </div> --}}
                        </div>


                        <div class="col-lg-7 px-md-2">
                            {{-- Basic Theming --}}
                            <div class="cardBox mb-3">
                                <h5 class="fs-6 fw-semibold mb-3">Basic Theming</h5>
                                <div class="mb-4">
                                    <label class="form-label">Theme Name</label>
                                    <select wire:model.lazy="theme_name" class="form-select">
                                        <option value="">Select Theme</option>
                                        <option value="Classic">Classic</option>
                                        <option value="Modern">Modern</option>
                                        <option value="Elegant">Elegant</option>
                                        <option value="Minimal">Minimal</option>
                                        <option value="Vibrant">Vibrant</option>
                                        <option value="Dark">Dark</option>
                                        <option value="Light">Light</option>
                                        <option value="Corporate">Corporate</option>
                                        <option value="Playful">Playful</option>
                                        <option value="Romantic">Romantic</option>
                                    </select>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="fs-8 fw-medium">Show Next/Previous Buttons</span>
                                    <input type="checkbox" class="form-check-input d-none"
                                        wire:model.lazy="show_next_prev" id="showNextPrev">
                                    <label class="form-check-label toggleSwitch" for="showNextPrev"></label>
                                </div>
                            </div>

                            {{-- Fonts --}}
                            <div class="cardBox mb-3">
                                <h5 class="fs-6 fw-semibold mb-3">Fonts</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Font Family</label>
                                        <select wire:model.lazy="font_family" class="form-select">
                                            <option value="">Select Font</option>
                                            <option>Arial</option>
                                            <option>Verdana</option>
                                            <option>Times New Roman</option>
                                            <option>Georgia</option>
                                            <option>Courier New</option>
                                            <option>Tahoma</option>
                                            <option>Trebuchet MS</option>
                                            <option>Comic Sans MS</option>
                                            <option>Lucida Sans</option>
                                            <option>Montserrat</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Font Size</label>
                                        <select wire:model.lazy="font_size" class="form-select">
                                            <option value="">Select Size</option>
                                            @foreach ([12, 14, 16, 18, 20, 22, 24, 26, 28, 30] as $size)
                                                <option value="{{ $size }}">{{ $size }}px</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- Header & Footer --}}
                            <div class="cardBox mb-3">
                                <h5 class="fs-6 fw-semibold mb-3">Header & Footer</h5>
                                {{-- <div class="mb-3">
                                    <label class="form-label">Caption</label>
                                    <input type="text" wire:model.lazy="caption" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Sub Caption</label>
                                    <input type="text" wire:model.lazy="sub_caption" class="form-control">
                                </div> --}}
                                <div class="mb-3">
                                    <label class="form-label">Header Content</label>
                                    @livewire('livewire-quill', [
                                        'quillId' => 'header_text', // or another unique ID
                                        'data' => $header_text,
                                        'placeholder' => 'Enter header content...',
                                        'classes' => 'bg-white text-primary', // optional styling
                                        // you can also pass 'toolbar' => [...] if you want custom toolbar
                                    ])


                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Footer Content</label>
                                    @livewire('livewire-quill', [
                                        'quillId' => 'footer_text', // or another unique ID
                                        'data' => $footer_text,
                                        'placeholder' => 'Enter footer content...',
                                        'classes' => 'bg-white text-primary', // optional styling
                                        // you can also pass 'toolbar' => [...] if you want custom toolbar
                                    ])
                                </div>

                                <h5 class="fs-6 fw-semibold mb-1">Colors</h5>
                                <div class="row g-3 colorOption">
                                    <div class="col-md-6">
                                        <label class="form-label d-block mb-1">Header Background Color</label>
                                        <div class="input-group">
                                            <input type="color" wire:model.lazy="header_color"
                                                class="form-control form-control-color"
                                                title="Choose Header Background">
                                            <span class="input-group-text">{{ $header_color }}</span>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label d-block mb-1">Footer Background Color</label>
                                        <div class="input-group">
                                            <input type="color" wire:model.lazy="footer_color"
                                                class="form-control form-control-color"
                                                title="Choose Footer Background">
                                            <span class="input-group-text">{{ $footer_color }}</span>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label d-block mb-1">Header Text Color</label>
                                        <div class="input-group">
                                            <input type="color" wire:model.lazy="header_text_color"
                                                class="form-control form-control-color"
                                                title="Choose Header Text Color">
                                            <span class="input-group-text">{{ $header_text_color }}</span>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label d-block mb-1">Footer Text Color</label>
                                        <div class="input-group">
                                            <input type="color" wire:model.lazy="footer_text_color"
                                                class="form-control form-control-color"
                                                title="Choose Footer Text Color">
                                            <span class="input-group-text">{{ $footer_text_color }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Custom Screens --}}
                            <div class="cardBox mb-3">
                                <h5 class="fs-6 fw-semibold mb-3">Custom Screens</h5>

                                <div class="mb-3">
                                    <label class="form-label">Already Attempted Screen</label>
                                    <textarea wire:model.lazy="already_attempted_screen" class="form-control" rows="2"></textarea>
                                </div>

                                <div class="">
                                    <label class="form-label">Expired Screen</label>
                                    <textarea wire:model.lazy="expired_screen" class="form-control" rows="2"></textarea>
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">Thank You Screen Message</label>
                                    <textarea wire:model.lazy="thankyou_screen_text" class="form-control" rows="2"
                                        placeholder="Enter your thank you message"></textarea>
                                </div>
                            </div>

                            {{-- Branding --}}
                            <div class="cardBox">
                                <div class="mb-2">
                                    <h5 class="fs-6 fw-semibold mb-3">Branding</h5>
                                    <div class="">
                                        <label class="form-label">Branding Text</label>
                                        @livewire('livewire-quill', [
                                            'quillId' => 'branding_text', // or another unique ID
                                            'data' => $branding_text,
                                            'placeholder' => 'Enter header content...',
                                            'classes' => 'bg-white text-primary', // optional styling
                                            // you can also pass 'toolbar' => [...] if you want custom toolbar
                                        ])
                                    </div>
                                </div>
                                <div class="">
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
                        </div>

                        {{-- Right Column: Preview --}}
                        <div class="col-lg-5 mb-3 px-md-2">
                            <div class="surveyPreview position-sticky" style="top: 123px;">
                                <livewire:survey.survey-preview :surveyId="$surveyId" :onlyMobile="true" />
                            </div>
                        </div>

                        {{-- Save Button --}}
                        <div class="col-md-12 pt-4">
                            <div class="text-center">
                                <button type="submit" class="btn orangeBtn px-4">Save Settings</button>
                            </div>
                        </div>
                    </div>
                </div>
        </form>
    </div>


</div>
