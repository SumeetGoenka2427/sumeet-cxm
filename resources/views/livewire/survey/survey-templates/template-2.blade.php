<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Birla opus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="{{ asset('template2/t2css/style.css') }}" rel="stylesheet">
</head>

<body>
    <div class="mainBg" style="background-image: url(./images/bg-vector.png);background-size: contain;">
        <div class="container">
            <div class="sectionMain">
                <div class="surveyQuestion" wire:key="t2-q-{{ $currentQuestionIndex }}">

                    @if (($question['type'] ?? '') === 'nps')
                        <h3>{{ $question['greeting'] ?? 'Hey there !' }}</h3>
                        <strong>{{ $question['question_text'] ?? '' }}</strong>
                        <p class="mt-1">
                            {{ $question['description'] ?? '(0 being \'Not likely at all to recommend\' and 10 being \'Extremely likely to recommend\')' }}
                        </p>

                        @php
                            $scores = ($question['design'] ?? '') == 1 ? range(10, 0) : range(0, 10);
                        @endphp

                        <div class="npsRating9">
                            <div class="survey_Content">
                                <ul class="ratingList">
                                    @foreach ($scores as $score)
                                        @php
                                            $liClass =
                                                $score <= 6
                                                    ? 'sademoji'
                                                    : ($score <= 8
                                                        ? 'nuturalemoji'
                                                        : 'happyemoji');

                                            $inputId = 't2_nps_' . $currentQuestionIndex . '_' . $score;
                                            if ($score <= 6) {
                                                $imgSrc = asset('template2/t2images/smiley-sad-white-icon.svg');
                                            } elseif ($score <= 8) {
                                                $imgSrc = asset('template2/t2images/smiley-meh-white-icon.svg');
                                            } else {
                                                $imgSrc = asset('template2/t2images/smiley-white-icon.svg');
                                            }
                                        @endphp

                                        <li class="countNumber {{ $liClass }}">
                                            <input type="radio" name="t2_nps_{{ $currentQuestionIndex }}"
                                                id="{{ $inputId }}">
                                            <label for="{{ $inputId }}"
                                                wire:click="nextQuestion({{ $score }})">
                                                <div class="option-bx">
                                                    <img src="{{ $imgSrc }}" alt="NPS Emoji {{ $score }}"
                                                        width="55">
                                                </div>
                                                <div class="number">
                                                    <h6 class="my-1">{{ $score }}</h6>
                                                </div>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="bottomLagend">
                                    <span class="text-danger">Not at all likely</span>
                                    <span class="text-success">Extremely Likely</span>
                                </div>
                            </div>
                        </div>
                    @elseif (($question['type'] ?? '') === 'text')
                        <strong>{{ $question['question_text'] ?? '' }}</strong>
                        <div class="form-group mb-3 mt-4">
                            <textarea class="form-control mb-1" rows="5"
                                wire:model.defer="currentQuestions.{{ $currentQuestionIndex }}.answer"
                                placeholder="{{ $question['placeholder'] ?? 'Enter Feedback or Suggestions' }}"></textarea>
                            <b class="d-block text-end opacity-50 fw-medium">0/300</b>
                            @error("currentQuestions.$currentQuestionIndex.answer")
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="text-center">
                            <button type="button" class="btn btn-primary"
                                style="background-color: {{ $survey['button_color'] ?? '' }}; border-color: {{ $survey['button_color'] ?? '' }}"
                                wire:click.prevent="nextQuestion">Submit</button>
                        </div>
                    @elseif (($question['type'] ?? '') === 'mcq')
                        <strong class="mb-3 d-block">{{ $question['question_text'] ?? '' }}</strong>
                        <div class="selectMain">
                            <div class="my-3">
                                @if (!empty($question['category_label']))
                                    <p class="text-primary mb-0 fs-7">{{ $question['category_label'] }}</p>
                                @endif
                                @if (!empty($question['instruction']))
                                    <span class="fs-8 text-secondary fw-medium">{{ $question['instruction'] }}</span>
                                @endif
                                <ul class="checkUl mt-2">
                                    @foreach ($question['options'] ?? [] as $idx => $option)
                                        @php $optionId = 't2_mcq_'.$currentQuestionIndex.'_'.$idx; @endphp
                                        <li class="border-0">
                                            <div class="cstmCheckbox">
                                                <input type="checkbox" id="{{ $optionId }}"
                                                    value="{{ $option['id'] ?? ($option['option'] ?? '') }}"
                                                    wire:model="currentQuestions.{{ $currentQuestionIndex }}.selected">
                                                <label for="{{ $optionId }}">{{ $option['option'] ?? '' }}</label>
                                            </div>
                                            @if (!empty($option['nested_options']))
                                                <ul class="checkUl my-2 ps-4">
                                                    @foreach ($option['nested_options'] as $nestedIdx => $nestedOption)
                                                        @php $nestedId = $optionId.'_nested_'.$nestedIdx; @endphp
                                                        <li class="border-0">
                                                            <div class="cstmCheckbox">
                                                                <input type="checkbox" id="{{ $nestedId }}">
                                                                <label
                                                                    for="{{ $nestedId }}">{{ $nestedOption['option'] ?? '' }}</label>
                                                            </div>
                                                            @if (!empty($nestedOption['has_textarea']))
                                                                <div class="my-2">
                                                                    <textarea class="form-control mb-1 border" rows="2" placeholder="Enter Remarks"></textarea>
                                                                </div>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            @error("currentQuestions.$currentQuestionIndex.selected")
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                            <div class="text-center pb-3 pt-2">
                                <button type="button" class="btn btn-primary"
                                    style="background-color: {{ $survey['button_color'] ?? '' }}; border-color: {{ $survey['button_color'] ?? '' }}"
                                    wire:click="nextQuestion({{ json_encode($question['selected'] ?? []) }})">Save</button>
                            </div>
                        </div>
                    @elseif (($question['type'] ?? '') === 'radio')
                        @if (!empty($question['section_title']))
                            <span
                                class="text-center d-block mb-3 text-primary fw-medium fs-6">{{ $question['section_title'] }}</span>
                        @endif
                        <strong class="mb-3 d-block">{{ $question['question_text'] ?? '' }}</strong>

                        <div class="selectMain mt-4">
                            <ul class="selectRadio mb-3">
                                @foreach ($question['options'] ?? [] as $idx => $option)
                                    @php $optionId = 't2_radio_'.$currentQuestionIndex.'_'.$idx; @endphp
                                    <li>
                                        <input type="radio" name="t2_radio_{{ $currentQuestionIndex }}"
                                            id="{{ $optionId }}"
                                            value="{{ $option['id'] ?? ($option['option'] ?? '') }}"
                                            wire:model="currentQuestions.{{ $currentQuestionIndex }}.answer"
                                            wire:change="nextQuestion('{{ $option['id'] ?? '' }}')">
                                        <label for="{{ $optionId }}">{{ $option['option'] ?? '' }}</label>
                                    </li>
                                @endforeach
                            </ul>
                            @error("currentQuestions.$currentQuestionIndex.selected")
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror

                        </div>
                    @elseif (($question['type'] ?? '') === 'matrix')
                        <strong class="mb-3 d-block">{{ $question['question_text'] ?? '' }}</strong>
                        <div class="selectMain">
                            @foreach ($question['categories'] ?? [] as $categoryIdx => $category)
                                <div class="border rounded-2 mb-3">
                                    <div class="categoryname rounded-2">
                                        <p class="text-primary fs-8 mb-0"><b class="text-black mb-0">Category selected
                                                :</b>
                                            {{ $category['name'] ?? 'Category' }}</p>
                                    </div>
                                    <div class="p-3">
                                        @foreach ($category['fields'] ?? [] as $fieldIdx => $field)
                                            <div class="form-group mb-2">
                                                <label>{{ $field['label'] ?? 'Field' }}</label>
                                                <textarea class="form-control mb-1" rows="3"
                                                    wire:model="currentQuestions.{{ $currentQuestionIndex }}.selected.{{ $categoryIdx }}.{{ $fieldIdx }}"
                                                    placeholder="Enter Remarks"></textarea>
                                                <b class="d-block text-end opacity-50 fw-medium">0/40</b>
                                                @error("currentQuestions.$currentQuestionIndex.selected.$categoryIdx.$fieldIdx")
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                            <div class="text-center pb-3 pt-2">
                                <button type="button" class="btn btn-primary"
                                    style="background-color: {{ $survey['button_color'] ?? '' }}; border-color: {{ $survey['button_color'] ?? '' }}"
                                    wire:click="nextQuestion">Save</button>
                            </div>
                        </div>
                    @elseif (($question['type'] ?? '') === 'rating')
                        <strong class="mb-3 d-block">{{ $question['question_text'] ?? '' }}</strong>
                        <div class="rating-stars text-center my-3">
                            <ul class="list-inline d-flex justify-content-center gap-3">
                                @for ($i = 1; $i <= 5; $i++)
                                    @php $inputId = 't2_rating_'.$currentQuestionIndex.'_'.$i; @endphp
                                    <li class="list-inline-item">
                                        <input type="radio" name="t2_rating_{{ $currentQuestionIndex }}"
                                            id="{{ $inputId }}" value="{{ $i }}"
                                            wire:model="currentQuestions.{{ $currentQuestionIndex }}.answer"
                                            wire:change="nextQuestion({{ $i }})" class="d-none">
                                        <label for="{{ $inputId }}"
                                            style="cursor: pointer; font-size: 2rem; color: #ccc;"
                                            onmouseover="this.style.color='#f5b301'"
                                            onmouseout="if(!document.getElementById('{{ $inputId }}').checked) this.style.color='#ccc'">
                                            ★
                                        </label>
                                    </li>
                                @endfor
                            </ul>
                        </div>
                        @error("currentQuestions.$currentQuestionIndex.answer")
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    @else
                        <strong class="mb-3 d-block">{{ $question['question_text'] ?? 'Question' }}</strong>
                        <div class="text-center">
                            <p>Question type "{{ $question['type'] ?? 'unknown' }}" not yet implemented in Template 2
                            </p>
                            <button type="button" class="btn btn-primary" wire:click="nextQuestion">Skip</button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>
</body>

</html>
