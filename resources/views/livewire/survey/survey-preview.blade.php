<div class="p-6 bg-gray-100 rounded-lg shadow-md"
    style="font-family: '{{ $survey['font'] }}'; color: {{ $survey['text_color'] }};">
    <div class="dashboardMain" style="padding-top:76px">
        <div class="container-fluid">
            <h2 class="text-xl font-bold mb-4">Survey Preview</h2>

            @foreach ($questions as $index => $question)
                <div class="p-4 bg-white border rounded-lg mb-4 shadow">
                    <h6 class="text-lg font-semibold mb-2">{{ ucfirst($question['type']) }} Question</h6>

                    <p class="mb-2">{{ $question['question_text'] }}</p>

                    @if (in_array($question['type'], ['mcq', 'radio']))
                        <div class="flex flex-wrap gap-2 radio-toolbar">
                            @foreach ($question['options'] as $optionIndex => $option)
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="{{ $question['type'] === 'mcq' ? 'checkbox' : 'radio' }}"
                                        name="preview_{{ $index }}" value="{{ $option }}"
                                        wire:model="questions.{{ $index }}.selected" class="hidden">
                                    <span class="px-4 py-2 border rounded bg-gray-200 hover:bg-gray-300"
                                        style="background-color: {{ $survey['button_color'] }}; color: white;">
                                        {{ $option }}
                                    </span>
                                </label>
                            @endforeach
                        </div>

                    @elseif ($question['type'] === 'rating')
                        <div class="flex space-x-2 mt-2">
                            @foreach (range(1, 10) as $rating)
                                <label class="cursor-pointer">
                                    <input type="radio" name="rating_{{ $index }}"
                                        value="{{ $rating }}"
                                        wire:model="questions.{{ $index }}.selected" class="hidden">
                                    <span
                                        class="px-4 py-2 border rounded
                                {{ $rating <= 6 ? 'bg-red-500' : ($rating <= 8 ? 'bg-yellow-500' : 'bg-green-500') }} text-white">
                                        {{ $rating }}
                                    </span>
                                </label>
                            @endforeach
                        </div>

                    @elseif($question['type'] === 'nps')
                        @livewire(
                            'survey.nps-question',
                            [
                                'ratingScale' => $question['scale'],
                                'index' => $index,
                            ],
                            key('rating-scale-' . $index)
                        )

                    @elseif ($question['type'] === 'text')

                        <textarea class="w-full p-2 border rounded mt-2" wire:model="questions.{{ $index }}.text"
                            placeholder="Enter Text Here .........."></textarea>

                    @endif


                </div>
            @endforeach
        </div>
    </div>
</div>
