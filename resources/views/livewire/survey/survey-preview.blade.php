<div class="p-6 bg-gray-100 rounded-lg shadow-md"
    style="font-family: '{{ $survey['font'] }}'; color: {{ $survey['text_color'] }};">
    <div class="" style="padding-top:120px">
        <div class="container-fluid">
            <h2 class="text-xl font-bold mb-4 text-center">Survey Preview</h2>
            <div class="p-4 bg-white border rounded-lg mb-4 shadow">

                @if (!$completed)
                    @php
                        $question = $currentQuestions[$currentQuestionIndex] ?? null;
                    @endphp

                    @if ($question)
                        <h6 class="text-lg font-semibold mb-2 text-center"><strong>{{ ucfirst($question['type']) }}
                                Question</strong></h6>

                        @if (in_array($question['type'], ['mcq', 'radio']))
                            <div wire:key="question-{{ $currentQuestionIndex }}">
                                <p class="mb-2 text-center">{{ $question['question_text'] }}</p>
                                <div class="flex flex-wrap gap-2 radio-toolbar text-center">
                                    @foreach ($question['options'] as $optionIndex => $option)
                                        <label class="flex items-center space-x-2 cursor-pointer">
                                            <input type="{{ $question['type'] === 'mcq' ? 'checkbox' : 'radio' }}"
                                                name="question_{{ $currentQuestionIndex }}"
                                                value="{{ $option['option'] }}"
                                                wire:model="currentQuestions.{{ $currentQuestionIndex }}.selected"
                                                @if ($question['type'] === 'radio') wire:change="nextQuestion('{{ $option['id'] }}')" @endif
                                                class="hidden">
                                            @if (!empty($option['image']))
                                                <div class="mb-2 text-center">
                                                    <img src="{{ is_object($option['image'])
                                                        ? $option['image']->temporaryUrl()
                                                        : (Str::startsWith($option['image'], 'http')
                                                            ? $option['image']
                                                            : asset('storage/' . $option['image'])) }}"
                                                        class="img-fluid rounded border"
                                                        style="max-height: 100px; object-fit: cover;"
                                                        alt="Option Image">
                                                </div>
                                            @endif
                                            <span class="px-4 py-2 border rounded hover:bg-gray-300 transition"
                                                style="background-color: {{ $survey['button_color'] }}; color: white;">
                                                {{ $option['option'] }}
                                            </span>
                                        </label>
                                    @endforeach
                                    @error("currentQuestions.{$currentQuestionIndex}.selected")
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror

                                    @if ($question['type'] === 'mcq')
                                        <div class="mt-4">
                                            <button class="btn btn-success btn-sm"
                                                wire:click="nextQuestion({{ json_encode($question['selected'] ?? []) }})">
                                                Submit
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @elseif ($question['type'] === 'rating')
                            <p class="mb-2 text-center">{{ $question['question_text'] }}</p>
                            <div class="mt-4 text-center">
                                @if ($question['design'] === 'buttons')
                                    <div class="flex justify-center gap-2">
                                        @foreach (range(1, $question['scale']) as $score)
                                            <button type="button" wire:click="nextQuestion({{ $score }})"
                                                class="px-3 py-2 rounded bg-blue-500 text-black hover:bg-blue-600 transition">
                                                {{ $score }}
                                            </button>
                                        @endforeach
                                    </div>
                                @elseif ($question['design'] === 'slider')
                                    <div class="inline-block text-center">
                                        <label class="block mb-2 font-medium">Select Rating:</label>
                                        <input type="range" min="1" max="{{ $question['scale'] }}"
                                            wire:model.live="selectedRating" class="w-full max-w-xs">
                                        <p class="mt-2">Selected Rating: <strong>{{ $selectedRating ?: 1 }}</strong>
                                        </p>
                                        <button type="button"
                                            class="mt-3 px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition"
                                            wire:click="nextQuestion({{ $selectedRating ?: 1 }})">
                                            Next
                                        </button>
                                    </div>
                                @elseif ($question['design'] == 'stars')
                                    <div class="text-3xl space-x-2">
                                        @foreach (range(1, $question['scale']) as $score)
                                            <span wire:click="nextQuestion({{ $score }})">
                                                {{ ($selectedRating ?? 1) >= $score ? '⭐' : '☆' }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @elseif($question['type'] === 'nps')
                            <p class="mb-2 text-center">{{ $question['question_text'] }}</p>
                            <div
                                style="padding: 1rem; border: 1px solid #ccc; border-radius: 0.5rem; text-align:center;">
                                @php
                                    $scores = $question['design'] == 1 ? range(10, 0) : range(0, 10);
                                @endphp
                                <div
                                    style="margin-top: 1rem; display: flex; gap: 0.5rem; justify-content: center; flex-wrap:wrap;">
                                    @if ($question['scale'] == 1)
                                        @foreach ($scores as $score)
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
                                                onmouseover="this.style.opacity='0.8';"
                                                onmouseout="this.style.opacity='1';">
                                                {{ $score }}
                                            </button>
                                        @endforeach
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
                                    @elseif ($question['scale'] == 3)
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
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @elseif ($question['type'] === 'text')
                            <p class="mb-2 text-center">{{ $question['question_text'] }}</p>
                            <div class="col-md-4 mx-auto text-center">
                                <textarea class="w-full p-2 border rounded" wire:model.defer="currentQuestions.{{ $currentQuestionIndex }}.answer"
                                    placeholder="Enter Text Here .........."></textarea>

                                @error("currentQuestions.$currentQuestionIndex.answer")
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror

                                <div class="div">
                                    <button class="btn btn-success btn-sm mt-2" wire:click.prevent="nextQuestion">
                                        Submit
                                    </button>
                                </div>
                            </div>
                        @elseif ($question['type'] === 'file')
                            <p class="mb-2 text-center">{{ $question['question_text'] }}</p>
                            <div class="col-md-4 mx-auto text-center">
                                <input type="file" class="form-control mt-2 mx-auto" style="max-width: 250px;"
                                    wire:model="currentQuestions.{{ $currentQuestionIndex }}.file">
                                @error("currentQuestions.$currentQuestionIndex.file")
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror

                                <button class="btn btn-success btn-sm mt-2" wire:click="nextQuestion">
                                    Submit
                                </button>
                            </div>
                        @elseif ($question['type'] === 'datetime')
                            <p class="mb-2 text-center">{{ $question['question_text'] }}</p>
                            <div class="col-md-4 mx-auto text-center">
                                <input type="datetime-local" class="form-control mt-2 mx-auto" style="max-width: 250px;"
                                    wire:model="currentQuestions.{{ $currentQuestionIndex }}.datetime">
                                @error("currentQuestions.$currentQuestionIndex.datetime")
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror

                                <button class="btn btn-success btn-sm mt-2" wire:click="nextQuestion">
                                    Submit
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
                                                    <th
                                                        class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b">
                                                        {{-- Empty header cell for row labels --}}
                                                    </th>
                                                    @foreach ($question['matrixColumn'] as $column)
                                                        <th
                                                            class="px-4 py-3 text-center text-sm font-medium text-gray-700 border-b">
                                                            {{ $column }}
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($question['matrixRow'] as $rowIndex => $row)
                                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                                        <td
                                                            class="px-4 py-3 text-sm font-medium text-gray-900 text-left">
                                                            {{ $row }}
                                                            @error("currentQuestions.$currentQuestionIndex.selected.$rowIndex")
                                                                <div class="text-danger small mt-1">{{ $message }}
                                                                </div>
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
                                </div>
                                <button class="btn btn-success btn-sm mt-2" wire:click="nextQuestion">
                                    Submit
                                </button>
                            </div>

                        @endif
                    @endif
                @else
                    <h3 class="text-center text-green-600">✅ Survey Completed!</h3>
                @endif
            </div>
        </div>
    </div>
</div>
