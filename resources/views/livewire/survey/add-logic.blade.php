        <div class="container">
            @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])
            <div class="dashboardMain mainSection pb-4">
                @include('layouts.survey-nav-header')
                <div class="row px-md-1">
                    <div class="col-md-12 px-md-2">
                        <div class="cardBox p-4">

                            {{-- Question Selector --}}
                            <div class="row justify-content-between align-items-center mb-4">
                                <div class="col-12 col-md-4 col-lg-4">
                                    <h3 class="fs-6 mb-0 fw-semibold text-capitalize">Add Logic</h3>
                                </div>
                                <div class="col-12 col-md-4 col-lg-6 d-flex align-items-center gap-2">
                                    <label for="question-select" class="form-label text-nowrap mb-0">Select
                                        Question:</label>
                                    <div class="dropdown selectQuestion" id="question-select">
                                        <button class="dropdown-toggle btn btn-light w-100 text-start mb-0"
                                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            {{ $selectedQuestionText ?? 'Select Question' }}
                                        </button>

                                        <ul class="dropdown-menu w-100">
                                            @if (!empty($questions) && $questions->count())
                                                @foreach ($questions as $q)
                                                    <li>
                                                        <button type="button"
                                                            wire:click="loadQuestion({{ $q->id }})">
                                                            {{ $q->question }}
                                                        </button>
                                                    </li>
                                                @endforeach
                                            @else
                                                <li>
                                                    <p class="dropdown-item text-muted">No questions available</p>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>

                                    {{-- <select id="question-select" class="form-select" wire:change="loadQuestion"
                                wire:model="questionId" data-width="100%">
                                @if (!empty($questions) && $questions->count())
                                    @foreach ($questions as $q)
                                        <option value="{{ $q->id }}"
                                            {{ $q->id == $questionId ? 'selected' : '' }}>
                                            {{ $q->question }}
                                        </option>
                                    @endforeach
                                @else
                                    <option disabled>No questions available</option>
                                @endif
                            </select> --}}
                                </div>
                            </div>

                            {{-- Current Question Display --}}
                            @if (!empty($currentQuestion))
                                <div class="text-start mb-4 d-flex align-items-center gap-2">
                                    <span class="badge bg-primary text-white bg-blue fw-medium mb-0">
                                        {{ strtoupper($currentQuestion->type ?? 'QUESTION') }}
                                    </span>
                                    <h3 id="current-question" class="fs-7 fw-medium lh-base mb-0">
                                        {{ $currentQuestion->question ?? 'No question found' }}
                                    </h3>
                                </div>
                            @endif

                            {{-- Options Container --}}
                            <div id="options-container" class="mb-5">

                                {{-- Add-All Checkbox (Radio / NPS) --}}
                                @if (!empty($currentQuestion) && in_array($currentQuestion->type, ['radio', 'nps']))
                                    <div class="d-flex justify-content-center mb-4 pb-3">
                                        <div class="card add-all-card w-100" style="max-width:1000px;">
                                            <div class="card-body text-start">
                                                <div class="form-check d-inline-block">
                                                    <input class="form-check-input add-all-checkbox" type="checkbox"
                                                        wire:key="addAllChecked-{{ microtime(true) . '--' . mt_rand() }}"
                                                        id="addAllCheckbox" wire:model.live="addAllChecked"
                                                        wire:change="toggleAddAll">
                                                    <label class="form-check-label fw-bold " for="addAllCheckbox">
                                                        <i class="fas fa-list-check me-2"></i>
                                                        Add Logic for All Options
                                                        <small class="text-muted mt-1 fw-normal fw-8 d-block">
                                                            @if ($currentQuestion->type === 'radio')
                                                                Apply same logic rule to all options of this question.
                                                            @else
                                                                Apply same logic rule to all NPS categories (Promoter,
                                                                Passive,
                                                                Detractor).
                                                            @endif
                                                        </small>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Radio Options --}}
                                @if (!empty($currentQuestion) && $currentQuestion->type === 'radio')
                                    @php $inputName = 'selectedOption_' . $currentQuestion->id; @endphp
                                    <div class="row justify-content-center">
                                        <div class="col-12 ">
                                            <div class="row g-3">
                                                @forelse ($options as $index => $data)
                                                    <div class="col-6 col-md-4">
                                                        <div class="ps-0 d-block form-check text-center border rounded h-100 option-card
                                    {{ $selectedOptionId == $data->id ? 'bg-blue text-white' : 'bg-light' }}"
                                                            wire:key="addAllChecked-{{ microtime(true) . '--' . mt_rand() }}"
                                                            wire:click="selectOptionAndLoadLogic({{ $data->id }}, '{{ $data->option }}', '{{ $currentQuestion->type }}')"
                                                            style="cursor:pointer;">
                                                            <input class="form-check-input d-none" type="radio"
                                                                id="option{{ $currentQuestion->id }}_{{ $index }}"
                                                                name="{{ $inputName }}" value="{{ $data->id }}"
                                                                {{ $selectedOptionId == $data->id ? 'checked' : '' }}>
                                                            <label class="form-check-label p-3 " style="cursor:pointer;"
                                                                for="option{{ $currentQuestion->id }}_{{ $index }}">
                                                                {{ $index + 1 }}. {{ $data->option }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="text-center text-muted">No options available.</div>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- NPS Options --}}
                                @if (!empty($currentQuestion) && $currentQuestion->type === 'nps')
                                    @php
                                        $npsOptions = [
                                            ['label' => 'Promoter', 'range' => '9-10', 'color' => 'success'],
                                            ['label' => 'Passive', 'range' => '7-8', 'color' => 'warning'],
                                            ['label' => 'Detractor', 'range' => '0-6', 'color' => 'danger'],
                                        ];
                                    @endphp
                                    <div class="row justify-content-center g-3">
                                        @foreach ($npsOptions as $index => $opt)
                                            @php $optionValue = $opt['label'] . '(' . $opt['range'] . ')'; @endphp
                                            <div class="col-12 col-md-4 npsBox3">
                                                <div class="card border-{{ $opt['color'] }} h-100">
                                                    <div class="card-body text-start customRadioGroup">
                                                        <input type="radio" class="form-check-input mb-2 d-none"
                                                            name="nps" id="nps_{{ $index }}"
                                                            value="{{ $optionValue }}"
                                                            wire:click="selectNpsOptionAndLoadLogic('{{ $optionValue }}', 'nps')"
                                                            {{ $selectedOptionText === $optionValue ? 'checked' : '' }}>
                                                        <label for="nps_{{ $index }}">
                                                            <h5 class="fw-bold mb-0 fs-6 text-{{ $opt['color'] }}">
                                                                {{ $opt['label'] }}</h5>
                                                            <small class="text-muted fs-7">{{ $opt['range'] }}</small>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Rating / CSAT / CES --}}
                                @if (!empty($currentQuestion) && in_array($currentQuestion->type, ['csat', 'ces', 'rating']))
                                    @php
                                        $scale = (int) ($currentQuestion->scale ?? 5);
                                        $typeLabel = strtoupper($currentQuestion->type);
                                        $ratingGroups = match ($scale) {
                                            2 => [
                                                ['label' => 'Negative', 'values' => [1], 'color' => 'danger'],
                                                ['label' => 'Positive', 'values' => [2], 'color' => 'success'],
                                            ],
                                            3 => [
                                                ['label' => 'Negative', 'values' => [1], 'color' => 'danger'],
                                                ['label' => 'Neutral', 'values' => [2], 'color' => 'warning'],
                                                ['label' => 'Positive', 'values' => [3], 'color' => 'success'],
                                            ],
                                            5 => [
                                                ['label' => 'Negative', 'values' => [1, 2], 'color' => 'danger'],
                                                ['label' => 'Neutral', 'values' => [3], 'color' => 'warning'],
                                                ['label' => 'Positive', 'values' => [4, 5], 'color' => 'success'],
                                            ],
                                            7 => [
                                                ['label' => 'Negative', 'values' => [1, 2, 3], 'color' => 'danger'],
                                                ['label' => 'Neutral', 'values' => [4], 'color' => 'warning'],
                                                ['label' => 'Positive', 'values' => [5, 6, 7], 'color' => 'success'],
                                            ],
                                            10 => [
                                                [
                                                    'label' => 'Negative',
                                                    'values' => [1, 2, 3, 4, 5, 6],
                                                    'color' => 'danger',
                                                ],
                                                ['label' => 'Neutral', 'values' => [7, 8], 'color' => 'warning'],
                                                ['label' => 'Positive', 'values' => [9, 10], 'color' => 'success'],
                                            ],
                                            default => [
                                                ['label' => 'Negative', 'values' => [1, 2], 'color' => 'danger'],
                                                ['label' => 'Passive', 'values' => [3], 'color' => 'warning'],
                                                ['label' => 'Positive', 'values' => [4, 5], 'color' => 'success'],
                                            ],
                                        };
                                    @endphp

                                    <div class="text-center mb-3">
                                        <span class="badge bg-primary">{{ $typeLabel }} Scale
                                            ({{ $scale }})</span>
                                    </div>

                                    <div class="row justify-content-center g-3">
                                        @foreach ($ratingGroups as $group)
                                            @php $groupValue = implode(',', $group['values']); @endphp
                                            <div class="col-12 col-md-4 npsBox3">
                                                <div class="card border-{{ $group['color'] }}">
                                                    <div class="card-body text-start cstmCheckbox">
                                                        <input type="checkbox" class="form-check-input mb-2 d-none"
                                                            wire:model="selectedRatingGroups"
                                                            wire:key="rating-{{ microtime(true) . '--' . mt_rand() }}"
                                                            id="rating_{{ $group['label'] }}"
                                                            value="{{ $groupValue }}"
                                                            wire:click="selectRatingGroup('{{ $groupValue }}', '{{ $group['label'] }}', '{{ $currentQuestion->type }}')"
                                                            {{ in_array($group['label'], $selectedRatingGroups ?? []) ? 'checked' : '' }}>
                                                        <label for="rating_{{ $group['label'] }}">
                                                            <h5 class="fw-bold mb-0 fs-6 text-{{ $group['color'] }}">
                                                                {{ $group['label'] }}
                                                            </h5>
                                                            <small class="text-muted fs-7">Values:
                                                                {{ $groupValue }}</small>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    {{-- Add-All Checkbox for Ratings --}}
                                    <div class="d-flex justify-content-center mt-4">
                                        <div class="card add-all-card w-100" style="max-width: 1000px;">
                                            <div class="card-body text-start">
                                                <div class="form-check d-inline-block">
                                                    <input class="form-check-input add-all-checkbox" type="checkbox"
                                                        wire:key="addAllChecked-{{ microtime(true) . '--' . mt_rand() }}"
                                                        id="addAllCheckbox_{{ $currentQuestion->id }}"
                                                        wire:model.defer="addAllChecked" wire:change="toggleAddAll">
                                                    <label class="form-check-label fw-bold text-info"
                                                        for="addAllCheckbox_{{ $currentQuestion->id }}">
                                                        <i class="fas fa-list-check me-2"></i>
                                                        Add Logic for All Rating Categories
                                                        <small class="text-muted mt-1 fw-normal fw-8 d-block">
                                                            Apply same logic rule to all rating categories
                                                            (Negative, Neutral, Positive — scale {{ $scale }}).
                                                        </small>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- MCQ Options --}}
                                @if (!empty($currentQuestion) && $currentQuestion->type === 'mcq')
                                    <div class="row justify-content-center">
                                        <div class="col-12 col-lg-8">
                                            <div class="row g-3">
                                                @forelse ($options as $index => $data)
                                                    <div class="col-6 col-md-4 npsBox3">
                                                        <div class="customRadioGroup form-check p-3 text-center border rounded h-100 option-card
                                    {{ in_array($data->id, (array) $selectedOptionId) ? '' : '' }}"
                                                            wire:key="option-{{ $currentQuestion->id }}-{{ $data->id }}"
                                                            wire:click="$toggle('selectedOptionId.{{ $data->id }}')"
                                                            style="cursor:pointer;">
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
                                                @empty
                                                    <div class="text-center text-muted">No options available.</div>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Add-All Checkbox for MCQ --}}
                                    <div class="d-flex justify-content-center mt-4">
                                        <div class="card add-all-card w-100" style="max-width: 600px;">
                                            <div class="card-body text-center">
                                                <div class="form-check d-inline-block">
                                                    <input class="form-check-input add-all-checkbox" type="checkbox"
                                                        id="addAllCheckbox_{{ $currentQuestion->id }}"
                                                        wire:model.live="addAllChecked" wire:change="toggleAddAll">
                                                    <label class="form-check-label fw-bold text-info"
                                                        for="addAllCheckbox_{{ $currentQuestion->id }}">
                                                        <i class="fas fa-list-check me-2"></i>
                                                        Add Logic for All MCQ Options
                                                    </label>
                                                </div>
                                                <div class="mt-2">
                                                    <small class="text-muted">
                                                        Apply the same logic rule to all multiple-choice options.
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- terminate Section --}}

                            @if ($logicTerminateQuestion || $terminateSurvey)
                                <div class="row justify-content-center">
                                    <div class="col-12 col-lg-12">
                                        <div
                                            class="bg-seondary surveyForm rounded  mb-4 p-3 logic-card-enter
                                            {{ $terminateSurvey ? 'border-info' : 'border-secondary' }}">

                                            <div class="card-header mb-3">
                                                <h6 class="mb-0 fw-semibold fs-7">
                                                    <i class="fas fa-ban me-2"></i> Terminate Survey
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="alert alert-warning fs-8 py-2">
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    If this option is selected, the survey will stop immediately.
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Terminate Survey</label>
                                                    <div class="d-flex gap-4">
                                                        <select id="terminate-select"
                                                            wire:key="logic-select-{{ microtime(true) . '--' . mt_rand() }}"
                                                            class="form-select" wire:model="terminate"
                                                            wire:change="disableSkip">
                                                            <option value="off">Off</option>
                                                            <option value="on">On</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-end gap-2">

                                                    <button type="button" class="btn orangeBtn btn-sm px-4"
                                                        wire:click="saveTerminateLogic">
                                                        Save
                                                    </button>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endif
                            {{-- Logic Section --}}
                            @if (($logicQuestion || $addAllLogicQuestion) && $closeSkip)
                                <div class="row justify-content-center">
                                    <div class="col-12 col-lg-12">
                                        <div
                                            class="bg-seondary surveyForm rounded  mb-4 p-3 logic-card-enter
                                            {{ $addAllLogicQuestion ? 'border-info' : 'border-secondary' }}">
                                            <div class="card-header mb-3 {{ $addAllLogicQuestion ? '' : '' }}">
                                                <h6 class="mb-0 fw-semibold fs-7">
                                                    @if ($addAllLogicQuestion)
                                                        <i class="fas fa-list-check me-2"></i> Add Logic for All
                                                        Options
                                                    @else
                                                        <i class="fas fa-arrow-right me-2"></i> Choose Next Logic
                                                        Question
                                                    @endif
                                                </h6>
                                            </div>
                                            <div class="card-body">

                                                {{-- Info Message --}}
                                                @if ($addAllLogicQuestion)
                                                    <div class="alert alert-warning fs-8 py-2" role="alert">
                                                        <i class="fas fa-info-circle me-2"></i>
                                                        @if ($currentQuestion->type === 'nps')
                                                            This will create logic rules for <strong>all 3 NPS
                                                                categories</strong>
                                                            (Promoter, Passive, Detractor).
                                                        @else
                                                            This will create logic rules for <strong>all
                                                                {{ count($options ?? []) }} options</strong>
                                                            of this question.
                                                        @endif
                                                    </div>
                                                @endif
                                                <div class="row">
                                                    {{-- Logic Question Select --}}
                                                    <div class="col-md-6 mb-3">
                                                        <label for="logic-question-select" class="form-label">
                                                            Next Logic Question <span class="text-danger">*</span>
                                                        </label>
                                                        <select id="logic-question-select" class="form-select"
                                                            wire:model="{{ $addAllLogicQuestion ? 'selectedAllLogicQuestion' : 'selectedLogicQuestion' }}">
                                                            <option value="">-- Please select a question --
                                                            </option>
                                                            @foreach ($nextQuestionsListing as $q)
                                                                <option value="{{ $q->id }}">
                                                                    {{ $q->question }} ({{ ucfirst($q->type) }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    {{-- Required Select --}}
                                                    <div class="col-md-6 mb-3">
                                                        <label for="logic-required-select" class="form-label">
                                                            Required <span class="text-danger">*</span>
                                                        </label>
                                                        <select id="logic-required-select" class="form-select"
                                                            wire:model="{{ $addAllLogicQuestion ? 'selectAllRequired' : 'selectRequired' }}">
                                                            <option value="">-- Please select --</option>
                                                            <option value="1">Yes</option>
                                                            <option value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-end gap-2">
                                                @if (!$addAllLogicQuestion)
                                                    <button type="button" class="btn orangeBtn btn-sm px-4"
                                                        wire:click="submitLogic">
                                                        Save
                                                    </button>
                                                @else
                                                    <button type="button" class="btn orangeBtn btn-sm px-4"
                                                        wire:click="submitAddAllLogic">
                                                        Save
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
                                <h3 class="fs-6 fw-bold m-0">Logic Questions Listing</h3>
                            </div> --}}

                            {{-- <div class="tree mt-4">
                                <ul class="p-0">
                                    @php
                                        $questionIndex = collect($questionIndex);

                                        $allNextIds = $questionIndex->pluck('next_question_id')->filter()->unique();

                                        $rootQuestions = $questionIndex->whereNotIn('question_id', $allNextIds);

                                    @endphp

                                    @foreach ($rootQuestions->groupBy('question_id') as $questionId => $logics)
                                        <li class="list-unstyled mb-3">
                                            <div class="cardBox mainRoot p-3" onclick="toggleChildren(this)">
                                                <figure class="mb-3">
                                                    <img src="{{ asset(path: 'dashboard-img/overall-nps.svg') }}"
                                                        alt="" width="40">
                                                </figure>
                                                <h6 class="fw-semibold fs-7 mb-1">
                                                    {{ $logics->first()->question->question }}</h6>
                                                I <small class="text-muted">Click to expand options</small>
                                            </div>

                                            @include('layouts.logic-tree', [
                                                'logics' => $logics,
                                                'questionIndex' => $questionIndex,
                                            ])
                                        </li>
                                    @endforeach
                                </ul>
                            </div> --}}
                            <div class="card">
                                <div class="card-header fw-bold">
                                    Logic Questions Listing
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 25%">Question</th>
                                                <th style="width: 25%">Condition (When)</th>
                                                <th style="width: 30%">Next Question</th>
                                                <th style="width: 10%">Type</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($questionIndex as $logic)
                                                <tr>
                                                    <td>
                                                        {{ $logic->question->question }}
                                                    </td>

                                                    <td>
                                                        <span class="badge bg-info">
                                                            {{ optional($logic->option)->option ?? $logic->trigger_option }}
                                                        </span>
                                                    </td>

                                                    <td>
                                                        {{ optional($logic->nextQuestion)->question ?? 'End Survey' }}
                                                    </td>

                                                    <td>
                                                        @if ($logic->is_required)
                                                            <span class="badge bg-success">Required</span>
                                                        @else
                                                            <span class="badge bg-secondary">Optional</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <style>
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
