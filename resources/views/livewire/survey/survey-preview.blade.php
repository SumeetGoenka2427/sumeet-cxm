<div class="p-6 bg-gray-100 rounded-lg shadow-md"
    style="font-family: '{{ $survey['font'] ?? 'sans-serif' }}'; color: {{ $survey['text_color'] ?? '#000' }};">
    <div class="pt-20">
        <div class="container-fluid">
            <h2 class="text-xl font-bold mb-4">Survey Preview</h2>

            @php
                $question = $questions[$currentQuestionIndex];
            @endphp

            <div class="p-4 bg-white border rounded-lg mb-4 shadow">
                <h6 class="text-lg font-semibold mb-2">{{ ucfirst($question['type']) }} Question</h6>

                <p class="mb-2">{{ $question['question_text'] }}</p>

                {{-- MCQ or Radio --}}
                @if (in_array($question['type'], ['mcq', 'radio']))
                    <div class="flex flex-wrap gap-2 radio-toolbar">
                        @foreach ($question['options'] as $optionIndex => $option)
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="{{ $question['type'] === 'mcq' ? 'checkbox' : 'radio' }}"
                                    name="preview_{{ $currentQuestionIndex }}" value="{{ $option }}"
                                    wire:model="questions.{{ $currentQuestionIndex }}.selected.{{ $optionIndex }}"
                                    class="hidden">
                                <span class="px-4 py-2 border rounded bg-gray-200 hover:bg-gray-300"
                                    style="background-color: {{ $survey['button_color'] ?? '#4F46E5' }}; color: white;">
                                    {{ $option }}
                                </span>
                            </label>
                        @endforeach
                    </div>


                    {{-- Rating Scale --}}
                @elseif ($question['type'] === 'rating')
                    @livewire(
                        'survey.rating-scale-component',
                        [
                            'ratingScale' => $question['scale'],
                            'ratingDesign' => $question['design'],
                            'index' => $currentQuestionIndex,
                        ],
                        key('rating-scale-' . $currentQuestionIndex)
                    )

                    {{-- NPS --}}
                @elseif ($question['type'] === 'nps')
                    @livewire(
                        'survey.nps-question',
                        [
                            'ratingScale' => $question['scale'],
                            'index' => $currentQuestionIndex,
                        ],
                        key('nps-' . $currentQuestionIndex)
                    )

                    {{-- Matrix --}}
                @elseif ($question['type'] === 'matrix')
                    <table class="w-full border mt-2">
                        <thead>
                            <tr>
                                <th class="border px-4 py-2"></th>
                                @foreach ($question['columns'] as $col)
                                    <th class="border px-4 py-2">{{ $col }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($question['rows'] as $rowIndex => $row)
                                <tr>
                                    <td class="border px-4 py-2">{{ $row }}</td>
                                    @foreach ($question['columns'] as $colIndex => $col)
                                        <td class="border px-4 py-2 text-center">
                                            <input type="radio"
                                                name="matrix_{{ $currentQuestionIndex }}_{{ $rowIndex }}"
                                                class="form-radio">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Input --}}
                @elseif ($question['type'] === 'input')
                    <input type="text" class="w-full p-2 border rounded mt-2" placeholder="Your answer here"
                        wire:model="questions.{{ $currentQuestionIndex }}.text">

                    {{-- File --}}
                @elseif ($question['type'] === 'file')
                    <input type="file" class="w-full p-2 border rounded mt-2">

                    {{-- Datetime --}}
                @elseif ($question['type'] === 'datetime')
                    <input type="datetime-local" class="w-full border rounded mt-2">

                    {{-- Text Area --}}
                @elseif ($question['type'] === 'text')
                    <textarea class="w-full p-2 border rounded mt-2" wire:model="questions.{{ $currentQuestionIndex }}.text"
                        placeholder="Enter your answer here..."></textarea>
                @endif

                {{-- Button Logic --}}
                <div class="mt-4 text-right">
                    @php
                        $showNext = false;

                        if ($question['type'] === 'radio') {
                            // For radio buttons (single selection)
                            $showNext = isset($question['selected']) && $question['selected'] !== null;
                        } elseif ($question['type'] === 'mcq') {
                            $showNext = true;
                        } elseif ($question['type'] === 'nps') {
                            $showNext = isset($this->receivedRating) && !is_null($this->receivedRating);
                        } elseif ($question['type'] === 'rating') {
                            $showNext = isset($question['selected']) && !is_null($question['selected']);
                        } elseif (in_array($question['type'], ['input', 'text'])) {
                            $showNext = !empty($question['text']);
                        } elseif ($question['type'] === 'matrix') {
                            $showNext = true;
                        } elseif (in_array($question['type'], ['file', 'datetime'])) {
                            $showNext = true;
                        }
                    @endphp

                    @if ($showNext)
                        @if ($currentQuestionIndex < count($questions) - 1)
                            <button wire:click="nextQuestion" class="btn btn-primary">
                                Next
                            </button>
                        @else
                            <button wire:click="submitSurvey" class="btn btn-primary">
                                Submit
                            </button>
                        @endif
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
