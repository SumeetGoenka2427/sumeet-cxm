<div>

    <h6 class="text-lg font-semibold bgClr m-0">
        <strong>{{ Str::upper($question['displayType']) }} {{ __('Question') }}</strong>
    </h6>
    @if ($question['type'] === 'radio')
        <div wire:key="radio-question-{{ $currentQuestionIndex }}" class="radioPreview">
            <p class="mb-4 text-secondary text-center border-bottom pb-3">{{ $question['question_text'] }}</p>
            <div class="bg-light p-3 py-5">
                <div class="d-flex flex-column gap-2 radio-toolbar customRadioGroup">
                    @foreach ($question['options'] as $option)
                        <div class="flex flex-column align-items-center cursor-pointer">
                            <input type="radio" name="question_{{ $currentQuestionIndex }}" value="{{ $option['id'] }}"
                                wire:model="currentQuestions.{{ $currentQuestionIndex }}.answer"
                                wire:change="nextQuestion('{{ $option['id'] }}')" class="d-none"
                                id="radioCheck{{ $currentQuestionIndex }}">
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
            <p class="mb-4 text-secondary text-center border-bottom pb-3">{{ $question['question_text'] }}</p>
            <div class="bg-light p-3 py-5">
                <div class="flex flex-wrap gap-2 radio-toolbar text-center cstmCheckbox">
                    @foreach ($question['options'] as $optionIndex => $option)
                        <div class=" space-x-2 cursor-pointer">
                            <input id="mcQcheck{{ $optionIndex }}" type="checkbox" value="{{ $option['id'] }}"
                                wire:model="currentQuestions.{{ $currentQuestionIndex }}.selected"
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
                        <button class="btn orangeBtn btn-sm" wire:click="nextQuestion">
                            {{ __('Submit') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @elseif (in_array($question['type'], ['csat', 'ces']))
        <div wire:key="rating-question-{{ $currentQuestionIndex }}">
            <p class="mb-3 fw-semibold">{{ $question['question_text'] }}</p>

            @php
                $scale = (int) ($question['scale'] ?? 5);
                $design = $question['design'] ?? 'stars';
            @endphp

            @if ($design === 'stars')
                <div class="d-flex justify-content-center mt-3 rating">
                    @for ($i = 1; $i <= $scale; $i++)
                        <i class="fa-regular fa-star fs-3 mx-1 text-warning cursor-pointer"
                            wire:click="nextQuestion({{ $currentQuestionIndex }}, {{ $i }})"
                            style="{{ isset($question['selected']) && $question['selected'] >= $i ? 'color:#ffc107;' : '' }}"></i>
                    @endfor
                </div>
            @elseif ($design === 'buttons')
                <div class="d-flex flex-wrap justify-content-center gap-2 mt-2">
                    @for ($i = 1; $i <= $scale; $i++)
                        @php
                            $color = '#e5e7eb';
                            $label = $i;

                            if ($scale == 5) {
                                $color = $i <= 2 ? '#ef4444' : ($i == 3 ? '#facc15' : '#22c55e');
                            } elseif ($scale == 7) {
                                $color = $i <= 2 ? '#ef4444' : ($i <= 5 ? '#facc15' : '#22c55e');
                            } elseif ($scale == 3) {
                                $color = $i == 1 ? '#ef4444' : ($i == 2 ? '#facc15' : '#22c55e');
                            } elseif ($scale == 2) {
                                $label = $i == 1 ? 'Disagree' : 'Agree';
                                $color = $i == 1 ? '#ef4444' : '#22c55e';
                            }
                        @endphp

                        <button type="button"
                            wire:click="nextQuestion({{ $currentQuestionIndex }}, {{ $i }})" class="btn"
                            style="background: {{ isset($question['selected']) && $question['selected'] == $i ? darken_color($color, 0.2) : $color }};
                               color:white; border:none; border-radius:0.5rem; padding:0.5rem 1.2rem;
                               transition:all 0.2s ease;">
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
                    $selectedValue = $currentQuestions[$currentQuestionIndex]['selected'] ?? null;
                @endphp

                <div class="d-flex justify-content-center gap-3 mt-3 flex-wrap">
                    @foreach ($selectedSet as $key => $emoji)
                        <label class="text-center cursor-pointer">
                            <input type="radio" name="emoji_{{ $currentQuestionIndex }}" value="{{ $key + 1 }}"
                                class="d-none"
                                wire:click="nextQuestion({{ $currentQuestionIndex }}, {{ $key + 1 }})">

                            <img src="{{ asset('survey-images/' . $emoji['img']) }}" alt="{{ $emoji['label'] }}"
                                width="55" style="cursor: pointer; transition: transform 0.2s ease;"
                                onmouseover="this.style.transform='scale(1.1)'"
                                onmouseout="this.style.transform='scale(1)'">
                            <div class="small mt-1">{{ $emoji['label'] }}</div>
                        </label>
                    @endforeach
                </div>

            @endif


            {{-- <div class="mt-4 text-center">
                <button class="btn btn-success btn-sm" wire:click="nextQuestion">
                    {{ __('Submit') }}
                </button>
            </div> --}}
        </div>
    @elseif ($question['type'] === 'rating')
        <p class="mb-4 text-secondary text-center border-bottom pb-3">{{ $question['question_text'] }}</p>
        <div class="bg-light p-3 py-5 mt-4 text-center">

            @if ($question['design'] === 'buttons')
                <div class="button-rating d-flex justify-content-center gap-2">
                    @foreach (range(1, $question['scale']) as $score)
                        <button type="button" wire:click="nextQuestion({{ $score }})"
                            class="px-3 py-2 rounded border {{ ($selectedRating ?? 0) == $score ? 'bg-primary text-white' : 'bg-white' }}">
                            {{ $score }}
                        </button>
                    @endforeach
                </div>
            @elseif ($question['design'] === 'slider')
                <div class="slider-rating d-flex flex-column align-items-center gap-2">
                    <label class="mb-2 font-medium">{{ __('Select Rating') }}:</label>
                    <input type="range" min="1" max="{{ $question['scale'] }}" wire:model="selectedRating"
                        class="form-range w-50">
                    <span class="fw-bold">{{ $selectedRating ?? 1 }}</span>
                    <button type="button" wire:click="nextQuestion({{ $selectedRating ?? 1 }})"
                        class="mt-2 px-4 py-2 bg-success text-white rounded hover:bg-success-dark transition">
                        {{ __('Next') }}
                    </button>
                </div>
            @elseif ($question['design'] === 'stars')
                <div class="star-rating d-flex justify-content-center gap-1">
                    @foreach (range(1, $question['scale']) as $score)
                        <span wire:click="nextQuestion({{ $score }})" class="fs-4 text-warning"
                            style="cursor:pointer;">
                            {!! ($selectedRating ?? 0) >= $score ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>' !!}
                        </span>
                    @endforeach
                </div>
            @endif

        </div>
    @elseif($question['type'] === 'nps')
        <p class="mb-4">{{ $question['question_text'] }}</p>
        <div class="">
            @php
                $scores = $question['design'] == 1 ? range(10, 0) : range(0, 10);
            @endphp
            <div class="ratimgs">
                @if ($question['scale'] == 1)
                    <div class="topRating" style="display:flex; gap:0.5rem;">
                        @foreach ($scores as $score)
                            @if ($score <= 6)
                                @php
                                    $color = '#e5e7eb';
                                    if ($score <= 6) {
                                        $color = '#ef4444';
                                    } elseif ($score <= 8) {
                                        $color = '#facc15';
                                    } else {
                                        $color = '#22c55e';
                                    }
                                @endphp
                                <button type="button" wire:click="nextQuestion({{ $score }})"
                                    style="padding:0.5rem 1rem; border-radius:0.5rem; background: {{ $color }}; color:white; border:none; cursor:pointer;"
                                    onmouseover="this.style.opacity='0.8';" onmouseout="this.style.opacity='1';">
                                    {{ $score }}
                                </button>
                            @endif
                        @endforeach
                    </div>

                    <div class="btmRating" style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                        @foreach ($scores as $score)
                            @if ($score >= 7)
                                @php
                                    $color = '#22c55e';
                                    if ($score <= 6) {
                                        $color = '#ef4444';
                                    } elseif ($score <= 8) {
                                        $color = '#facc15';
                                    } else {
                                        $color = '#22c55e';
                                    }
                                @endphp
                                <button type="button" wire:click="nextQuestion({{ $score }})"
                                    style="padding:0.5rem 1rem; border-radius:0.5rem; background: {{ $color }}; color:white; border:none; cursor:pointer;"
                                    onmouseover="this.style.opacity='0.8';" onmouseout="this.style.opacity='1';">
                                    {{ $score }}
                                </button>
                            @endif
                        @endforeach
                    </div>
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
                        <button type="button" wire:click="nextQuestion({{ $score }})"
                            style="font-size:2rem; background:none; border:none; cursor:pointer; transition:transform 0.2s;"
                            onmouseover="this.style.transform='scale(1.3)'"
                            onmouseout="this.style.transform='scale(1)'">
                            {{ $smiley }}
                        </button>
                    @endforeach
                    {{-- @elseif ($question['scale'] == 3)
                    @foreach ($scores as $score)
                        @php
                            $emoji = match (true) {
                                $score === 0 => '👎',
                                in_array($score, [1, 2]) => '😟',
                                in_array($score, [3, 4]) => '😐',
                                $score === 5 => '🙂',
                                in_array($score, [6, 7]) => '👍',
                                $score === 8 => '😊',
                                $score === 9 => '🤩',
                                default => '🔥',
                            };
                        @endphp
                        <button type="button" wire:click="nextQuestion({{ $score }})"
                            style="font-size:2rem; background:none; border:none; cursor:pointer; transition:transform 0.2s;"
                            onmouseover="this.style.transform='scale(1.3)'"
                            onmouseout="this.style.transform='scale(1)'">
                            {{ $emoji }}
                        </button>
                    @endforeach --}}
                @elseif ($question['scale'] == 4)
                    <div class="rating-circle">
                        <div class="mainCircle">
                            @foreach (range(0, 10) as $score)
                                @php
                                    $isSelected = $selectedScore === $score;
                                @endphp
                                <span class="countNumber count{{ $score }}">
                                    <input type="radio" value="{{ $score }}" name="count"
                                        id="count{{ $score }}">
                                    <label for="count{{ $score }}"
                                        wire:click="nextQuestion({{ $score }})" style="cursor:pointer;">
                                        {{ $score }}
                                    </label>
                                </span>
                            @endforeach

                            <div class="countNumber count11 transparent"></div>
                            <div class="centerDiv">
                                <img class="img1" src="{{ asset('survey-images/sad.svg') }}" width="70"
                                    style="{{ $selectedScore !== null && $selectedScore <= 6 ? 'display:block;' : 'display:none;' }}">
                                <img class="img2" src="{{ asset('survey-images/neutral.svg') }}" width="70"
                                    style="{{ $selectedScore > 6 && $selectedScore < 9 ? 'display:block;' : 'display:none;' }}">
                                <img class="img3" src="{{ asset('survey-images/happy.svg') }}" width="70"
                                    style="{{ $selectedScore >= 9 ? 'display:block;' : 'display:none;' }}">
                                <strong class="ratingValue"
                                    style="display: {{ $selectedScore !== null ? 'block' : 'none' }};">
                                    {{ $selectedScore }}
                                </strong>
                            </div>
                        </div>

                        <div class="bottomLagend">
                            <span class="text-danger">
                                <img class="img1" src="{{ asset('survey-images/sad.svg') }}" width="25"> Not
                                at all likely
                            </span>
                            <span class="text-warning">
                                <img class="img1" src="{{ asset('survey-images/neutral.svg') }}" width="25">
                                Maybe
                            </span>
                            <span class="text-success">
                                <img class="img1" src="{{ asset('survey-images/happy.svg') }}" width="25">
                                Extremely likely
                            </span>
                        </div>
                    </div>
                @elseif ($question['scale'] == 3)
                    @php
                        $emojiData = [
                            0 => ['class' => 'sademoji', 'img' => 'img1.png'],
                            1 => ['class' => 'sademoji', 'img' => 'img1.png'],
                            2 => ['class' => 'sademoji', 'img' => 'img2.png'],
                            3 => ['class' => 'sademoji', 'img' => 'img3.png'],
                            4 => ['class' => 'sademoji', 'img' => 'img4.png'],
                            5 => ['class' => 'sademoji', 'img' => 'img5.png'],
                            6 => ['class' => 'sademoji', 'img' => 'img6.png'],
                            7 => ['class' => 'nuturalemoji', 'img' => 'img7.png'],
                            8 => ['class' => 'nuturalemoji', 'img' => 'img8.png'],
                            9 => ['class' => 'happyemoji', 'img' => 'img9.png'],
                            10 => ['class' => 'happyemoji', 'img' => 'img10.png'],
                        ];
                    @endphp

                    <div class="npsRating1">
                        <ul class="ratingList">
                            @foreach ($emojiData as $score => $data)
                                <li class="countNumber {{ $data['class'] }}">
                                    <input type="radio" value="{{ $score }}" name="count"
                                        id="count{{ $score }}">
                                    <label for="count{{ $score }}"
                                        wire:click="nextQuestion({{ $score }})">
                                        <figure>
                                            <img src="{{ asset('survey-images/' . $data['img']) }}" width="60">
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
        </div>
    @elseif ($question['type'] === 'datetime')
        <p class="mb-4 text-secondary text-center border-bottom pb-3">{{ $question['question_text'] }}</p>
        <div class="bg-light p-3 py-5 dateTimePreview">
            <div class=" mx-auto text-center"  style="max-width: 300px;">
                <input type="datetime-local" class="form-control mt-2 mx-auto"
                    wire:model="currentQuestions.{{ $currentQuestionIndex }}.datetime">
                @error("currentQuestions.$currentQuestionIndex.datetime")
                    <div class="text-danger">{{ $message }}</div>
                @enderror

            <button class="btn btn-success btn-sm mt-2" wire:click="nextQuestion">
                {{ __('Submit') }}
            </button>
        </div>
    @elseif ($question['type'] === 'text')
        <p class="mb-3">{{ $question['question_text'] }}</p>
        <div class="">
            <textarea class="textMain form-control" wire:model.defer="currentQuestions.{{ $currentQuestionIndex }}.answer"
                placeholder="{{ __('Enter Text Here ..........') }}" style="height: 80px"></textarea>

            @error("currentQuestions.$currentQuestionIndex.answer")
                <div class="text-danger">{{ $message }}</div>
            @enderror

            <div class="submit mt-3 mt-md-5">
                <button class="btn btn-success btn-sm mt-2" wire:click.prevent="nextQuestion">
                    {{ __('Submit') }}
                </button>
            </div>
        </div>
    @elseif ($question['type'] === 'file')
        <p class="mb-3">{{ $question['question_text'] }}</p>
        <div class="col-md-4 mx-auto text-center">
            <input type="file" class="form-control mt-2 mx-auto" style="max-width: 250px;"
                wire:model.defer="currentQuestions.{{ $currentQuestionIndex }}.file">
            @error("currentQuestions.$currentQuestionIndex.file")
                <div class="text-danger">{{ $message }}</div>
            @enderror

            <button class="btn btn-success btn-sm mt-2" wire:click="nextQuestion">
                {{ __('Submit') }}
            </button>
        </div>
    @elseif ($question['type'] === 'matrix')
        <p class="mb-4 text-center">{{ $question['question_text'] }}</p>
        <div class="mx-auto text-center" style="max-width: 90%;">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="overflow-x-auto">
                    <table class="table-auto mx-auto border border-gray-200">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b">
                                    {{-- Empty header cell for row labels --}}
                                </th>
                                @foreach ($question['matrixColumn'] as $column)
                                    <th class="px-4 py-3 text-center text-sm font-medium text-gray-700 border-b">
                                        {{ $column }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($question['matrixRow'] as $rowIndex => $row)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900 text-left">
                                        {{ $row }}
                                        @error("currentQuestions.$currentQuestionIndex.selected.$rowIndex")
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </td>
                                    @foreach ($question['matrixColumn'] as $colIndex => $column)
                                        <td class="px-4 py-3 text-center">
                                            <input type="radio"
                                                name="matrix_{{ $question['id'] }}_{{ $rowIndex }}"
                                                value="{{ $colIndex }}::{{ $column }}"
                                                class="h-4 w-4 text-blue-600 focus:ring-blue-500"
                                                wire:model="currentQuestions.{{ $currentQuestionIndex }}.selected.{{ $rowIndex }}">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <button class="btn orangeBtn btn-sm mt-4" wire:click="nextQuestion">
                    {{ __('Submit') }}
                </button>
            </div>
            <button class="btn btn-success btn-sm mt-2" wire:click="nextQuestion">
                {{ __('Submit') }}
            </button>
        </div>
    @endif
</div>
