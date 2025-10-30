<div class="p-6 bg-white rounded-lg shadow-md">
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
    <div class="dashboardMain mainSection bg-light">
        <div class="container-fluid">
            <div class="cardBox d-flex align-items-center justify-content-between py-2 pe-2 mb-3">
                <h3 class="fs-7 fw-semibold mb-0 d-flex align-items-center gap-2">
                    <a href="{{ route('surveyList') }}" class="backIconDiv"><i class="fa-solid fa-arrow-left"></i></a>Survey -
                    {{ $surveyName }}
                </h3>

                <div class="d-flex align-items-center surveyChangeTb {{ $togglePreview ? 'right' : 'left' }}">
                    <button wire:click="$set('togglePreview', false)" class="btn {{ $togglePreview ? '' : 'active' }}">
                        <i class="fa-regular fa-file-lines me-1"></i> Survey
                    </button>

                    <button wire:click="previewSurvey" class="btn {{ $togglePreview ? 'active' : '' }}">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Survey Preview
                    </button>
                </div>
            </div>

            @if ($togglePreview == false)

            <form wire:submit.prevent="saveSurvey" class="space-y-4 text-black surveyForm">
                <div class="space-y-4">
                    @foreach ($questions as $index => $question)
                        <div class="cardBox lightCardBox position-relative  mb-3"
                            wire:key="question-{{ $question['id'] ?? $index }}">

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

                                        {{-- <div class="drag-handle" title="Drag to reorder">
                                    <i class="fas fa-grip-vertical"></i>
                                </div> --}}
                                </h5>
                                <button type="button" class="mt-0 btn btn-sm bg-white text-danger"
                                    wire:click="removeQuestion({{ $index }}, {{ $question['id'] ?? null }})"
                                    title="Remove {{ Str::title($question['type']) }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>

                                <textarea class="form-control mb-3 @error('questions.' . $index . '.question_text') is-invalid @enderror" rows="2"
                                    wire:model="questions.{{ $index }}.question_text" placeholder="Enter your question here..."></textarea>
                                @error('questions.' . $index . '.question_text')
                                    <div class="error-message mb-3">{{ $message }}</div>
                                @enderror

                            @if ($question['type'] === 'nps')
                                <div class="row mb-3">
                                    <div class="col-md-5">
                                        <div class="bg-white d-flex align-items-center p-1 px-4 rounded gap-2">
                                            <label class="form-label fw-semibold  mb-0 text-nowrap">
                                                <i class="fas fa-sliders-h me-1"></i> Rating Scale
                                            </label>
                                            <select
                                                wire:change="updateNPSScale({{ $index }}, $event.target.value)"
                                                class=" mb-0 border-0 ps-0 py-0 bg-transparent fs-7 fw-medium selectpicker my-select">
                                                <option value="1"
                                                    {{ $question['rating_scale'] == 1 ? 'selected' : '' }}>
                                                    🔢 Standard (0-10)
                                                </option>
                                                {{-- <option value="2"
                                                {{ $question['rating_scale'] == 2 ? 'selected' : '' }}>
                                                😊 Smiley (0-10)
                                            </option> --}}
                                                <option value="3"
                                                    {{ $question['rating_scale'] == 3 ? 'selected' : '' }}>
                                                    🎭 Emoji (0-10)
                                                </option>
                                                <option value="4"
                                                    {{ $question['rating_scale'] == 4 ? 'selected' : '' }}>
                                                    📈 Nps Meter (0-10)
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-3 mt-md-0 d-flex align-items-center gap-2">
                                        <label class="form-label fw-semibold mb-0 text-nowrap">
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
                                        key('rating-scale-' . $index)
                                    )
                                </div>
                            @elseif (in_array($question['type'], ['csat', 'ces']))
                                <div class="">
                                    <div class="row mb-3">
                                        {{-- Rating Scale --}}
                                        <div class="col-md-6">
                                            <div class="bg-white d-flex align-items-center p-1 px-4 rounded gap-2">
                                                <label class="form-label fw-semibold mb-0 text-nowrap">
                                                    <i class="fas fa-sliders-h me-1"></i>
                                                    {{ strtoupper($question['type']) }} Scale
                                                </label>

                                                <select
                                                    wire:change="updateRatingSettings({{ $index }}, 'scale', $event.target.value)"
                                                    class="mb-0 border-0 ps-0 py-0 bg-transparent fs-7 fw-medium">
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
                                            <div class="bg-white d-flex align-items-center p-1 px-4 rounded gap-2">
                                                <label class="form-label fw-semibold mb-0 text-nowrap">
                                                    <i class="fas fa-paint-brush me-1"></i> Display Style
                                                </label>
                                                <select
                                                    wire:change="updateRatingSettings({{ $index }}, 'design', $event.target.value)"
                                                    class="mb-0 border-0 ps-0 py-0 bg-transparent fs-7 fw-medium">
                                                    <option value="stars"
                                                        {{ ($question['rating_design'] ?? '') == 'stars' ? 'selected' : '' }}>
                                                        ⭐ Stars
                                                    </option>
                                                    <option value="buttons"
                                                        {{ ($question['rating_design'] ?? '') == 'buttons' ? 'selected' : '' }}>
                                                        ⬜ Buttons
                                                    </option>
                                                    <option value="emoji"
                                                        {{ ($question['rating_design'] ?? '') == 'emoji' ? 'selected' : '' }}>
                                                        🎭 Emoji
                                                    </option>

                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="">
                                        <strong class="d-block mb-2 text-muted">
                                            {{-- <i class="fas fa-eye me-1"></i> Live Preview --}}
                                        </strong>

                                    {{-- 🔹 Live Preview Section --}}
                                    <div class="bg-light p-3 border rounded">

                                                <select
                                                    wire:change="updateRatingSettings({{ $index }}, 'scale', $event.target.value)"
                                                    class="form-select">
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

                                            {{-- Rating Design --}}
                                            <div class="col-md-6 mt-3 mt-md-0">
                                                <label class="form-label fw-semibold">
                                                    <i class="fas fa-paint-brush me-1"></i> Display Style
                                                </label>
                                                <select
                                                    wire:change="updateRatingSettings({{ $index }}, 'design', $event.target.value)"
                                                    class="form-select">
                                                    <option value="stars"
                                                        {{ ($question['rating_design'] ?? '') == 'stars' ? 'selected' : '' }}>
                                                        ⭐ Stars
                                                    </option>
                                                    <option value="buttons"
                                                        {{ ($question['rating_design'] ?? '') == 'buttons' ? 'selected' : '' }}>
                                                        ⬜ Buttons
                                                    </option>
                                                    <option value="emoji"
                                                        {{ ($question['rating_design'] ?? '') == 'emoji' ? 'selected' : '' }}>
                                                        🎭 Emoji
                                                    </option>

                                                </select>
                                            </div>
                                        </div>

                                        {{-- 🔹 Live Preview Section --}}
                                        <div class="bg-light p-3 border rounded">
                                            <label class="form-label fw-semibold text-muted">
                                                <i class="fas fa-eye me-1"></i> Preview
                                            </label>

                                            @php
                                                $scale = (int) ($question['rating_scale'] ?? 5);
                                                $design = $question['rating_design'] ?? 'stars';
                                            @endphp

                                            <div class="mt-2">
                                                @if ($design === 'stars')
                                                    @for ($i = 1; $i <= $scale; $i++)
                                                        <i class="fas fa-star text-warning fs-5 me-1"></i>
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
                                                                wire:click="selectScore({{ $i }})"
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
                                                                ['img' => 'terrible-img6.svg', 'label' => 'Terrible'],
                                                                ['img' => 'bad-img6.svg', 'label' => 'Bad'],
                                                                ['img' => 'okay-img6.svg', 'label' => 'Okay'],
                                                                ['img' => 'good-img6.svg', 'label' => 'Good'],
                                                                ['img' => 'great-img6.svg', 'label' => 'Great'],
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
                                                        <label class="form-label fw-semibold mb-0">Option
                                                            {{ $optionIndex + 1 }}</label>
                                                        @if ($optionIndex > 1)
                                                            <button type="button"
                                                                class="btn mt-0 btn btn-sm bg-white text-danger"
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
                                                    @error('questions.' . $index . '.options.' . $optionIndex . '.text')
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
                                            @endforeach
                                        </div>
                                        @error('questions.' . $index . '.options')
                                            <div class="error-message mb-3 mt-2">{{ $message }}</div>
                                        @enderror
                                        <div class="text-center mt-4">
                                            <button type="button" class="btn btn-success btn-sm"
                                                wire:click="addOption({{ $index }})">
                                                <i class="fas fa-plus me-1"></i> Add Option
                                            </button>
                                        </div>
                                    </div>
                                @elseif ($question['type'] === 'rating')
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">
                                                <i class="fas fa-sliders-h me-1 text-primary"></i> Select Scale
                                            </label>
                                            <select class="form-select"
                                                wire:change="updateRatingScale({{ $index }}, $event.target.value)">
                                                <option value="5"
                                                    {{ $question['rating_scale'] == 5 ? 'selected' : '' }}>
                                                    1 - 5
                                                </option>
                                                <option value="10"
                                                    {{ $question['rating_scale'] == 10 ? 'selected' : '' }}>1 - 10
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="bg-white d-flex align-items-center p-1 px-4 rounded gap-2">
                                            <label class="form-label fw-semibold  mb-0 text-nowrap">
                                                <i class="fas fa-paint-brush me-1 text-info"></i> Select Design
                                            </label>
                                            <select class="mb-0 border-0 ps-0 py-0 bg-transparent fs-7 fw-medium"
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
                                                    {{ $question['rating_design'] == 'stars' ? 'selected' : '' }}>Stars
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                @elseif ($question['type'] === 'matrix')
                                    <div class="row">
                                        <!-- Rows Section -->
                                        <div class="col-md-6 border-end pe-4">
                                            <h5 class="fw-bold mb-3 text-primary">
                                                <i class="fas fa-list me-1"></i> Rows
                                                @error('questions.' . $index . '.rows')
                                                    <span class="text-danger fs-6">({{ $message }})</span>
                                                @enderror
                                            </h5>

                                <div class="p-3 border rounded bg-light">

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
                                <div class="d-flex align-items-center justify-content-end mb-3 gap-3">
                                    <div class="bg-white d-flex align-items-center p-1 px-2 rounded gap-3">
                                        <label class="mb-0 fs-8 fw-medium">Number of statements</label>
                                        <div class="countNumber">
                                            <button type="button" class="numMinus"><i class="fa-solid fa-minus"></i></button>
                                            <input type="text" class="form-control" value="1">
                                            <button type="button" class="numAdd"><i class="fa-solid fa-add"></i></button>
                                        </div>
                                    </div>
                                    <div class="bg-white d-flex align-items-center p-1 px-2 rounded gap-3">
                                        <label class="mb-0 fs-8 fw-medium">Number of scale points</label>
                                        <div class="countNumber">
                                            <button type="button" class="numMinus"><i class="fa-solid fa-minus"></i></button>
                                            <input type="text" class="form-control" value="1">
                                            <button type="button" class="numAdd"><i class="fa-solid fa-add"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white rounded-2 overflow-hidden">
                                    <div class="table-responsive matrixTable">
                                        <table class="table mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="border-end"></th>
                                                    <th><input type="text" class="form-control"
                                                            value="Click to write Scale Point 1"></th>
                                                    <th><input type="text" class="form-control"
                                                            value="Click to write Scale Point 2"></th>
                                                    <th><input type="text" class="form-control"
                                                            value="Click to write Scale Point 3"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="border-end"><input type="text" class="form-control"
                                                            value="Click to write Statement 1"></td>
                                                    <td><input type="radio" name="radio"></td>
                                                    <td><input type="radio" name="radio"></td>
                                                    <td><input type="radio" name="radio"></td>
                                                </tr>
                                                <tr>
                                                    <td class="border-end"><input type="text" class="form-control"
                                                            value="Click to write Statement 2"></td>
                                                    <td><input type="radio" name="radio"></td>
                                                    <td><input type="radio" name="radio"></td>
                                                    <td><input type="radio" name="radio"></td>
                                                </tr>
                                                <tr>
                                                    <td class="border-end"><input type="text" class="form-control"
                                                            value="Click to write Statement 3"></td>
                                                    <td><input type="radio" name="radio"></td>
                                                    <td><input type="radio" name="radio"></td>
                                                    <td><input type="radio" name="radio"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row d-none">
                                    <!-- Rows Section -->
                                    <div class="col-md-6 border-end pe-4">
                                        <h5 class="fw-bold mb-3 text-primary">
                                            <i class="fas fa-list me-1"></i> Rows
                                            @error('questions.' . $index . '.rows')
                                                <span class="text-danger fs-6">({{ $message }})</span>
                                            @enderror
                                        </h5>

                                        <div>
                                            @foreach ($question['rows'] as $rowIndex => $row)
                                                <div class="mb-3"
                                                    wire:key="row-{{ $index }}-{{ $rowIndex }}">
                                                    <div class="position-relative matrixInput">
                                                        {{-- <span
                                                            class="row-drag-handle input-group-text bg-light border-end-0"
                                                            style="cursor: grab;">
                                                            <i class="fas fa-grip-vertical text-muted"></i>
                                                        </span> --}}
                                                            <input type="text"
                                                                class="form-control mb-0 @error('questions.' . $index . '.rows.' . $rowIndex . '.text') is-invalid @enderror"
                                                                wire:model="questions.{{ $index }}.rows.{{ $rowIndex }}.text"
                                                                placeholder="Enter row name">
                                                            @if ($rowIndex > 0)
                                                                <button class="btn btn-outline-danger" type="button"
                                                                    title="Remove Row"
                                                                    wire:click="removeMatrixRow({{ $index }}, {{ $rowIndex }})">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                        @error('questions.' . $index . '.rows.' . $rowIndex . '.text')
                                                            <div class="text-danger small mt-1">{{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                @endforeach
                                            </div>

                                            <button type="button" class="btn btn-success btn-sm mt-2"
                                                wire:click="addMatrixRow({{ $index }})">
                                                <i class="fas fa-plus me-1"></i> Add Row
                                            </button>
                                        </div>

                                        <!-- Columns Section -->
                                        <div class="col-md-6 ps-4">
                                            <h5 class="fw-bold mb-3 text-info">
                                                <i class="fas fa-columns me-1"></i> Columns
                                                @error('questions.' . $index . '.columns')
                                                    <span class="text-danger fs-6">({{ $message }})</span>
                                                @enderror
                                            </h5>

                                            <div>
                                                @foreach ($question['columns'] as $colIndex => $col)
                                                    <div class="mb-3"
                                                        wire:key="col-{{ $index }}-{{ $colIndex }}">
                                                        <div class="position-relative matrixInput">
                                                            {{-- <span
                                                                    class="col-drag-handle input-group-text bg-light border-end-0"
                                                                    style="cursor: grab;">
                                                                    <i class="fas fa-grip-vertical text-muted"></i>
                                                                </span> --}}
                                                            <input type="text"
                                                                class="form-control @error('questions.' . $index . '.columns.' . $colIndex . '.text') is-invalid @enderror"
                                                                wire:model="questions.{{ $index }}.columns.{{ $colIndex }}.text"
                                                                placeholder="Enter column name">
                                                            @if ($colIndex > 0)
                                                                <button class="btn btn-outline-danger" type="button"
                                                                    title="Remove Column"
                                                                    wire:click="removeMatrixColumn({{ $index }}, {{ $colIndex }})">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                        @error('questions.' . $index . '.columns.' . $colIndex .
                                                            '.text')
                                                            <div class="text-danger small mt-1">{{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                @endforeach
                                            </div>

                                            <button type="button" class="btn btn-success btn-sm mt-2"
                                                wire:click="addMatrixColumn({{ $index }})">
                                                <i class="fas fa-plus me-1"></i> Add Column
                                            </button>
                                        </div>
                                    </div>
                                @elseif ($question['type'] === 'input')
                                    <div>
                                        <input type="text" class="w-full p-2 border rounded mt-2 form-control"
                                            wire:model="questions.{{ $index }}.input"
                                            placeholder="Enter Input">
                                    </div>
                                @elseif ($question['type'] === 'file')
                                    <div class="row align-items-center">
                                        <div class="col-md-3 col-xl-2">
                                            <input type="file" id="fileUploadCstm" class="d-none">
                                            <label for="fileUploadCstm" class="fileUploadCstm">

                                                <span><i class="fa-solid fa-cloud-arrow-up"></i> Browse Files to
                                                    upload</span>
                                            </label>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="fileNameDiv">
                                                <span>No file chosen </span><button type="button"
                                                    class="btn text-danger p-0"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($question['type'] === 'text')
                                    <div>
                                        <textarea class="w-full p-2 border rounded mt-2  form-control" wire:model="questions.{{ $index }}.text"
                                            placeholder="Enter Text Here .........."></textarea>
                                    </div>
                                @elseif ($question['type'] === 'datetime')
                                    <div class="col-md-4">
                                        <input type="datetime-local" class="w-full border rounded mt-2 form-control"
                                            wire:model="questions.{{ $index }}.datetime">
                                    </div>
                                @endif


                            </div>
                        @endforeach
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


    </div>

    <!-- Include Sortable.js -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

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
    </script>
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
        <script>
            window.addEventListener('openSurveyPreviewModal', () => {
                var modal = new bootstrap.Modal(document.getElementById('surveyPreviewModal'));
                modal.show();
            });
        </script>
    @endpush

</div>
