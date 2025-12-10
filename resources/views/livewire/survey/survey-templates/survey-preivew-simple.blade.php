<div class="pt-3">

    {{-- <h6 class="text-lg font-semibold bgClr m-0 text-center">
        <strong>{{ Str::upper($question['displayType']) }} {{ __('Question') }}</strong>
    </h6> --}}
    @foreach ($allSimpleQuestions as $currentQuestionIndex => $question)
        <div class="mb-5">
            @if ($question['type'] === 'radio')
                <div wire:key="radio-question-{{ $currentQuestionIndex }}" class="radioPreview ">
                    <p class="mb-3 text-secondary text-center border-bottom pb-3" style="color: inherit !important;">
                        {{ $question['question_text'] }}</p>
                    <div class="bg-light p-3">
                        <div class="d-flex flex-column gap-2 radio-toolbar customRadioGroup">
                            @foreach ($question['options'] as $option)
                                <div class="flex flex-column align-items-center cursor-pointer">
                                    <input type="radio" name="question_{{ $currentQuestionIndex }}"
                                        value="{{ $option['id'] }}"
                                        wire:model.defer="currentQuestions.{{ $currentQuestionIndex }}.answer"
                                        class="d-none" id="radioCheck{{ $currentQuestionIndex }}">
                                    <label class="start mb-2 fw-medium"
                                        for="radioCheck{{ $currentQuestionIndex }}">{{ $option['option'] }}</label>
                                    {{-- <span class="p-2 rounded"
                            style="background-color: {{ $survey['button_color'] }}; color: white; display: inline-block;">
                            {{ $option['option'] }}
                        </span> --}}
                                </div>
                                @if (!empty($option['image']))
                                    <div class="p-2 border rounded shadow-sm mb-2 d-inline-block bg-white"
                                        style="border-color: #ddd; width: 160px;">
                                        <img src="{{ Storage::url($option['image']) }}" alt="Option Image"
                                            class="img-fluid rounded" style="max-height: 130px; object-fit: contain;">
                                    </div>
                                @endif
                            @endforeach
                            @error("currentQuestions.{$currentQuestionIndex}.answer")
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            @elseif ($question['type'] === 'mcq')
                <div wire:key="mcq-question-{{ $currentQuestionIndex }}" class="mcqQuestionPreview">
                    <p class="mb-3 text-secondary text-center border-bottom pb-3" style="color: inherit !important;">
                        {{ $question['question_text'] }}</p>
                    <div class="bg-light p-3">
                        <div class="flex flex-wrap gap-2 radio-toolbar text-center cstmCheckbox">
                            @foreach ($question['options'] as $optionIndex => $option)
                                <div class=" space-x-2 cursor-pointer">
                                    <input id="mcQcheck{{ $optionIndex }}" type="checkbox"
                                        value="{{ $option['id'] }}"
                                        wire:model.defer="currentQuestions.{{ $currentQuestionIndex }}.selected"
                                        class="hidden d-none">
                                    <label class="d-block text-start mb-2"
                                        for="mcQcheck{{ $optionIndex }}">{{ $option['option'] }}</label>
                                    {{-- <span class="px-4 py-2 border rounded hover:bg-gray-300 transition"
                            style="background-color: {{ $survey['button_color'] }}; color: white;">

                        </span> --}}
                                </div>
                            @endforeach
                            @if (!empty($option['image']))
                                <div class="p-2 border rounded shadow-sm mb-2 d-inline-block bg-white"
                                    style="border-color: #ddd; width: 160px;">
                                    <img src="{{ Storage::url($option['image']) }}" alt="Option Image"
                                        class="img-fluid rounded" style="max-height: 130px; object-fit: contain;">
                                </div>
                            @endif
                            @error("currentQuestions.{$currentQuestionIndex}.selected")
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror

                            <div class="mt-4">
                                <button class="btn orangeBtn btn-sm">
                                    {{ __('Submit') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif (in_array($question['type'], ['csat', 'ces']))
                <div wire:key="rating-question-{{ $currentQuestionIndex }}">
                    <p class="mb-3 text-secondary text-center border-bottom pb-3" style="color: inherit !important;">
                        {{ $question['question_text'] }}</p>
                    <div class="bg-light p-3 mt-4 text-center">

                        @php
                            $scale = (int) ($question['scale'] ?? 5);
                            $design = $question['design'] ?? 'stars';
                        @endphp

                        {{-- ⭐ STAR DESIGN --}}
                        @if ($design === 'stars')
                            <div class="d-flex justify-content-center rating star-rating gap-2 starRatingPreview">
                                @for ($i = 1; $i <= $scale; $i++)
                                    {{-- <i class="fas fa-star fs-4 text-warning cursor-pointer"
                                wire:click="nextQuestion({{ $currentQuestionIndex }}, {{ $i }})"
                                style="{{ isset($question['selected']) && $question['selected'] >= $i ? 'color:#ffc107;' : '' }}">
                            </i> --}}
                                    <span class="fs-4 text-warning">
                                        {!! $question['score'] >= $i ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>' !!}
                                    </span>
                                @endfor
                            </div>

                            {{-- 🔘 BUTTON DESIGN --}}
                        @elseif ($design === 'buttons')
                            <div class="d-flex gap-2 flex-wrap justify-content-center csatButton">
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

                                        $isSelected = isset($question['selected']) && $question['selected'] == $i;
                                        $selectedStyle = $isSelected
                                            ? 'box-shadow:0 0 10px rgba(0,0,0,0.3); transform:scale(1.1);'
                                            : '';
                                    @endphp

                                    <button type="button"
                                        style="padding:0.5rem 1rem;border-radius:0.5rem;
                                transition:all 0.2s ease;background: {{ $color }};
                                color:white;border:none;cursor:pointer;{{ $selectedStyle }}"
                                        onmouseover="this.style.opacity='0.8';" onmouseout="this.style.opacity='1';">
                                        {{ $label }}
                                    </button>
                                @endfor
                            </div>

                            {{-- 😊 EMOJI DESIGN --}}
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
                                $selectedClass = is_array($selectedSet) ? count($selectedSet) : 1;
                            @endphp

                            <div class="nps5Rating4 nps{{ $selectedClass }}Rating4 ">
                                <div class="survey_Content">
                                    <ul class="ratingList">
                                        @foreach ($selectedSet as $key => $emoji)
                                            <li class="countNumber">
                                                <input type="radio" name="count4"
                                                    id="count4-{{ $currentQuestionIndex }}-{{ $key }}">
                                                <label for="count4-{{ $currentQuestionIndex }}-{{ $key }}"
                                                    style="cursor: pointer;">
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


                {{-- ============================================================= --}}
                {{-- RATING TYPE --}}
                {{-- ============================================================= --}}
            @elseif ($question['type'] === 'rating')
                <p class="mb-3 text-secondary text-center border-bottom pb-3" style="color: inherit !important;">
                    {{ $question['question_text'] }}</p>
                <div class="bg-light p-3 mt-4 text-center">

                    {{-- 🔘 Buttons --}}
                    @if ($question['design'] === 'buttons')
                        <div class="button-rating d-flex justify-content-center gap-2">
                            @foreach (range(1, $question['scale']) as $score)
                                <button type="button"
                                    class="px-3 py-2 rounded border  {{ ($selectedRating ?? 0) == $score ? 'bg-primary text-white' : '' }}">
                                    {{ $score }}
                                </button>
                            @endforeach
                        </div>

                        {{-- 🎚️ Slider --}}
                    @elseif ($question['design'] === 'slider')
                        <div class="slider-rating ">
                            <label class="mb-2 font-medium text-start">{{ __('Select Rating') }}:</label>
                            <div class="slider-rating d-flex align-items-center gap-3">

                                <input type="range" min="1" max="{{ $question['scale'] }}"
                                    wire:model.defer="selectedRating" class="form-range mt-0">
                                <span class="fw-bold">{{ $selectedRating ?? 1 }}</span>

                            </div>
                            <button type="button" class="mt-4 px-4 py-2 orangeBtn">
                                {{ __('Next') }}
                            </button>
                        </div>

                        {{-- ⭐ Stars --}}
                    @elseif ($question['design'] === 'stars')
                        <div class="star-rating d-flex justify-content-center gap-2">
                            @foreach (range(1, $question['scale']) as $score)
                                <span class="fs-4 text-warning starRatingPreview" style="cursor:pointer;">
                                    {!! ($selectedRating ?? 0) >= $score ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>' !!}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- ============================================================= --}}
                {{-- NPS TYPE --}}
                {{-- ============================================================= --}}
            @elseif ($question['type'] === 'nps')
                <p class="mb-3 text-secondary text-center border-bottom pb-3" style="color: inherit !important;">
                    {{ $question['question_text'] }}</p>
                <div class="bg-light p-3 mt-4 text-center">

                    @php
                        $scores = $question['design'] == 1 ? range(10, 0) : range(0, 10);
                    @endphp

                    {{-- NPS SCALE 1 --}}
                    @if ($question['scale'] == 1)
                        <div class="topRating d-flex justify-content-center gap-2 flex-wrap">
                            @foreach ($scores as $score)
                                @if ($score <= 6)
                                    @php
                                        $color = '#ef4444';
                                    @endphp
                                    <button type="button"
                                        style="padding:0.5rem 1rem; border-radius:0.5rem; background:{{ $color }}; color:white; border:none; cursor:pointer;">
                                        {{ $score }}
                                    </button>
                                @endif
                                @if ($score >= 7)
                                    @php
                                        $color = $score <= 8 ? '#facc15' : '#22c55e';
                                    @endphp
                                    <button type="button"
                                        style="padding:0.5rem 1rem; border-radius:0.5rem; background:{{ $color }}; color:white; border:none; cursor:pointer;">
                                        {{ $score }}
                                    </button>
                                @endif
                            @endforeach
                        </div>

                        {{-- <div class="btmRating d-flex gap-2 flex-wrap mt-2">
                @foreach ($scores as $score)

                @endforeach
            </div> --}}

                        {{-- NPS SCALE 2 - Emoji Faces --}}
                    @elseif ($question['scale'] == 2)
                        @foreach ($scores as $score)
                            @php
                                $smiley = match (true) {
                                    $score === 0 => '😡',
                                    in_array($score, [1, 2]) => '😞',
                                    in_array($score, [3, 4]) => '😟',
                                    $score === 5 => '😐',
                                    in_array($score, [6, 7]) => '🙂',
                                    $score === 8 => '😊',
                                    $score === 9 => '😁',
                                    default => '😍',
                                };
                            @endphp
                            <button type="button"
                                style="font-size:2rem; background:none; border:none; cursor:pointer; transition:transform 0.2s;"
                                onmouseover="this.style.transform='scale(1.3)'"
                                onmouseout="this.style.transform='scale(1)'">
                                {{ $smiley }}
                            </button>
                        @endforeach

                        {{-- NPS SCALE 4 - Circular Layout --}}
                    @elseif ($question['scale'] == 4)
                        <div class="rating-circle">
                            <div class="mainCircle">
                                @foreach (range(0, 10) as $score)
                                    <span class="countNumber count{{ $score }}">
                                        <input type="radio" value="{{ $score }}" name="count"
                                            id="count{{ $score }}">
                                        <label for="count{{ $score }}" style="cursor:pointer;">
                                            {{ $score }}
                                        </label>
                                    </span>
                                @endforeach

                                <div class="centerDiv">
                                    <img class="img1" src="{{ asset('survey-images/sad.svg') }}" width="70"
                                        style="{{ $selectedScore !== null && $selectedScore <= 6 ? 'display:block;' : 'display:none;' }}">
                                    <img class="img2" src="{{ asset('survey-images/neutral.svg') }}"
                                        width="70"
                                        style="{{ $selectedScore > 6 && $selectedScore < 9 ? 'display:block;' : 'display:none;' }}">
                                    <img class="img3" src="{{ asset('survey-images/happy.svg') }}" width="70"
                                        style="{{ $selectedScore >= 9 ? 'display:block;' : 'display:none;' }}">
                                    <strong class="ratingValue"
                                        style="display: {{ $selectedScore !== null ? 'block' : 'none' }};">
                                        {{ $selectedScore }}
                                    </strong>
                                </div>
                            </div>

                            <div class="bottomLagend mt-3 d-flex justify-content-between">
                                <span class="text-danger"><img src="{{ asset('survey-images/sad.svg') }}"
                                        width="25">
                                    Not at all likely</span>
                                <span class="text-warning"><img src="{{ asset('survey-images/neutral.svg') }}"
                                        width="25"> Maybe</span>
                                <span class="text-success"><img src="{{ asset('survey-images/happy.svg') }}"
                                        width="25">
                                    Extremely likely</span>
                            </div>
                        </div>

                        {{-- NPS SCALE 3 - Emoji Rating List --}}
                    @elseif ($question['scale'] == 3)
                        @php
                            $emojiData = [
                                0 => ['class' => 'sademoji', 'img' => 'img1.png'],
                                1 => ['class' => 'sademoji', 'img' => 'img2.png'],
                                2 => ['class' => 'sademoji', 'img' => 'img3.png'],
                                3 => ['class' => 'sademoji', 'img' => 'img4.png'],
                                4 => ['class' => 'sademoji', 'img' => 'img5.png'],
                                5 => ['class' => 'sademoji', 'img' => 'img6.png'],
                                6 => ['class' => 'nuturalemoji', 'img' => 'img7.png'],
                                7 => ['class' => 'nuturalemoji', 'img' => 'img8.png'],
                                8 => ['class' => 'happyemoji', 'img' => 'img9.png'],
                                9 => ['class' => 'happyemoji', 'img' => 'img10.png'],
                                10 => ['class' => 'happyemoji', 'img' => 'img10.png'],
                            ];
                        @endphp

                        <div class="npsRating1">
                            <ul class="ratingList">
                                @foreach ($emojiData as $score => $data)
                                    <li class="countNumber {{ $data['class'] }}">
                                        <input type="radio" value="{{ $score }}" name="count"
                                            id="count{{ $score }}">
                                        <label for="count{{ $score }}">
                                            <figure>
                                                <img src="{{ asset('survey-images/' . $data['img']) }}"
                                                    width="60">
                                            </figure>
                                            <b>{{ $score }}</b>
                                        </label>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="bottomLagend">
                                <span class="text-danger">Detractors</span>
                                <span class="text-warning">Passive</span>
                                <span class="text-success">Promoters</span>
                            </div>
                        </div>
                    @endif
                </div>
            @elseif ($question['type'] === 'datetime')
                <p class="mb-3 text-secondary text-center border-bottom pb-3" style="color: inherit !important;">
                    {{ $question['question_text'] }}</p>
                <div class="bg-light p-3 dateTimePreview">
                    <div class=" mx-auto text-center" style="max-width: 300px;">
                        <input type="datetime-local" class="form-control mt-2 mx-auto"
                            wire:model.defer="currentQuestions.{{ $currentQuestionIndex }}.datetime">
                        @error("currentQuestions.$currentQuestionIndex.datetime")
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <button class="btn orangeBtn btn-sm mt-4">
                            {{ __('Submit') }}
                        </button>
                    </div>
                </div>
            @elseif ($question['type'] === 'text')
                <p class="mb-3 text-secondary text-center border-bottom pb-3" style="color: inherit !important;">
                    {{ $question['question_text'] }}</p>
                <div class="bg-light p-3 ">
                    <div class="freeTextPreview">
                        <textarea class="textMain form-control" wire:model.defer.defer="currentQuestions.{{ $currentQuestionIndex }}.answer"
                            placeholder="{{ __('Enter Text Here ..........') }}" style="height: 80px"></textarea>

                        @error("currentQuestions.$currentQuestionIndex.answer")
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <div class="submit mt-3 mt-md-4 text-center">
                            <button class="btn orangeBtn mt-2">
                                {{ __('Submit') }}
                            </button>
                        </div>
                    </div>
                </div>
            @elseif ($question['type'] === 'file')
                <p class="mb-3 text-secondary text-center border-bottom pb-3" style="color: inherit !important;">
                    {{ $question['question_text'] }}</p>
                <div class="bg-light p-3 filePreview">
                    <div class="mx-auto text-center optionImageUpload">
                        <input type="file" class="form-control mt-2 mx-auto d-none"
                            id="uploadFile{{ $currentQuestionIndex }}" style="max-width: 250px;"
                            wire:model.defer.defer="currentQuestions.{{ $currentQuestionIndex }}.file">
                        <label for="uploadFile{{ $currentQuestionIndex }}" class="fileUploadCstm"><span><i
                                    class="fa-solid fa-cloud-arrow-up"></i>
                                Browse
                                Files to
                                upload</span></label>
                        @error("currentQuestions.$currentQuestionIndex.file")
                            <div class="text-danger">{{ $message }}</div>
                        @enderror


                    </div>
                    <div class="text-center">
                        <button class="btn orangeBtn mt-4">
                            {{ __('Submit') }}
                        </button>
                    </div>
                </div>
            @elseif ($question['type'] === 'matrix')
                <p class="mb-3 text-secondary text-center border-bottom pb-3" style="color: inherit !important;">
                    {{ $question['question_text'] }}</p>
                <div class="bg-light p-3">
                    <div class="mx-auto text-center bg-light" style="max-width:700px;">
                        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                            <div class="table-responsive matrixTable">
                                <table class="table table-auto mx-auto border border-gray-200">
                                    <thead>
                                        <tr class="bg-gray-50">
                                            <th class="px-3 py-3 text-left text-sm  border-b">
                                                {{-- Empty header cell for row labels --}}
                                            </th>
                                            @foreach ($question['matrixColumn'] as $column)
                                                <th class="px-3 py-3 text-center fs-7 fw-semibold border-b">
                                                    {{ $column }}
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($question['matrixRow'] as $rowIndex => $row)
                                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                                <td class="px-3 py-3 fs-8 fw-medium text-start border-end bg-light
">
                                                    {{ $row }}
                                                    @error("currentQuestions.$currentQuestionIndex.selected.$rowIndex")
                                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                                    @enderror
                                                </td>
                                                @foreach ($question['matrixColumn'] as $colIndex => $column)
                                                    <td class="px-3 py-3 text-center">
                                                        <input type="radio"
                                                            name="matrix_{{ $question['id'] }}_{{ $rowIndex }}"
                                                            value="{{ $colIndex }}::{{ $column }}"
                                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500"
                                                            wire:model.defer="currentQuestions.{{ $currentQuestionIndex }}.selected.{{ $rowIndex }}">
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <button class="btn orangeBtn btn-sm mt-4">
                            {{ __('Submit') }}
                        </button>
                    </div>
                </div>
            @endif
        </div>
    @endforeach
</div>
