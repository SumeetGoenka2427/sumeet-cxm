<div class="dashboardMain mainSection bg-light pb-4  ps-0">
    <div class="container-fluid">
        <form wire:submit.prevent="save" class="surveyForm">
            <div class="row px-md-1">
                <div class="col-md-3 px-md-2">
                    <div class="cardBox languageFilter">
                        {{-- <div class="card-header pb-3 bg-white border-bottom">
                            <h5 class="mb-0 fw-semibold fs-6"></h5>
                        </div> --}}
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush tamplateListing">
                                <!--[if BLOCK]><![endif]-->
                                <li wire:key="lang-hi" wire:click="$set('selectedLanguage', 'hi')"
                                    style="cursor:pointer;" class="list-group-item list-group-item-action active">
                                    Dashboard
                                </li>
                                <li wire:key="lang-gu" wire:click="$set('selectedLanguage', 'gu')"
                                    style="cursor:pointer;" class="list-group-item list-group-item-action">
                                    Dashboard
                                </li>
                             
                                <!--[if ENDBLOCK]><![endif]-->
                            </ul>

                        </div>
                    </div>
                </div>
                <div class="col-md-9 px-md-2">
                    <div class="row  px-md-1">
                        <div class="col-12 mb-3 px-md-2">
                            <div class="cardBox d-flex justify-content-end">
                                <button type="button" class="btn orangeBtn d-flex align-items-center gap-2"
                                    wire:click="preview">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>Preview</span>
                                </button>
                            </div>
                        </div>

                        <div class="col-lg-7 px-md-2">
                            {{-- Basic Theming --}}
                            <div class="cardBox mb-3">
                                <h5 class="fs-6 fw-semibold mb-3">Basic Theming</h5>
                                <div class="mb-4">
                                    <label class="form-label">Theme Name</label>
                                    <select wire:model="theme_name" class="form-select">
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
                                    <input type="checkbox" class="form-check-input d-none" wire:model="show_next_prev"
                                        id="showNextPrev">
                                    <label class="form-check-label toggleSwitch" for="showNextPrev"></label>
                                </div>
                            </div>

                            {{-- Fonts --}}
                            <div class="cardBox mb-3">
                                <h5 class="fs-6 fw-semibold mb-3">Fonts</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Font Family</label>
                                        <select wire:model="font_family" class="form-select">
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
                                        <select wire:model="font_size" class="form-select">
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
                                <div class="mb-3">
                                    <label class="form-label">Caption</label>
                                    <input type="text" wire:model="caption" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Sub Caption</label>
                                    <input type="text" wire:model="sub_caption" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Header Content</label>
                                    <div wire:ignore x-data="quillEditor('header_text', @js($header_text))">
                                        <div x-ref="editor"></div>
                                    </div>

                                    <input type="hidden" id="editor-content-header_text" wire:model="header_text">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Footer Content</label>
                                    <textarea wire:model="footer_text" class="form-control" rows="2"></textarea>
                                </div>

                                <h5 class="fs-6 fw-semibold mb-1">Colors</h5>
                                <div class="row g-3 colorOption">
                                    <div class="col-md-6">
                                        <label class="form-label d-block mb-1">Header Background Color</label>
                                        <div class="input-group">
                                            <input type="color" wire:model="header_color"
                                                class="form-control form-control-color"
                                                title="Choose Header Background">
                                            <span class="input-group-text">{{ $header_color }}</span>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label d-block mb-1">Footer Background Color</label>
                                        <div class="input-group">
                                            <input type="color" wire:model="footer_color"
                                                class="form-control form-control-color"
                                                title="Choose Footer Background">
                                            <span class="input-group-text">{{ $footer_color }}</span>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label d-block mb-1">Header Text Color</label>
                                        <div class="input-group">
                                            <input type="color" wire:model="header_text_color"
                                                class="form-control form-control-color"
                                                title="Choose Header Text Color">
                                            <span class="input-group-text">{{ $header_text_color }}</span>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label d-block mb-1">Footer Text Color</label>
                                        <div class="input-group">
                                            <input type="color" wire:model="footer_text_color"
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
                                    <textarea wire:model="already_attempted_screen" class="form-control" rows="2"></textarea>
                                </div>

                                <div class="">
                                    <label class="form-label">Expired Screen</label>
                                    <textarea wire:model="expired_screen" class="form-control" rows="2"></textarea>
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">Thank You Screen Message</label>
                                    <textarea wire:model="thankyou_screen_text" class="form-control" rows="2"
                                        placeholder="Enter your thank you message"></textarea>
                                </div>
                            </div>

                            {{-- Branding --}}
                            <div class="cardBox">
                                <div class="mb-2">
                                    <h5 class="fs-6 fw-semibold mb-3">Branding</h5>
                                    <div class="">
                                        <label class="form-label">Branding Text</label>
                                        <input type="text" wire:model="branding_text" class="form-control"
                                            placeholder="e.g., Powered by QD">
                                    </div>
                                </div>
                                <div class="">
                                    <label class="form-label">Branding Logo</label>
                                    <input type="file" wire:model="logo" class="form-control mb-3">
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
                                            <select wire:model="logo_alignment" class="form-select">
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

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('quillEditor', (propertyName, initialContent) => ({
                quill: null,
                content: initialContent || '',
                editorId: `editor-content-${propertyName}`,

                init() {
                    this.$nextTick(() => {
                        // ✅ Prevent re-initialization if Quill already exists on this element
                        if (this.$refs.editor.__quillInstance) {
                            this.quill = this.$refs.editor.__quillInstance;
                            return;
                        }

                        this.initializeQuill();
                        this.$refs.editor.__quillInstance = this.quill; // store reference
                        this.quill.on('text-change', () => this.updateLivewire());
                    });

                    // ✅ When Livewire updates data
                    Livewire.hook('message.processed', () => {
                        const input = document.getElementById(this.editorId);
                        if (input && this.quill && input.value !== this.quill.root.innerHTML) {
                            this.quill.root.innerHTML = input.value;
                            this.content = input.value;
                        }
                    });
                },

                initializeQuill() {
                    this.quill = new Quill(this.$refs.editor, {
                        theme: 'snow',
                        modules: {
                            toolbar: [
                                [{
                                    font: []
                                }, {
                                    size: []
                                }],
                                ['bold', 'italic', 'underline', 'strike'],
                                [{
                                    color: []
                                }, {
                                    background: []
                                }],
                                [{
                                    script: 'super'
                                }, {
                                    script: 'sub'
                                }],
                                [{
                                    list: 'ordered'
                                }, {
                                    list: 'bullet'
                                }, {
                                    indent: '-1'
                                }, {
                                    indent: '+1'
                                }],
                                [{
                                    direction: 'rtl'
                                }, {
                                    align: []
                                }],
                                ['link', 'image', 'video'],
                                ['clean']
                            ]
                        }
                    });

                    if (this.content) {
                        this.quill.root.innerHTML = this.content;
                    }
                },

                updateLivewire() {
                    this.content = this.quill.root.innerHTML;
                    const input = document.getElementById(this.editorId);
                    if (input) {
                        input.value = this.content;
                        input.dispatchEvent(new Event('input')); // triggers wire:model
                    }
                }
            }));
        });
    </script>
</div>
