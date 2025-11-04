<div>
    <div class="dashboardMain mainSection bg-light pb-4 ps-3">
        <div class="container">
            <div class="cardBox">
                <h2 class="text-center fs-4 fw-bold mb-5">Add Logic</h2>

                <div class="controls mb-4">
                    <div class="mx-auto" style="max-width: 400px;">
                        <label for="question-select" class="form-label">Select Question:</label>
                        <select id="question-select" class="form-select" wire:change="loadQuestion"
                            wire:model="questionId">
                            @if (!empty($questions) && $questions->count())
                                @foreach ($questions as $q)
                                    <option value="{{ $q->id }}" {{ $q->id == $questionId ? 'selected' : '' }}>
                                        {{ $q->question }}
                                    </option>
                                @endforeach
                            @else
                                <option disabled>No questions available</option>
                            @endif

                        </select>
                    </div>
                </div>

                @if (!empty($currentQuestion))
                    <div class="text-center mb-4">
                        <span class="badge bg-info text-dark">
                            {{ ucfirst($currentQuestion->type ?? 'question') }}
                        </span>
                        <h3 id="current-question" class="fs-5 fw-semibold mt-2">
                            {{ $currentQuestion->question ?? 'No question found' }}
                        </h3>
                    </div>
                @endif


                <div id="options-container" class="mb-4">
                    {{-- Add All Checkbox - Available for both radio and NPS questions --}}
                    @if (!empty($currentQuestion) && in_array($currentQuestion->type, ['radio', 'nps']))
                        <div class="d-flex justify-content-center mb-3">
                            <div class="card add-all-card" style="max-width: 400px;">
                                <div class="card-body text-center">
                                    <div class="form-check d-inline-block">
                                        <input class="form-check-input add-all-checkbox" type="checkbox"
                                            id="addAllCheckbox" wire:model.live="addAllChecked"
                                            wire:change="toggleAddAll">
                                        <label class="form-check-label fw-bold text-info" for="addAllCheckbox">
                                            <i class="fas fa-list-check me-2"></i>Add Logic for All Options
                                        </label>
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            @if ($currentQuestion->type === 'radio')
                                                Check this to apply the same logic rule to all options of this question
                                            @else
                                                Check this to apply the same logic rule to all NPS categories (Promoter,
                                                Passive, Detractor)
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (!empty($currentQuestion) && $currentQuestion->type === 'radio')
                        @php
                            // Define the input name here
                            $inputName = 'selectedOption_' . $currentQuestion->id;
                        @endphp

                        <div class="d-flex justify-content-center">
                            <div class="w-100" style="max-width: 500px;">
                                <div class="row g-3">
                                    @if (!empty($options) && count($options))
                                        @foreach ($options as $index => $data)
                                            <div class="col-6">
                                                <div class="form-check p-3 text-center border rounded h-100 option-card
                                {{ $selectedOptionId == $data->id ? 'bg-primary text-white' : 'bg-light' }}"
                                                    wire:key="option-{{ $currentQuestion->id }}-{{ $data->id }}"
                                                    wire:click="selectOptionAndLoadLogic({{ $data->id }}, '{{ $data->option }}', '{{ $currentQuestion->type }}')"
                                                    style="cursor: pointer;">
                                                    <input class="form-check-input d-none" type="radio"
                                                        id="option{{ $currentQuestion->id }}_{{ $index }}"
                                                        name="{{ $inputName }}" value="{{ $data->id }}"
                                                        {{ $selectedOptionId == $data->id ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                        for="option{{ $currentQuestion->id }}_{{ $index }}">
                                                        {{ $index + 1 }}. {{ $data->option }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center text-muted">No options available.</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (!empty($currentQuestion) && $currentQuestion->type === 'nps')
                        @php
                            $npsOptions = [
                                ['label' => 'Promoter', 'range' => '9-10', 'color' => 'success'],
                                ['label' => 'Passive', 'range' => '7-8', 'color' => 'warning'],
                                ['label' => 'Detractor', 'range' => '0-6', 'color' => 'danger'],
                            ];
                        @endphp
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            @foreach ($npsOptions as $index => $opt)
                                @php
                                    $optionValue = $opt['label'] . '(' . $opt['range'] . ')';
                                @endphp
                                <div class="card border-{{ $opt['color'] }}" style="min-width: 180px;">
                                    <div class="card-body text-center">
                                        <input type="radio" class="form-check-input mb-2" name="nps"
                                            id="nps_{{ $index }}" value="{{ $optionValue }}"
                                            wire:click="selectNpsOptionAndLoadLogic('{{ $optionValue }}', 'nps')"
                                            {{ $selectedOptionText === $optionValue ? 'checked' : '' }}>
                                        <label for="nps_{{ $index }}">
                                            <h5 class="text-{{ $opt['color'] }}">{{ $opt['label'] }}</h5>
                                            <small class="text-muted">{{ $opt['range'] }}</small>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if (!empty($currentQuestion) && in_array($currentQuestion->type, ['csat', 'ces', 'rating']))
                        @php
                            $scale = (int) ($currentQuestion->scale ?? 5);
                            $typeLabel = strtoupper($currentQuestion->type);

                            // Define scale labels and sentiment groups
                            $ratingGroups = [];

                            switch ($scale) {
                                case 2:
                                    $ratingGroups = [
                                        ['label' => 'Negative (Disagree)', 'values' => [1], 'color' => 'danger'],
                                        ['label' => 'Positive (Agree)', 'values' => [2], 'color' => 'success'],
                                    ];
                                    break;

                                case 3:
                                    $ratingGroups = [
                                        ['label' => 'Negative', 'values' => [1], 'color' => 'danger'],
                                        ['label' => 'Neutral', 'values' => [2], 'color' => 'warning'],
                                        ['label' => 'Positive', 'values' => [3], 'color' => 'success'],
                                    ];
                                    break;

                                case 5:
                                    $ratingGroups = [
                                        ['label' => 'Negative', 'values' => [1, 2], 'color' => 'danger'],
                                        ['label' => 'Neutral', 'values' => [3], 'color' => 'warning'],
                                        ['label' => 'Positive', 'values' => [4, 5], 'color' => 'success'],
                                    ];
                                    break;

                                case 7:
                                    $ratingGroups = [
                                        ['label' => 'Negative', 'values' => [1, 2, 3], 'color' => 'danger'],
                                        ['label' => 'Neutral', 'values' => [4], 'color' => 'warning'],
                                        ['label' => 'Positive', 'values' => [5, 6, 7], 'color' => 'success'],
                                    ];
                                    break;
                                case 10:
                                    $ratingGroups = [
                                        ['label' => 'Negative', 'values' => [1, 2, 3, 4, 5, 6], 'color' => 'danger'],
                                        ['label' => 'Neutral', 'values' => [7, 8], 'color' => 'warning'],
                                        ['label' => 'Positive', 'values' => [9, 10], 'color' => 'success'],
                                    ];
                                    break;

                                default:
                                    // fallback for any scale (acts like 5-point)
                                    $ratingGroups = [
                                        ['label' => 'Negative', 'values' => [1, 2], 'color' => 'danger'],
                                        ['label' => 'Passive', 'values' => [3], 'color' => 'warning'],
                                        ['label' => 'Positive', 'values' => [4, 5], 'color' => 'success'],
                                    ];
                                    break;
                            }
                        @endphp

                        <div class="text-center mb-3">
                            <span class="badge bg-primary">{{ $typeLabel }} Scale ({{ $scale }})</span>
                        </div>

                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            @foreach ($ratingGroups as $group)
                                @php
                                    $groupValue = implode(',', $group['values']);
                                @endphp
                                <div class="card border-{{ $group['color'] }}" style="min-width: 180px;">
                                    <div class="card-body text-center">
                                        <input type="checkbox" class="form-check-input mb-2"
                                            id="rating_{{ $group['label'] }}" value="{{ $groupValue }}"
                                            wire:click="selectRatingGroup('{{ $groupValue }}', '{{ $group['label'] }}', '{{ $currentQuestion->type }}')"
                                            {{ in_array($group['label'], $selectedRatingGroups ?? []) ? 'checked' : '' }}>
                                        <label for="rating_{{ $group['label'] }}">
                                            <h5 class="text-{{ $group['color'] }}">{{ $group['label'] }}</h5>
                                            <small class="text-muted">Values: {{ $groupValue }}</small>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Add-All Checkbox Section --}}
                        <div class="d-flex justify-content-center mt-4">
                            <div class="card add-all-card" style="max-width: 400px;">
                                <div class="card-body text-center">
                                    <div class="form-check d-inline-block">
                                        <input class="form-check-input add-all-checkbox" type="checkbox"
                                            id="addAllCheckbox_{{ $currentQuestion->id }}"
                                            wire:model.live="addAllChecked" wire:change="toggleAddAll">
                                        <label class="form-check-label fw-bold text-info"
                                            for="addAllCheckbox_{{ $currentQuestion->id }}">
                                            <i class="fas fa-list-check me-2"></i>Add Logic for All Rating Categories
                                        </label>
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            Check this to apply the same logic rule to all rating categories
                                            (Negative, Passive, Positive — depending on scale {{ $scale }}).
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (!empty($currentQuestion) && $currentQuestion->type === 'mcq')
                        <div class="d-flex justify-content-center">
                            <div class="w-100" style="max-width: 500px;">
                                <div class="row g-3">
                                    @if (!empty($options) && count($options))
                                        @foreach ($options as $index => $data)
                                            <div class="col-6">
                                                <div class="form-check p-3 text-center border rounded h-100 option-card
                                {{ in_array($data->id, (array) $selectedOptionId) ? 'bg-primary text-white' : 'bg-light' }}"
                                                    wire:key="option-{{ $currentQuestion->id }}-{{ $data->id }}"
                                                    wire:click="$toggle('selectedOptionId.{{ $data->id }}')"
                                                    style="cursor: pointer;">
                                                    <input class="form-check-input d-none" type="checkbox"
                                                        id="option{{ $currentQuestion->id }}_{{ $index }}"
                                                        name="selectedOption[]" value="{{ $data->id }}"
                                                        {{ in_array($data->id, (array) $selectedOptionId) ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                        for="option{{ $currentQuestion->id }}_{{ $index }}">
                                                        {{ $index + 1 }}. {{ $data->option }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center text-muted">No options available.</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Add-All Checkbox Section --}}
                        <div class="d-flex justify-content-center mt-4">
                            <div class="card add-all-card" style="max-width: 400px;">
                                <div class="card-body text-center">
                                    <div class="form-check d-inline-block">
                                        <input class="form-check-input add-all-checkbox" type="checkbox"
                                            id="addAllCheckbox_{{ $currentQuestion->id }}"
                                            wire:model.live="addAllChecked" wire:change="toggleAddAll">
                                        <label class="form-check-label fw-bold text-info"
                                            for="addAllCheckbox_{{ $currentQuestion->id }}">
                                            <i class="fas fa-list-check me-2"></i>Add Logic for All MCQ Options
                                        </label>
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            Check this to apply the same logic rule to all multiple-choice options.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif


                </div>

                {{-- Unified Logic Question Selection --}}
                @if ($logicQuestion === true || $addAllLogicQuestion === true)
                    <div class="d-flex justify-content-center">
                        <div class="card rounded shadow-sm mb-4 logic-card-enter {{ $addAllLogicQuestion ? 'border-info' : 'border-secondary' }}"
                            style="width: 100%; max-width: 600px;">
                            <div class="card-header {{ $addAllLogicQuestion ? 'bg-info text-white' : 'bg-light' }}">
                                <h6 class="mb-0">
                                    @if ($addAllLogicQuestion)
                                        <i class="fas fa-list-check me-2"></i>Add Logic for All Options
                                    @else
                                        <i class="fas fa-arrow-right me-2"></i>Choose Next Logic Question
                                    @endif
                                </h6>
                            </div>
                            <div class="card-body">
                                @if ($addAllLogicQuestion)
                                    <div class="alert alert-info" role="alert">
                                        <i class="fas fa-info-circle me-2"></i>
                                        @if ($currentQuestion->type === 'nps')
                                            This will create logic rules for <strong>all 3 NPS categories</strong>
                                            (Promoter, Passive, Detractor) to jump to the selected next question.
                                        @else
                                            This will create logic rules for <strong>all {{ count($options ?? []) }}
                                                options</strong>
                                            of the current question to jump to the selected next question.
                                        @endif
                                    </div>
                                @endif

                                <div class="form-group mb-3">
                                    <label for="logic-question-select" class="form-label fw-semibold">
                                        Next Logic Question <span class="text-danger">*</span>
                                    </label>
                                    <select id="logic-question-select" class="form-select"
                                        wire:model="{{ $addAllLogicQuestion ? 'selectedAllLogicQuestion' : 'selectedLogicQuestion' }}">
                                        <option value="">-- Please select a question --</option>
                                        @foreach ($nextQuestionsListing as $q)
                                            <option value="{{ $q->id }}">
                                                {{ $q->question }} ({{ ucfirst($q->type) }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="logic-required-select" class="form-label fw-semibold">
                                        Required <span class="text-danger">*</span>
                                    </label>
                                    <select id="logic-required-select" class="form-select"
                                        wire:model="{{ $addAllLogicQuestion ? 'selectAllRequired' : 'selectRequired' }}">
                                        <option value="">-- Please select --</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    @if ($addAllLogicQuestion)
                                        <button type="button" class="btn btn-secondary btn-sm"
                                            wire:click="resetAddAllState">
                                            <i class="fas fa-times me-1"></i>Cancel
                                        </button>
                                        <button type="button" class="btn btn-info btn-sm"
                                            wire:click="submitAddAllLogic">
                                            <i class="fas fa-check me-1"></i>
                                            @if ($currentQuestion->type === 'nps')
                                                Add Logic for All NPS Categories
                                            @else
                                                Add Logic for All Options
                                            @endif
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-success btn-sm"
                                            wire:click="submitLogic">
                                            <i class="fas fa-check me-1"></i>Submit Logic
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
                    <h3 class="fs-6 fw-bold m-0">Logic Questions Listing</h3>
                </div>

                <div class="tree">
                    <ul>
                        <li>
                            <div class="cardBox mainRoot" onclick="toggleChildren(this)">
                                <figure class="mb-2"><img src="{{ asset('dashboard-img/overall-nps.svg') }}" alt="" width="40"></figure>
                                <strong class="d-block mb-1 fs-5">NPS</strong>
                                <p>Q. On a scale of 0 to 10, how likely are you to recommend Company to other businesses seeking alternative Debt / financial solutions? (10 being Extremely Likely and 0 being Not Likely at all)</p>
                            </div>
                            <ul>
                                <li>
                                    <div class="cardBox" onclick="toggleChildren(this)"><figure class="mt-0 mb-2"><img src="{{ asset('dashboard-img/angry_mini.svg') }}" alt="" width="35"></figure>Detractor(0-6)</div>
                                    <ul>
                                        <li>
                                            <div class="cardBox">Grand Child</div>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <div class="cardBox" onclick="toggleChildren(this)"> <figure class="mt-0 mb-2"><img src="{{ asset('dashboard-img/neutral_mini.svg') }}" alt="" width="35"></figure> Passive(7-8) </div>
                                    <ul>
                                        <li>
                                            <div class="cardBox" onclick="toggleChildren(this)">Grand Child</div>
                                        
                                        <li>
                                            <div class="cardBox">Grand Child</div>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <div class="cardBox" onclick="toggleChildren(this)"><figure class="mt-0 mb-2"><img src="{{ asset('dashboard-img/happy_mini.svg') }}" alt="" width="35"></figure> Promoter(9-10)</div>
                                    <ul>
                                        <li>
                                            <div class="cardBox">
                                                Thankyou
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>

                <div class="px-md-2">
                    <div class="table-responsive tableDivBox h-100">
                        <table class="table bordered-table">
                            <thead>
                                <tr>
                                    <th class="text-center border">S. No.</th>
                                    <th class="text-center border">Question</th>
                                    <th class="text-center border">When select Option</th>
                                    <th class="text-center border">Jump to Next Question</th>
                                    <th class="text-center border">Answer Required</th>
                                    <th class="text-center border">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($questionIndex as $data)
                                    <tr>
                                        <td class="text-center border">{{ $loop->iteration }}</td>
                                        <td class="text-center border">{{ $data->question->question }}</td>
                                        <td class="text-center border">
                                            {{ $data->option->option ?? $data->trigger_option }}
                                        </td>
                                        <td class="text-center border">{{ $data->nextQuestion->question ?? null }}
                                        </td>
                                        <td class="text-center border">
                                            @if ($data->is_required)
                                                <span class="badge bg-success">Yes</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </td>
                                        <td class="text-center border">
                                            <button class="btn btn-danger btn-sm"
                                                wire:click="confirmDelete({{ $data->id }})"
                                                data-bs-toggle="tooltip" title="Delete this logic">
                                                <i class='fa fa-trash'></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No logic rules defined yet</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('create-survey', base64_encode($surveyId)) }}"
                            class="btn btn-secondary btn-sm py-2 px-3">
                            <i class="fas fa-arrow-left me-1"></i> Back to Edit Questions
                        </a>

                        <a href="{{ route('survey-preview', base64_encode($surveyId)) }}"
                            class="btn orangeBtn btn-sm">
                            Go to Preview Survey <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-hidden="true"
                        wire:ignore.self>
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Confirm Deletion</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to delete this Question Logic? This action cannot be
                                    undone.
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-danger"
                                        wire:click="deleteLogic">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        .add-all-card {
            transition: all 0.3s ease;
            border: 2px dashed #17a2b8;
        }

        .add-all-card:hover {
            border-style: solid;
            box-shadow: 0 4px 8px rgba(23, 162, 184, 0.2);
        }

        .add-all-checkbox:checked+label {
            color: #17a2b8 !important;
            font-weight: bold;
        }

        .logic-card-enter {
            animation: slideInDown 0.3s ease-out;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .option-card {
            transition: all 0.2s ease;
        }

        .option-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>

    <script>
        document.addEventListener('livewire:load', function() {
            Livewire.on('showDeleteConfirmation', () => {
                const modal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
                modal.show();
            });

            Livewire.on('hideDeleteConfirmation', () => {
                const modal = bootstrap.Modal.getInstance(document.getElementById(
                    'deleteConfirmationModal'));
                modal.hide();
            });

            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(t => new bootstrap.Tooltip(t));
        });
    </script>
    <script>
        function toggleChildren(el) {
            const ul = el.parentElement.querySelector(':scope > ul');
            if (ul) {
                ul.classList.toggle('hidden');
            }
        }
    </script>
</div>
