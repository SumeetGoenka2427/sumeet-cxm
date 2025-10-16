<div>
    <div class="dashboardMain" style="padding-top:76px">
        <div class="container-fluid py-5">
            <h2 class="mb-4 fw-bold text-primary">Survey Configuration</h2>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <!-- Info Fields Section -->
                    <div class="mb-5">
                        <h5 class="fw-semibold mb-3 text-primary">Info Fields</h5>
                        <div class="fields-container">
                            @foreach ($fields as $index => $field)
                                <div class="card border-0 shadow-sm mb-3 field-card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h6 class="fw-semibold mb-0">Field #{{ $index + 1 }}</h6>
                                            <button class="btn btn-sm btn-outline-danger"
                                                wire:click="removeField({{ $index }})">
                                                <i class="fas fa-trash-alt"></i> Remove
                                            </button>
                                        </div>

                                        <!-- Label -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Field Label</label>
                                            <input type="text" class="form-control" placeholder="Enter field label"
                                                wire:model.lazy="fields.{{ $index }}.label">
                                            @error("fields.$index.label")
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Type -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Field Type</label>
                                            <select class="form-select" wire:model="fields.{{ $index }}.type"
                                                wire:change="onTypeChanged({{ $index }}, $event.target.value)">
                                                <option value="">-- Select Type --</option>
                                                <option value="text">Text Input</option>
                                                <option value="number">Number</option>
                                                <option value="email">Email</option>
                                                <option value="date">Date</option>
                                                <option value="select">Dropdown</option>
                                                <option value="radio">Radio Buttons</option>
                                            </select>
                                            @error("fields.$index.type")
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        @if ($field['type'] == 'number')
                                            <div class="form-check form-switch">
                                                <input type="checkbox" class="form-check-input"
                                                    id="otpVerification{{ $index }}"
                                                    wire:model.lazy="fields.{{ $index }}.otp_verification">
                                                <label class="form-check-label"
                                                    for="otpVerification{{ $index }}">
                                                    Otp Verification
                                                </label>
                                            </div>
                                        @endif
                                        <!-- Options -->
                                        @if (in_array($field['type'], ['select', 'radio']))
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Options</label>
                                                <div class="options-container">
                                                    @foreach ($field['options'] as $optIndex => $option)
                                                        <div class="input-group mb-2 option-item">
                                                            <input type="text" class="form-control"
                                                                placeholder="Option {{ $optIndex + 1 }}"
                                                                wire:model.lazy="fields.{{ $index }}.options.{{ $optIndex }}">
                                                            @if ($optIndex != 0)
                                                                <button class="btn btn-outline-danger"
                                                                    wire:click.prevent="removeOption({{ $index }}, {{ $optIndex }})">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                        @error("fields.$index.options.$optIndex")
                                                            <div class="text-danger small">{{ $message }}</div>
                                                        @enderror
                                                    @endforeach
                                                </div>
                                                @if ($optIndex < 4)
                                                    <button class="btn btn-outline-primary btn-sm"
                                                        wire:click.prevent="addOption({{ $index }})">
                                                        <i class="fas fa-plus"></i> Add Option
                                                    </button>
                                                @endif
                                            </div>
                                        @elseif ($field['type'] === 'date')
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Default Date</label>
                                                <input type="date" class="form-control"
                                                    wire:model.lazy="fields.{{ $index }}.default_date">
                                                @error("fields.$index.default_date")
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        @endif

                                        <!-- Required -->
                                        <div class="form-check form-switch">
                                            <input type="checkbox" class="form-check-input"
                                                id="isRequired{{ $index }}"
                                                wire:model.lazy="fields.{{ $index }}.is_required">
                                            <label class="form-check-label" for="isRequired{{ $index }}">
                                                Required Field
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button class="btn btn-primary mt-3" wire:click="addField">
                            <i class="fas fa-plus"></i> Add New Field
                        </button>
                    </div>

                    <!-- Multilingual Section -->
                    <div class="mb-5">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="multilingualToggle"
                                wire:model="is_multilingual" wire:change="updateMultilingual">
                            <label class="form-check-label fw-semibold" for="multilingualToggle">
                                Enable Multilingual Survey
                            </label>
                        </div>

                        @if ($is_multilingual)
                            <div class="multilingual-settings">
                                <h5 class="fw-semibold mb-3 text-primary">Survey Languages</h5>
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-6" wire:ignore>
                                        <label class="form-label fw-semibold">Select Languages</label>
                                        <select id="languageSelect" class="form-select" multiple>
                                            @foreach ($languages as $lang)
                                                <option value="{{ $lang->id }}">
                                                    {{ $lang->name }} ({{ $lang->code }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="d-flex gap-3 mt-4">
                        <button class="btn btn-success px-4" wire:click="saveConfig">
                            <i class="fas fa-save"></i> Save Configuration
                        </button>
                        <a href="{{ route('create-survey', ['surveyId' => base64_encode($surveyId)]) }}"
                            class="btn btn-outline-secondary px-4">
                            <i class="fas fa-forward"></i> Skip
                        </a>

                    </div>

                    @if (session()->has('message'))
                        <div class="alert alert-success mt-4">
                            <i class="fas fa-check-circle"></i> {{ session('message') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
    <style>
        /* Enhanced Field Cards */
        .field-card {
            border-left: 4px solid #0d6efd !important;
            transition: all 0.2s ease;
        }

        .field-card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
        }

        /* Options styling */
        .options-container {
            max-height: 200px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .option-item {
            transition: all 0.2s ease;
        }

        .option-item:hover {
            transform: translateX(2px);
        }

        /* Form elements */
        .form-control,
        .form-select {
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
        }

        /* Buttons */
        .btn {
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
        }

        .btn-outline-danger {
            border-color: #dc3545;
        }

        /* Choices.js customization */
        .choices__inner {
            min-height: 45px;
            border-radius: 0.375rem !important;
        }

        .choices__list--multiple .choices__item {
            background-color: #0d6efd;
            border: 1px solid #0a58ca;
            border-radius: 4px;
        }

        /* Section headers */
        h5.fw-semibold {
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #f0f0f0;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .multilingual-settings .row>div {
                width: 100% !important;
                margin-bottom: 1rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <!-- Your existing Choices.js script remains unchanged -->
    <script>
        document.addEventListener('livewire:init', function() {
            let choicesInstance = null;
            let currentSelections = [];

            function initializeChoices() {
                const element = document.getElementById('languageSelect');
                if (!element) return;

                if (choicesInstance) {
                    currentSelections = choicesInstance.getValue(true);
                    choicesInstance.destroy();
                }

                choicesInstance = new Choices(element, {
                    removeItemButton: true,
                    searchPlaceholderValue: 'Search languages...',
                    shouldSort: false,
                    duplicateItemsAllowed: false,
                    classNames: {
                        containerInner: 'choices__inner',
                        input: 'choices__input'
                    }
                });

                if (currentSelections.length > 0) {
                    currentSelections.forEach(value => {
                        const option = element.querySelector(`option[value="${value}"]`);
                        if (option) {
                            option.selected = true;
                        }
                    });
                    choicesInstance._renderItems();
                }

                element.addEventListener('change', function() {
                    currentSelections = Array.from(element.selectedOptions).map(option => option.value);
                    Livewire.dispatch('languagesUpdated', {
                        languages: currentSelections
                    });
                });
            }

            initializeChoices();

            Livewire.hook('morph.updated', () => {
                setTimeout(initializeChoices, 10);
            });
        });
    </script>
@endpush
