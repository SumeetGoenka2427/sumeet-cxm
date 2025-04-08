<div class="p-6 bg-white rounded-lg shadow-md">
    @livewire('survey.survey-sidebar')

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

        .save-button {
            background-color: var(--button-color) !important;
        }
    </style>

    <div class="dashboardMain" style="padding-top:76px">
        <div class="container-fluid">
            <form wire:submit.prevent="saveSurvey" class="mt-4 space-y-4 text-black">
                @foreach ($questions as $index => $question)
                    <div class="p-4 border rounded-lg shadow-sm mb-6">
                        <h5 class="text-lg font-semibold mb-2 capitalize question-title">{{ ucfirst($question['type']) }}
                            Question</h5>
                        <textarea class="w-full p-2 border rounded form-control mb-4" wire:model="questions.{{ $index }}.question_text"
                            placeholder="Enter question"></textarea>

                        @if ($question['type'] === 'nps')
                            <div>
                                <select wire:change="updateNPSScale({{ $index }}, $event.target.value)">
                                    <option value="1" {{ $question['rating_scale'] == 1 ? 'selected' : '' }}>
                                        Standard Rating (0-10)
                                    </option>
                                    <option value="2" {{ $question['rating_scale'] == 2 ? 'selected' : '' }}>
                                        Smiley Rating (0-10)
                                    </option>
                                    <option value="3" {{ $question['rating_scale'] == 3 ? 'selected' : '' }}>
                                        Emoji Rating (0-10)
                                    </option>
                                </select>

                                <label style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                                    <input type="checkbox"
                                        wire:change="updateNPSReverseRating({{ $index }}, $event.target.checked)"
                                        {{ $question['rating_design'] ?? false ? 'checked' : '' }}>
                                    Reverse Rating
                                </label>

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
                        @elseif (in_array($question['type'], ['mcq', 'radio']))
                            <div class="p-4 border rounded-lg shadow-sm">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    @foreach ($question['options'] as $optionIndex => $option)
                                        <div class="border p-3 rounded-lg shadow-sm relative bg-gray-50">
                                            {{-- Remove Button --}}
                                            @if ($optionIndex > 1)
                                                <button type="button"
                                                    class="absolute top-2 right-2 text-red-600 hover:text-red-800 text-sm"
                                                    wire:click="removeOption({{ $index }}, {{ $optionIndex }})"
                                                    title="Remove Option">✖</button>
                                            @endif

                                            {{-- Option Text --}}
                                            <input type="text"
                                                class="w-full mt-1 p-2 border rounded focus:outline-none focus:ring focus:ring-blue-200"
                                                wire:model="questions.{{ $index }}.options.{{ $optionIndex }}.text"
                                                placeholder="Option text">

                                            {{-- Image Upload --}}
                                            <div class="mt-3">
                                                @if (!empty($option['image']))
                                                    <div class="mb-2">
                                                        <img src="{{ is_object($option['image']) ? $option['image']->temporaryUrl() : (Str::startsWith($option['image'], 'http') ? $option['image'] : asset('storage/' . $option['image'])) }}"
                                                            style="max-width: 100px; height: auto; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;"
                                                            alt="Option Image">
                                                    </div>
                                                @endif

                                                <input type="file"
                                                    wire:model="questions.{{ $index }}.options.{{ $optionIndex }}.image"
                                                    class="block w-full text-sm text-gray-700">
                                                @error("questions.$index.options.$optionIndex.image")
                                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-4">
                                    <button type="button"
                                        class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded transition"
                                        wire:click="addOption({{ $index }})">➕ Add Option</button>
                                </div>
                            </div>
                        @elseif ($question['type'] === 'rating')
                            <div>
                                <label class="block font-semibold">Select Scale:</label>
                                <select class=""
                                    wire:change="updateRatingScale({{ $index }}, $event.target.value)">
                                    <option value="5" {{ $question['rating_scale'] == 5 ? 'selected' : '' }}>1-5
                                    </option>
                                    <option value="10" {{ $question['rating_scale'] == 10 ? 'selected' : '' }}>1-10
                                    </option>
                                </select>

                                <label class="block mt-3 font-semibold">Select Design:</label>
                                <select wire:change="updateRatingDesign({{ $index }}, $event.target.value)"
                                    class="">
                                    <option value="buttons"
                                        {{ $question['rating_design'] == 'buttons' ? 'selected' : '' }}>Buttons
                                    </option>
                                    <option value="slider"
                                        {{ $question['rating_design'] == 'slider' ? 'selected' : '' }}>
                                        Slider</option>
                                    <option value="stars"
                                        {{ $question['rating_design'] == 'stars' ? 'selected' : '' }}>
                                        Stars</option>
                                </select>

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
                            <div class="mt-2">
                                <h4 class="font-semibold">Rows</h4>
                                @foreach ($question['rows'] as $rowIndex => $row)
                                    <div class="flex items-center gap-2 mb-2">
                                        <input type="text" class="p-2 border rounded"
                                            wire:model="questions.{{ $index }}.rows.{{ $rowIndex }}"
                                            placeholder="Enter row name">
                                        @if ($rowIndex > 0)
                                            <button type="button" class="text-red-500"
                                                wire:click="removeMatrixRow({{ $index }}, {{ $rowIndex }})">❌</button>
                                        @endif
                                    </div>
                                @endforeach
                                <button type="button" class="px-4 py-2 bg-green-500 rounded"
                                    wire:click="addMatrixRow({{ $index }})">➕</button>

                                <h4 class="font-semibold mt-4">Columns</h4>
                                @foreach ($question['columns'] as $colIndex => $col)
                                    <div class="flex items-center gap-2 mb-2">
                                        <input type="text" class="p-2 border rounded"
                                            wire:model="questions.{{ $index }}.columns.{{ $colIndex }}"
                                            placeholder="Enter column name">
                                        @if ($colIndex > 0)
                                            <button type="button" class="text-red-500"
                                                wire:click="removeMatrixColumn({{ $index }}, {{ $colIndex }})">❌</button>
                                        @endif
                                    </div>
                                @endforeach
                                <button type="button" class="px-4 py-2 bg-green-500 rounded"
                                    wire:click="addMatrixColumn({{ $index }})">➕</button>
                            </div>
                        @elseif ($question['type'] === 'input')
                            <input type="text" class="w-full p-2 border rounded mt-2"
                                wire:model="questions.{{ $index }}.input" placeholder="Enter Input">
                        @elseif ($question['type'] === 'file')
                            <input type="file" class="w-full p-2 border rounded mt-2">
                        @elseif ($question['type'] === 'text')
                            <textarea class="w-full p-2 border rounded mt-2" wire:model="questions.{{ $index }}.text"
                                placeholder="Enter Text Here .........."></textarea>
                        @elseif ($question['type'] === 'datetime')
                            <input type="datetime-local" class="w-full border rounded mt-2"
                                wire:model="questions.{{ $index }}.datetime">
                        @endif

                        <button type="button" class="remove-btn mt-2 text-red-500"
                            wire:click="removeQuestion({{ $index }})" title="Remove Question"> ❌
                        </button>
                    </div>
                @endforeach

                @if ($questions)
                    <button type="submit" class="btn-primary save-button">Save Survey</button>
                @else
                    <h3>Please select Question to create Survey</h3>
                @endif
            </form>
        </div>
    </div>
</div>
