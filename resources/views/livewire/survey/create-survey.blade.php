<div class="container">
    @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])

    <style>
        :root {
            --font-color: {!! $fontColor !!};
            --font-family: {!! $font !!}, sans-serif;
            --button-color: {!! $buttonColor !!};
        }

        .question-title {
            color: var(--font-color) !important;
            font-family: var(--font-family) !important;
        }

        .question-description {
            color: var(--font-color) !important;
            font-family: var(--font-family) !important;
        }

        /* .save-button {
            background-color: var(--button-color) !important;
        } */

        .error-message {
            color: #e53e3e;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Drag and Drop Styles */
        .sortable-ghost {
            opacity: 0.4;
            background: #c8ebfb;
        }

        .sortable-chosen {
            background: #f0f9ff;
            transform: rotate(2deg);
        }

        .sortable-drag {
            background: #e3f2fd;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .drag-handle {
            cursor: grab;
            color: #9ca3af;
            /* subtle gray */
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            border-radius: 6px;
            transition: all 0.2s ease-in-out;
        }

        .drag-handle:hover {
            color: #374151;
            /* darker on hover */
            background-color: #f3f4f6;
            /* light hover background */
            transform: scale(1.1);
        }

        .drag-handle:active {
            cursor: grabbing;
            color: #111827;
        }

        h5.d-flex {
            margin-bottom: 0.75rem;
        }

        .dragging {
            cursor: grabbing !important;
        }
    </style>
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        <div class="cardBox d-flex align-items-center justify-content-between py-2 pe-2 mb-3">
            <h3 class="fs-7 fw-semibold mb-0 d-flex align-items-center gap-2">
                <a href="{{ route('surveyList') }}" class="backIconDiv">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>

                @if ($editing)
                    <input type="text" wire:model.lazy="surveyName" wire:blur="saveName"
                        class="form-control p-0 border-0 shadow-none" autofocus>
                @else
                    <span wire:click="$set('editing', true)" style="cursor:pointer;">Survey-
                        {{ $surveyName }}
                    </span>
                @endif
            </h3>
            <div class="d-flex align-items-center surveyChangeTb {{ $togglePreview ? 'right' : 'left' }}">
                <button wire:click="$set('togglePreview', false)" class="btn {{ $togglePreview ? '' : 'active' }}">
                    <i class="fa-regular fa-file-lines me-1"></i> Survey
                </button>

                <button wire:click="previewSurvey" class="btn {{ $togglePreview ? 'active' : '' }}">
                    <i class="fa-solid fa-eye me-1"></i> Survey Preview
                </button>
            </div>
        </div>

        @if ($togglePreview == false)

            <form wire:submit.prevent="saveSurvey" class="space-y-4 text-black surveyForm">
                <div id="question-list" class="space-y-4">
                    @if (!empty($questions))
                        @foreach ($questions as $index => $question)
                            @php
                                $qId = $question['id'] ?? 'new-' . $index;
                            @endphp
                            <div class="cardBox position-relative  mb-3"
                                wire:key="question-{{ $qId }}-{{ $index }}"
                                data-id="{{ $qId }}">

                                <!-- Drag Handle -->
                                <input name="page_number" type="hidden" value={{ $question['page_number'] ?? null }}>
                                <input name="survey_page_id" type="hidden"
                                    value={{ $question['survey_page_id'] ?? null }}>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5
                                        class="mb-0 fs-6 fw-semibold text-capitalize d-flex justify-content-between align-items-center">
                                        <span>
                                            {{ ucfirst($question['type']) }} Question
                                            <small class="text-muted ms-2">#{{ $index + 1 }}</small>
                                        </span>

                                        <div class="drag-handle" title="Drag to reorder">
                                            <i class="fas fa-grip-vertical"></i>
                                        </div>
                                    </h5>
                                    <div class="d-flex align-items-center gap-2">
                                        <button class="mt-0 btn btn-sm bg-light" title="Question Up"><i
                                                class="bi bi-chevron-up"></i></button>
                                        <button class="mt-0 btn btn-sm bg-light" title="Question Down"><i
                                                class="bi bi-chevron-down"></i></button>
                                        <button type="button" class="mt-0 btn btn-sm bg-light text-danger"
                                            wire:click="removeQuestion({{ $index }}, {{ $question['id'] }})"
                                            title="Remove {{ Str::title($question['type']) }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>

                                <textarea class="form-control mb-3 @error('questions.' . $index . '.question_text') is-invalid @enderror"
                                    wire:model="questions.{{ $index }}.question_text" placeholder="Enter your question here..."></textarea>
                                @error('questions.' . $index . '.question_text')
                                    <div class="error-message mb-3">{{ $message }}</div>
                                @enderror

                                @if ($question['type'] === 'nps')
                                    <div class="row mb-3">
                                        <div class="col-md-5">
                                            <div class="bg-white d-flex align-items-center rounded gap-2">
                                                <label class="form-label mb-0 text-nowrap">
                                                    <i class="fas fa-sliders-h me-1"></i> Rating Scale
                                                </label>
                                                <select
                                                    wire:change="updateNPSScale({{ $index }}, $event.target.value)"
                                                    class=" mb-0 fs-8 ps-2 fw-medium">
                                                    <option value="1"
                                                        {{ $question['rating_scale'] == 1 ? 'selected' : '' }}>Standard
                                                        (0-10)
                                                    </option>
                                                    {{-- <option value="2"
                                                        {{ $question['rating_scale'] == 2 ? 'selected' : '' }}>
                                                        😊 Smiley (0-10)
                                                    </option> --}}
                                                    <option value="3"
                                                        {{ $question['rating_scale'] == 3 ? 'selected' : '' }}>Emoji
                                                        (0-10)
                                                    </option>
                                                    <option value="4"
                                                        {{ $question['rating_scale'] == 4 ? 'selected' : '' }}>Nps
                                                        Meter (0-10)
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-5 mt-3 mt-md-0 d-flex align-items-center gap-2">
                                            <label class="form-label mb-0 text-nowrap">
                                                <i class="fas fa-random me-1"></i> Reverse Rating
                                            </label>
                                            <div class="d-flex align-items-center"
                                                wire:key="flipCheck-{{ $index }}">
                                                <input class="form-check-input d-none" type="checkbox"
                                                    id="flipCheck{{ $index }}"
                                                    wire:change="updateNPSReverseRating({{ $index }}, $event.target.checked)"
                                                    {{ $question['rating_design'] ?? false ? 'checked' : '' }}>
                                                <label for="flipCheck{{ $index }}" class="toggleSwitch"></label>
                                                <span class="ms-2 small text-muted">Flip score order</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="">

                                        @livewire(
                                            'survey.nps-question',
                                            [
                                                'ratingScale' => $question['rating_scale'],
                                                'reverseRating' => $question['rating_design'] ?? false,
                                                'index' => $index,
                                            ],
                                            key('nps-' . $index)
                                        )


                                    </div>
                                @elseif (in_array($question['type'], ['csat', 'ces']))
                                    <div class="">
                                        <div class="row mb-3">
                                            {{-- Rating Scale --}}
                                            <div class="col-md-6">
                                                <div class="bg-white d-flex align-items-center rounded gap-2">
                                                    <label class="form-label mb-0 text-nowrap">
                                                        <i class="fas fa-sliders-h me-1"></i>
                                                        {{ strtoupper($question['type']) }} Scale
                                                    </label>

                                                    <select
                                                        wire:change="updateRatingSettings({{ $index }}, 'scale', $event.target.value)"
                                                        class="mb-0 fs-8 ps-2 fw-medium">
                                                        @if ($question['type'] === 'csat')
                                                            <option value="5"
                                                                {{ $question['rating_scale'] == 5 ? 'selected' : '' }}>
                                                                1–5 Star Rating
                                                            </option>
                                                            <option value="3"
                                                                {{ $question['rating_scale'] == 3 ? 'selected' : '' }}>
                                                                1–3 Satisfaction Scale
                                                            </option>
                                                            <option value="2"
                                                                {{ $question['rating_scale'] == 2 ? 'selected' : '' }}>
                                                                Likert Scale (Disagree → Agree)
                                                            </option>
                                                        @elseif ($question['type'] === 'ces')
                                                            <option value="7"
                                                                {{ $question['rating_scale'] == 7 ? 'selected' : '' }}>
                                                                1–7 Effort Scale (Difficult → Easy)
                                                            </option>
                                                            <option value="5"
                                                                {{ $question['rating_scale'] == 5 ? 'selected' : '' }}>
                                                                1–5 Effort Scale
                                                            </option>
                                                            <option value="3"
                                                                {{ $question['rating_scale'] == 3 ? 'selected' : '' }}>
                                                                Simplified 1–3 Effort
                                                            </option>
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>

                                            {{-- Rating Design --}}
                                            <div class="col-md-6 mt-3 mt-md-0">
                                                <div class="bg-white d-flex align-items-center rounded gap-2">
                                                    <label class="form-label mb-0 text-nowrap">
                                                        <i class="fas fa-paint-brush me-1"></i> Display Style
                                                    </label>
                                                    <select
                                                        wire:change="updateRatingSettings({{ $index }}, 'design', $event.target.value)"
                                                        class="mb-0 fs-8 ps-2 fw-medium">
                                                        <option value="stars"
                                                            {{ ($question['rating_design'] ?? '') == 'stars' ? 'selected' : '' }}>
                                                            Stars
                                                        </option>
                                                        <option value="buttons"
                                                            {{ ($question['rating_design'] ?? '') == 'buttons' ? 'selected' : '' }}>
                                                            Buttons
                                                        </option>
                                                        <option value="emoji"
                                                            {{ ($question['rating_design'] ?? '') == 'emoji' ? 'selected' : '' }}>
                                                            Emoji
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>


                                        {{-- 🔹 Live Preview Section --}}
                                        <div class="bg-light p-3 border rounded ">
                                            @php
                                                $scale = (int) ($question['rating_scale'] ?? 5);
                                                $design = $question['rating_design'] ?? 'stars';
                                            @endphp

                                            <div class="star-rating justify-content-center mt-2">
                                                @if ($design === 'stars')
                                                    @for ($i = 1; $i <= $scale; $i++)
                                                        <span
                                                            wire:click="setRating({{ $i }},{{ $index }})"
                                                            class="fs-4 text-warning">
                                                            {!! $question['score'] >= $i ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>' !!}
                                                        </span>
                                                    @endfor
                                                @elseif ($design === 'buttons')
                                                    <div class="d-flex gap-2 flex-wrap justify-content-center mt-2">
                                                        @for ($i = 1; $i <= $scale; $i++)
                                                            @php
                                                                $color = '#e5e7eb';
                                                                $label = $i;

                                                                if ($scale == 5) {
                                                                    if ($i <= 2) {
                                                                        $color = '#ef4444';
                                                                    } elseif ($i == 3) {
                                                                        $color = '#facc15';
                                                                    } else {
                                                                        $color = '#22c55e';
                                                                    }
                                                                } elseif ($scale == 7) {
                                                                    if ($i <= 2) {
                                                                        $color = '#ef4444';
                                                                    } elseif ($i <= 5) {
                                                                        $color = '#facc15';
                                                                    } else {
                                                                        $color = '#22c55e';
                                                                    }
                                                                } elseif ($scale == 3) {
                                                                    if ($i == 1) {
                                                                        $color = '#ef4444';
                                                                    } elseif ($i == 2) {
                                                                        $color = '#facc15';
                                                                    } else {
                                                                        $color = '#22c55e';
                                                                    }
                                                                } elseif ($scale == 2) {
                                                                    $label = $i == 1 ? 'Disagree' : 'Agree';
                                                                    $color = $i == 1 ? '#ef4444' : '#22c55e';
                                                                }

                                                                $isSelected =
                                                                    isset($selectedScore) && $selectedScore == $i;
                                                                $selectedStyle = $isSelected
                                                                    ? 'box-shadow:0 0 10px rgba(0,0,0,0.3); transform:scale(1.1);'
                                                                    : '';
                                                            @endphp

                                                            <button type="button"
                                                                wire:click="selectRating({{ $i }})"
                                                                style="padding:0.5rem 1rem;border-radius:0.5rem;
                                                                   transition:all 0.2s ease;background: {{ $color }};
                                                                   color:white;border:none;cursor:pointer;{{ $selectedStyle }}"
                                                                onmouseover="this.style.opacity='0.8';"
                                                                onmouseout="this.style.opacity='1';">
                                                                {{ $label }}
                                                            </button>
                                                        @endfor
                                                    </div>
                                                @elseif ($design === 'emoji')
                                                    @php
                                                        $emojiSets = [
                                                            3 => [
                                                                ['img' => 'terrible-img6.svg', 'label' => 'Bad'],
                                                                ['img' => 'okay-img6.svg', 'label' => 'Okay'],
                                                                ['img' => 'great-img6.svg', 'label' => 'Great'],
                                                            ],
                                                            5 => [
                                                                // NEW UPDATE
                                                                // OLD labels brfore 27 april 2026
                                                                // ['img' => 'terrible-img6.svg', 'label' => 'Terrible'],
                                                                // ['img' => 'bad-img6.svg', 'label' => 'Bad'],
                                                                // ['img' => 'okay-img6.svg', 'label' => 'Okay'],
                                                                // ['img' => 'good-img6.svg', 'label' => 'Good'],
                                                                // ['img' => 'great-img6.svg', 'label' => 'Great'],

                                                                // New labels after 27 april 2026
                                                                ['img' => 'terrible-img6.svg', 'label' => 'Very Dissatisfied'],
                                                                ['img' => 'bad-img6.svg', 'label' => 'Dissatisfied'],
                                                                ['img' => 'okay-img6.svg', 'label' => 'Neutral'],
                                                                ['img' => 'good-img6.svg', 'label' => 'Satisfied'],
                                                                ['img' => 'great-img6.svg', 'label' => 'Very Satisfied'],

                                                            ],
                                                            7 => [
                                                                ['img' => 'terrible-img6.svg', 'label' => 'Worst'],
                                                                ['img' => 'terrible-img6.svg', 'label' => 'Terrible'],
                                                                ['img' => 'bad-img6.svg', 'label' => 'Bad'],
                                                                ['img' => 'okay-img6.svg', 'label' => 'Okay'],
                                                                ['img' => 'good-img6.svg', 'label' => 'Good'],
                                                                ['img' => 'great-img6.svg', 'label' => 'Great'],
                                                                ['img' => 'great-img6.svg', 'label' => 'Excellent'],
                                                            ],
                                                        ];

                                                        $selectedSet = $emojiSets[$scale] ?? $emojiSets[5];
                                                        $selectedClass = is_array($selectedSet)
                                                            ? count($selectedSet)
                                                            : 1;

                                                    @endphp

                                                    <div class="nps5Rating4 nps{{ $selectedClass }}Rating4 ">
                                                        <div class="survey_Content">
                                                            <ul class="ratingList">
                                                                @foreach ($selectedSet as $key => $emoji)
                                                                    <li class="countNumber">
                                                                        <input type="radio" name="count4"
                                                                            id="count4-{{ $key }}">
                                                                        <label for="count4-{{ $key }}">
                                                                            <img src="{{ asset('survey-images/' . $emoji['img']) }}"
                                                                                alt="" width="45">
                                                                            <div class="number">
                                                                                <h6>{{ $emoji['label'] }}</h6>
                                                                            </div>
                                                                        </label>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                            <div class="bottomBar">
                                                                @for ($i = 1; $i <= count($selectedSet); $i++)
                                                                    <span> </span>
                                                                @endfor
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @elseif (in_array($question['type'], ['mcq', 'radio']))
                                    <div class="row g-3">
                                        @foreach ($question['options'] as $optionIndex => $option)
                                            <div class="col-md-4"
                                                wire:key="option-{{ $question['id'] ?? $index }}-{{ $optionIndex }}">
                                                <div class="card position-relative  border-0">
                                                    <!-- Option Drag Handle -->
                                                    {{-- <div class="option-drag-handle position-absolute top-2 left-2 p-1 rounded text-muted"
                                                        title="Drag to reorder options">
                                                        <i class="fas fa-grip-vertical fa-xs"></i>
                                                    </div> --}}
                                                    <div class="card-body p-2">
                                                        <div
                                                            class="d-flex align-items-center justify-content-between gap-2 mb-2 optionDiv">
                                                            <label class="form-label mb-0">Option
                                                                {{ $optionIndex + 1 }}</label>
                                                            @if ($optionIndex > 1)
                                                                <button type="button"
                                                                    class="btn mt-0 btn btn-sm bg-light text-danger"
                                                                    wire:click="removeOption({{ $index }}, {{ $optionIndex }})"
                                                                    title="Remove Option">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                        <input type="text"
                                                            class="form-control @error('questions.' . $index . '.options.' . $optionIndex . '.text') is-invalid @enderror"
                                                            wire:model="questions.{{ $index }}.options.{{ $optionIndex }}.text"
                                                            placeholder="Enter option text">
                                                        @error('questions.' . $index . '.options.' . $optionIndex .
                                                            '.text')
                                                            <div class="error-message mb-3">{{ $message }}</div>
                                                        @enderror
                                                        <div class="optionImageUpload">
                                                            <input type="hidden"
                                                                wire:model="questions.{{ $index }}.options.{{ $optionIndex }}.id">
                                                            <input id="optionUploadCstm" type="file"
                                                                wire:model="questions.{{ $index }}.options.{{ $optionIndex }}.image"
                                                                class="d-none form-control @error('questions.' . $index . '.options.' . $optionIndex . '.image') is-invalid @enderror">
                                                            <label for="optionUploadCstm" class="fileUploadCstm">

                                                                <span><i class="fa-solid fa-cloud-arrow-up"></i>
                                                                    Browse
                                                                    Files to
                                                                    upload</span>
                                                            </label>

                                                            @if (!empty($option['image']))
                                                                <div class="text-center">
                                                                    <img src="{{ is_object($option['image'])
                                                                        ? $option['image']->temporaryUrl()
                                                                        : (Str::startsWith($option['image'], 'http')
                                                                            ? $option['image']
                                                                            : asset('storage/' . $option['image'])) }}"
                                                                        class="img-fluid rounded border"
                                                                        style="width:100px;max-height: 100px; object-fit: cover;"
                                                                        alt="Option Image">
                                                                </div>
                                                            @endif
                                                        </div>
                                                        @error('questions.' . $index . '.options.' . $optionIndex .
                                                            '.image')
                                                            <div class="error-message mb-3">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('questions.' . $index . '.options')
                                        <div class="error-message mb-3 mt-2">{{ $message }}</div>
                                    @enderror
                                    <div class="text-center mt-3">
                                        <button type="button" class="btn btn-success btn-sm"
                                            wire:click="addOption({{ $index }})">
                                            <i class="fas fa-plus me-1"></i> Add Option
                                        </button>
                                    </div>
                                @elseif ($question['type'] === 'rating')
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="bg-white d-flex align-items-center rounded gap-2">
                                                <label class="form-label  mb-0 text-nowrap">
                                                    <i class="fas fa-sliders-h me-1 text-primary"></i> Select Scale
                                                </label>
                                                <select class="mb-0 fs-8 ps-2 fw-medium"
                                                    wire:change="updateRatingScale({{ $index }}, $event.target.value)">
                                                    <option value="5"
                                                        {{ $question['rating_scale'] == 5 ? 'selected' : '' }}>
                                                        1 - 5
                                                    </option>
                                                    <option value="10"
                                                        {{ $question['rating_scale'] == 10 ? 'selected' : '' }}>1 -
                                                        10
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <div class="bg-white d-flex align-items-center  rounded gap-2">
                                                <label class="form-label  mb-0 text-nowrap">
                                                    <i class="fas fa-paint-brush me-1 text-info"></i> Select Design
                                                </label>
                                                <select class="mb-0 fs-8 ps-2 fw-medium"
                                                    wire:change="updateRatingDesign({{ $index }}, $event.target.value)">
                                                    <option value="buttons"
                                                        {{ $question['rating_design'] == 'buttons' ? 'selected' : '' }}>
                                                        Buttons
                                                    </option>
                                                    <option value="slider"
                                                        {{ $question['rating_design'] == 'slider' ? 'selected' : '' }}>
                                                        Slider
                                                    </option>
                                                    <option value="stars"
                                                        {{ $question['rating_design'] == 'stars' ? 'selected' : '' }}>
                                                        Stars
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-light p-4 border rounded">
                                        @livewire(
                                            'survey.rating-scale-component',
                                            [
                                                'ratingScale' => $question['rating_scale'],
                                                'ratingDesign' => $question['rating_design'],
                                                'index' => $index,
                                            ],
                                            key('rating-scale-' . $index)
                                        )
                                    </div>
                                @elseif ($question['type'] === 'matrix')
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center justify-content-end mb-3 gap-3">
                                            <!-- Rows -->
                                            <div class="bg-white d-flex align-items-center p-1 px-2 rounded gap-3">
                                                <label class="mb-0 fs-8 fw-medium">Number of statements</label>
                                                <div class="countNumber">
                                                    <button type="button"
                                                        wire:click="removeLastMatrixRow({{ $index }})"
                                                        class="numMinus">
                                                        <i class="fa-solid fa-minus"></i>
                                                    </button>
                                                    <input type="text" class="form-control"
                                                        value="{{ count($question['rows']) }}" readonly>
                                                    <button type="button"
                                                        wire:click="addMatrixRow({{ $index }})"
                                                        class="numAdd">
                                                        <i class="fa-solid fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Columns -->
                                            <div class="bg-white d-flex align-items-center p-1 px-2 rounded gap-3">
                                                <label class="mb-0 fs-8 fw-medium">Number of scale points</label>
                                                <div class="countNumber">
                                                    <button type="button"
                                                        wire:click="removeLastMatrixColumn({{ $index }})"
                                                        class="numMinus">
                                                        <i class="fa-solid fa-minus"></i>
                                                    </button>
                                                    <input type="text" class="form-control"
                                                        value="{{ count($question['columns']) }}" readonly>
                                                    <button type="button"
                                                        wire:click="addMatrixColumn({{ $index }})"
                                                        class="numAdd">
                                                        <i class="fa-solid fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Live Preview -->
                                        <div class="bg-white rounded-2 overflow-hidden">
                                            <div class="table-responsive matrixTable">
                                                <table class="table mb-0 align-middle">
                                                    <thead>
                                                        <tr>
                                                            <th class="border-end"></th>
                                                            @foreach ($question['columns'] as $colIndex => $col)
                                                                <th>
                                                                    <input type="text"
                                                                        wire:model.lazy="questions.{{ $index }}.columns.{{ $colIndex }}.text"
                                                                        class="form-control"
                                                                        placeholder="Scale Point {{ $loop->iteration }}">
                                                                </th>
                                                            @endforeach
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($question['rows'] as $rowIndex => $row)
                                                            <tr>
                                                                <td class="border-end">
                                                                    <input type="text"
                                                                        wire:model.lazy="questions.{{ $index }}.rows.{{ $rowIndex }}.text"
                                                                        class="form-control"
                                                                        placeholder="Statement {{ $loop->iteration }}">
                                                                </td>
                                                                @foreach ($question['columns'] as $colIndex => $col)
                                                                    <td>
                                                                        <input type="radio"
                                                                            name="matrix_{{ $index }}_{{ $rowIndex }}">
                                                                    </td>
                                                                @endforeach
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($question['type'] === 'input')
                                    <div>
                                        <input type="text" class="w-full p-2 border rounded mt-2 form-control"
                                            wire:model="questions.{{ $index }}.input"
                                            placeholder="Enter Input">
                                    </div>
                                @elseif ($question['type'] === 'file')
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card position-relative  border-0 p-2">
                                                <input type="file" id="fileUploadCstm" class="d-none">
                                                <label for="fileUploadCstm" class="fileUploadCstm w-100">

                                                    <span><i class="fa-solid fa-cloud-arrow-up"></i> Browse Files to
                                                        upload</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($question['type'] === 'text')
                                    <div>
                                        <textarea class="w-full p-2 border rounded mt-2  form-control bg-secondary-subtle"
                                            wire:model="questions.{{ $index }}.text" placeholder="Enter Text Here .........."></textarea>
                                    </div>
                                @elseif ($question['type'] === 'datetime')
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="bg-white d-flex align-items-center rounded gap-2">
                                                <label class="form-label mb-0 text-nowrap">Select Date &
                                                    Time</label>
                                                <select wire:model.live="dateTimeType"
                                                    class="mb-0 fs-8 ps-2 fw-medium">
                                                    <option value="datetime">Date & Time</option>
                                                    <option value="date">Date</option>
                                                    <option value="time">Time</option>
                                                </select>
                                            </div>
                                        </div>

                                        @if ($dateTimeType === 'time')
                                            <div class="col-md-4">
                                                <div class="bg-white d-flex align-items-center rounded gap-2">
                                                    <label class="form-label mb-0 text-nowrap">Time</label>
                                                    <select wire:model.live="timeFormat"
                                                        class="mb-0 fs-8 ps-2 fw-medium">
                                                        <option value="24">24 Hours</option>
                                                        <option value="12">12 Hours</option>
                                                    </select>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Simple Preview -->
                                    <div class="mt-3">
                                        @if ($dateTimeType === 'datetime')
                                            <input type="datetime-local" class="form-control w-auto">
                                        @elseif($dateTimeType === 'date')
                                            <input type="date" class="form-control w-auto">
                                        @elseif($dateTimeType === 'time')
                                            <input type="time" class="form-control w-auto">
                                        @endif
                                    </div>
                                @endif
                                @php
                                    $questionTypes = [
                                        [
                                            'type' => 'nps',
                                            'icon' => 'fas fa-chart-line',
                                            'label' => 'NPS',
                                            'class' => 'bg-primary',
                                        ],
                                        [
                                            'type' => 'csat',
                                            'icon' => 'fas fa-smile',
                                            'label' => 'CSAT',
                                            'class' => 'bg-warning',
                                        ],
                                        [
                                            'type' => 'ces',
                                            'icon' => 'fas fa-tachometer-alt',
                                            'label' => 'CES',
                                            'class' => 'bg-info',
                                        ],
                                        [
                                            'type' => 'mcq',
                                            'icon' => 'fas fa-list-ul',
                                            'label' => 'MCQ',
                                            'class' => 'bg-success',
                                        ],
                                        [
                                            'type' => 'radio',
                                            'icon' => 'fa-solid fa-square-check',
                                            'label' => 'Checkbox',
                                            'class' => 'bg-danger',
                                        ],
                                        [
                                            'type' => 'text',
                                            'icon' => 'fas fa-align-left',
                                            'label' => 'Text',
                                            'class' => 'bg-warning',
                                        ],
                                        [
                                            'type' => 'rating',
                                            'icon' => 'fas fa-star',
                                            'label' => 'Rating',
                                            'class' => 'bg-primary',
                                        ],
                                        [
                                            'type' => 'matrix',
                                            'icon' => 'fas fa-th',
                                            'label' => 'Matrix',
                                            'class' => 'bg-info',
                                        ],
                                        [
                                            'type' => 'file',
                                            'icon' => 'fas fa-upload',
                                            'label' => 'Upload',
                                            'class' => 'bg-danger',
                                        ],
                                        [
                                            'type' => 'datetime',
                                            'icon' => 'fas fa-calendar-alt',
                                            'label' => 'Date/Time',
                                            'class' => 'bg-success',
                                        ],
                                    ];
                                @endphp
                                <strong class="mb-2 d-block fs-8 fw-medium mt-4">Select Question Type</strong>
                                <ul class="surveyQuestions">
                                    @foreach ($questionTypes as $q)
                                        <li class="list-group-item d-flex justify-content-between align-items-center draggable-question"
                                            draggable="true" data-type="{{ $q['type'] }}">

                                            <button type="button" class="btn {{ $q['class'] ?? null }}"
                                                wire:click="$dispatch('add-question', { type: '{{ $q['type'] }}', index: {{ $index }} })">
                                                <i class="{{ $q['icon'] }}"></i> <span>{{ $q['label'] }}</span>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>

                            </div>
                        @endforeach
                    @else
                        @php
                            $questionTypes = [
                                [
                                    'type' => 'nps',
                                    'icon' => 'fas fa-chart-line',
                                    'label' => 'NPS',
                                    'class' => 'bg-primary',
                                ],
                                [
                                    'type' => 'csat',
                                    'icon' => 'fas fa-smile',
                                    'label' => 'CSAT',
                                    'class' => 'bg-warning',
                                ],
                                [
                                    'type' => 'ces',
                                    'icon' => 'fas fa-tachometer-alt',
                                    'label' => 'CES',
                                    'class' => 'bg-info',
                                ],
                                [
                                    'type' => 'mcq',
                                    'icon' => 'fas fa-list-ul',
                                    'label' => 'MCQ',
                                    'class' => 'bg-success',
                                ],
                                [
                                    'type' => 'radio',
                                    'icon' => 'fa-solid fa-square-check',
                                    'label' => 'Checkbox',
                                    'class' => 'bg-danger',
                                ],
                                [
                                    'type' => 'text',
                                    'icon' => 'fas fa-align-left',
                                    'label' => 'Text',
                                    'class' => 'bg-warning',
                                ],
                                [
                                    'type' => 'rating',
                                    'icon' => 'fas fa-star',
                                    'label' => 'Rating',
                                    'class' => 'bg-primary',
                                ],
                                [
                                    'type' => 'matrix',
                                    'icon' => 'fas fa-th',
                                    'label' => 'Matrix',
                                    'class' => 'bg-info',
                                ],
                                [
                                    'type' => 'file',
                                    'icon' => 'fas fa-upload',
                                    'label' => 'Upload',
                                    'class' => 'bg-danger',
                                ],
                                [
                                    'type' => 'datetime',
                                    'icon' => 'fas fa-calendar-alt',
                                    'label' => 'Date/Time',
                                    'class' => 'bg-success',
                                ],
                            ];
                        @endphp
                        <strong class="mb-2 d-block fs-8 fw-medium mt-4">Select Question Type</strong>
                        <ul class="surveyQuestions">
                            @foreach ($questionTypes as $q)
                                <li class="list-group-item d-flex justify-content-between align-items-center draggable-question"
                                    draggable="true" data-type="{{ $q['type'] }}">

                                    <button type="button" class="btn {{ $q['class'] ?? null }}"
                                        wire:click="$dispatch('add-question', @js([
    'type' => $q['type'],
    'index' => null,
]))">
                                        <i class="{{ $q['icon'] }}"></i>
                                        <span>{{ $q['label'] }}</span>
                                    </button>

                                </li>
                            @endforeach
                        </ul>
                    @endif

                </div>

                {{-- Drop Zone for new questions --}}
                {{-- <div id="drop-zone" class="border border-primary rounded p-4 text-center mb-4"
                        ondragover="event.preventDefault()" ondrop="handleQuestionDrop(event)">
                        <p class="text-muted mb-0">
                            🧩 Drag and drop question types here or use the “+” button on the left.
                        </p>
                    </div> --}}

                @if ($questions)
                    <div class="d-flex justify-content-end gap-2 pb-3">
                        <button type="submit" class="btn orangeBtn save-button">
                            <i class="fas fa-save me-1"></i> Save Survey
                        </button>
                    </div>
                @endif
            </form>
        @else
            <div class="surveyPreview">
                <livewire:survey.survey-preview :surveyId="$surveyId" />
            </div>
        @endif
    </div>



    <!-- Include Sortable.js -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <script>
        document.addEventListener('livewire:load', function() {
            Livewire.on('toastr', (event) => {
                toastr[event.type](event.message);
            });

            // Add drag handle cursor styles
            const style = document.createElement('style');
            style.textContent = `
                .drag-handle:active,
                .option-drag-handle:active,
                .row-drag-handle:active,
                .col-drag-handle:active {
                    cursor: grabbing !important;
                }
            `;
            document.head.appendChild(style);
        });
    </script> --}}
    @push('scripts')
        <script>
            function handleQuestionDrop(event) {
                event.preventDefault();
                const questionType = event.dataTransfer.getData('question-type');
                if (!questionType) return;

                // Dispatch a Livewire event to the CreateSurvey component
                Livewire.dispatch('questionDropped', {
                    type: questionType
                });
            }

            // Optional: highlight drop zone
            const dropZone = document.getElementById('drop-zone');
            dropZone.addEventListener('dragover', e => {
                e.preventDefault();
                dropZone.classList.add('bg-light');
            });
            dropZone.addEventListener('dragleave', () => {
                dropZone.classList.remove('bg-light');
            });
            dropZone.addEventListener('drop', () => {
                dropZone.classList.remove('bg-light');
            });
        </script>
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

        <script>
            function initQuestionSortable() {
                const el = document.getElementById('question-list');
                if (!el) return;

                if (el._sortable) {
                    el._sortable.destroy();
                }

                el._sortable = new Sortable(el, {
                    animation: 180,
                    handle: '.drag-handle',
                    ghostClass: 'sortable-ghost',
                    chosenClass: 'sortable-chosen',
                    dragClass: 'sortable-drag',
                    dataIdAttr: 'data-id',
                    onEnd: function() {
                        const order = el._sortable.toArray();
                        console.log(order);
                        Livewire.dispatch('questionsReordered', {
                            order: order
                        });
                    }
                });
            }

            function initOptionsSortables() {
                const lists = document.querySelectorAll('.options-list');
                lists.forEach(function(list) {
                    const qId = list.getAttribute('data-question-id');
                    if (!list._sortable) {
                        list._sortable = new Sortable(list, {
                            animation: 150,
                            handle: '.drag-handle',
                            ghostClass: 'sortable-ghost',
                            chosenClass: 'sortable-chosen',
                            dragClass: 'sortable-drag',
                            dataIdAttr: 'data-id',
                            onEnd: function() {
                                const order = list._sortable.toArray();
                                Livewire.dispatch('optionsReordered', {
                                    questionId: qId,
                                    order: order
                                });
                            }
                        });
                    } else {
                        list._sortable.option('disabled', false);
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function() {
                initQuestionSortable();
                initOptionsSortables();
            });

            if (window.Livewire) {
                Livewire.hook('message.processed', (message, component) => {
                    initQuestionSortable();
                    initOptionsSortables();
                });
            } else {
                document.addEventListener('livewire:load', function() {
                    initQuestionSortable();
                    initOptionsSortables();
                });
            }
        </script>
    @endpush

</div>
