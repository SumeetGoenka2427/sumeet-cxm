<div class="p-6 bg-white rounded-lg shadow-md" style="padding-top:119px">
    <div class="container-fluid py-3">
        <h2 class="text-2xl font-bold mb-4 text-center">Survey: {{ $survey->name }}</h2>

        @if (empty($translations))
            <div class="p-4 border rounded shadow-sm mb-4 bg-light">
                <div class="mb-4 flex items-center gap-3">
                    <label class="font-semibold">Select Languages:</label>

                    <select multiple wire:model="selectedLanguages" class="form-select w-64">
                        @foreach ($availableLanguages as $lang => $name)
                            <option value="{{ $lang }}">{{ $name }}</option>
                        @endforeach
                    </select>

                    <button wire:click="translateQuestions" class="btn btn-primary px-4 py-2 rounded-md shadow mt-3">
                        Convert
                    </button>

                    <div wire:loading wire:target="translateQuestions"
                        class="flex items-center gap-2 text-blue-600 mt-1">
                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        <span>Translating...</span>
                    </div>
                </div>
            </div>
        @else
            {{-- Translation Controls for New Content --}}
            <div class="p-4 border rounded shadow-sm mb-4 bg-info bg-opacity-10 border-info">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 text-info">
                            <i class="fas fa-language me-2"></i>Translate New Content
                        </h6>
                        <small class="text-muted">
                            Translate any new questions or options that were added after the initial translation.
                            @php
                                $newQuestionCount = count($newContent['questions'] ?? []);
                                $newOptionCount = count($newContent['options'] ?? []);
                                $totalNew = $newQuestionCount + $newOptionCount;
                            @endphp
                            @if ($totalNew > 0)
                                <br><strong class="text-warning">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $totalNew }} new items need translation:
                                    {{ $newQuestionCount }} questions, {{ $newOptionCount }} options
                                </strong>
                            @else
                                <br><span class="text-success">
                                    <i class="fas fa-check-circle me-1"></i>All content is translated
                                </span>
                            @endif
                        </small>
                    </div>
                    <div class="d-flex gap-2">
                        <button wire:click="refreshContent" class="btn btn-outline-info btn-sm"
                            wire:loading.attr="disabled" wire:target="refreshContent">
                            <i class="fas fa-sync me-1"></i>
                            <span wire:loading.remove wire:target="refreshContent">Refresh</span>
                            <span wire:loading wire:target="refreshContent">
                                <span class="spinner-border spinner-border-sm me-1"></span>Refreshing...
                            </span>
                        </button>
                        @if ($totalNew > 0)
                            <button wire:click="autoTranslateNewOptions" class="btn btn-info btn-sm"
                                wire:loading.attr="disabled" wire:target="autoTranslateNewOptions">
                                <i class="fas fa-language me-1"></i>
                                <span wire:loading.remove wire:target="autoTranslateNewOptions">Translate Now</span>
                                <span wire:loading wire:target="autoTranslateNewOptions">
                                    <span class="spinner-border spinner-border-sm me-1"></span>Translating...
                                </span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endif



        @foreach ($translations as $lang => $data)
            <div class="p-4 border rounded shadow-sm mb-4 bg-light">
                <h4 class="text-2xl font-bold mb-4">Language: {{ $availableLanguages[$lang] }}</h4>

                <div class="table-responsive tableDiv h-100">
                    <table class="table bordered-table">
                        <thead>
                            <tr>
                                <th class="text-center border">S No.</th>
                                <th class="text-center border">Translated Question</th>
                                <th class="text-center border">Translated Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($questions as $q)
                                <tr>
                                    <td class="text-center border">{{ $loop->iteration }}</td>

                                    <td class="text-center border position-relative">
                                        @php
                                            $isNewQuestion = collect($newContent['questions'] ?? [])->contains(
                                                function ($item) use ($q, $lang) {
                                                    return $item['question_id'] == $q->id && $item['language'] == $lang;
                                                },
                                            );
                                        @endphp

                                        @if ($isNewQuestion)
                                            <div class="position-absolute top-0 end-0 mt-1 me-1">
                                                <span class="badge bg-warning text-dark"
                                                    title="New content - needs translation">
                                                    <i class="fas fa-exclamation-triangle"></i> NEW
                                                </span>
                                            </div>
                                        @endif

                                        <input type="text"
                                            wire:model.defer="translations.{{ $lang }}.questions.{{ $q->id }}"
                                            class="form-control text-center {{ $isNewQuestion ? 'border-warning' : '' }}"
                                            placeholder="{{ $isNewQuestion ? 'Auto-translate or enter manually' : '' }}" />
                                    </td>

                                    <td class="text-center border">
                                        <ul class="list-unstyled">
                                            @foreach ($q->options as $opt)
                                                @php
                                                    $isNewOption = collect($newContent['options'] ?? [])->contains(
                                                        function ($item) use ($opt, $lang) {
                                                            return $item['option_id'] == $opt->id &&
                                                                $item['language'] == $lang;
                                                        },
                                                    );
                                                @endphp

                                                <li class="mb-2 position-relative">
                                                    @if ($isNewOption)
                                                        <div class="position-absolute top-0 end-0 mt-1 me-1"
                                                            style="z-index: 10;">
                                                            <span class="badge bg-warning text-dark"
                                                                title="New option - needs translation">
                                                                <i class="fas fa-plus"></i> NEW
                                                            </span>
                                                        </div>
                                                    @endif

                                                    <input type="text"
                                                        wire:model.defer="translations.{{ $lang }}.options.{{ $opt->id }}"
                                                        class="form-control {{ $isNewOption ? 'border-warning' : '' }}"
                                                        placeholder="{{ $isNewOption ? 'Auto-translate or enter manually' : '' }}" />
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <button wire:click="saveLanguage('{{ $lang }}')" class="btn btn-success btn-sm">
                        Save
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
