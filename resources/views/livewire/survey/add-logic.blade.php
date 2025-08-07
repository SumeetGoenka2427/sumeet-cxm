<div>
    <div class="dashboardMain pt-10 ps-4">
        <div class="container-fluid">
            <div class="p-4 bg-white border rounded-lg mb-4 shadow">
                <h2 class="text-center fs-4 fw-bold mb-5">Add Logic</h2>

                <div class="controls mb-4">
                    <div class="mx-auto" style="max-width: 400px;">
                        <label for="question-select" class="form-label">Select Question:</label>
                        <select id="question-select" class="form-select" wire:change="loadQuestion"
                            wire:model="questionId">
                            @if (!empty($questions) && $questions->count())
                                @foreach ($questions as $q)
                                    <option value="{{ $q->id }}" {{ $q->id == $questionId ? 'selected' : '' }}>
                                        {{ $q->question }}
                                    </option>
                                @endforeach
                            @else
                                <option disabled>No questions available</option>
                            @endif

                        </select>
                    </div>
                </div>

                @if (!empty($currentQuestion))
                    <div class="text-center mb-4">
                        <span class="badge bg-info text-dark">
                            {{ ucfirst($currentQuestion->type ?? 'question') }}
                        </span>
                        <h3 id="current-question" class="fs-5 fw-semibold mt-2">
                            {{ $currentQuestion->question ?? 'No question found' }}
                        </h3>
                    </div>
                @endif


                <div id="options-container" class="mb-4">
                    @if (!empty($currentQuestion) && $currentQuestion->type === 'radio')
                        @php
                            // Define the input name here
                            $inputName = 'selectedOption_' . $currentQuestion->id;
                        @endphp

                        <div class="d-flex justify-content-center">
                            <div class="w-100" style="max-width: 500px;">
                                <div class="row g-3">
                                    @if (!empty($options) && count($options))
                                        @foreach ($options as $index => $data)
                                            <div class="col-6">
                                                <div class="form-check p-3 text-center border rounded h-100 
                                {{ $selectedOptionId == $data->id ? 'bg-primary text-white' : 'bg-light' }}"
                                                    wire:key="option-{{ $currentQuestion->id }}-{{ $data->id }}"
                                                    wire:click="selectOptionAndLoadLogic({{ $data->id }}, '{{ $data->option }}', '{{ $currentQuestion->type }}')"
                                                    style="cursor: pointer;">
                                                    <input class="form-check-input d-none" type="radio"
                                                        id="option{{ $currentQuestion->id }}_{{ $index }}"
                                                        name="{{ $inputName }}" value="{{ $data->id }}"
                                                        {{ $selectedOptionId == $data->id ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                        for="option{{ $currentQuestion->id }}_{{ $index }}">
                                                        {{ $index + 1 }}. {{ $data->option }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center text-muted">No options available.</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (!empty($currentQuestion) && $currentQuestion->type === 'nps')
                        @php
                            $npsOptions = [
                                ['label' => 'Promoter', 'range' => '9-10', 'color' => 'success'],
                                ['label' => 'Passive', 'range' => '7-8', 'color' => 'warning'],
                                ['label' => 'Detractor', 'range' => '0-6', 'color' => 'danger'],
                            ];
                        @endphp
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            @foreach ($npsOptions as $index => $opt)
                                @php
                                    $optionValue = $opt['label'] . '(' . $opt['range'] . ')';
                                @endphp
                                <div class="card border-{{ $opt['color'] }}" style="min-width: 180px;">
                                    <div class="card-body text-center">
                                        <input type="radio" class="form-check-input mb-2" name="nps"
                                            id="nps_{{ $index }}" value="{{ $optionValue }}"
                                            wire:click="loadLogicQuestion('{{ $optionValue }}', 'nps')"
                                            {{ $selectedOptionText === $optionValue ? 'checked' : '' }}>
                                        <label for="nps_{{ $index }}">
                                            <h5 class="text-{{ $opt['color'] }}">{{ $opt['label'] }}</h5>
                                            <small class="text-muted">{{ $opt['range'] }}</small>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if ($logicQuestion === true)
                    <div class="d-flex justify-content-center">
                        <div class="card border rounded shadow-sm mb-4" style="width: 100%; max-width: 600px;">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Choose Next Logic Question</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="logic-question-select" class="form-label fw-semibold">
                                        Logic Question <span class="text-danger">*</span>
                                    </label>
                                    <select id="logic-question-select" class="form-select mb-3"
                                        wire:model="selectedLogicQuestion" wire:change='nextQuestionListing'>
                                        <option value="">-- Please select a question --</option>
                                        @foreach ($nextQuestionsListing as $q)
                                            <option value="{{ $q->id }}"
                                                {{ $selectedLogicQuestion == $q->id ? 'selected' : null }}>
                                                {{ $q->question }}:<strong>{{ $q->type }}</strong>
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="logic-required-select" class="form-label fw-semibold">
                                        Required <span class="text-danger">*</span>
                                    </label>
                                    <select id="logic-required-select" class="form-select" wire:model="selectRequired">
                                        <option value="">-- Please select --</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="d-flex justify-content-end">
                    <button class="btn btn-success btn-sm d-flex align-items-center gap-2" wire:click="submitLogic">
                        <i class="fas fa-check"></i> Submit
                    </button>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
                    <h3 class="fs-6 fw-bold m-0">Logic Questions Listing</h3>
                </div>
                <div class="px-md-2">
                    <div class="table-responsive tableDiv h-100">
                        <table class="table bordered-table">
                            <thead>
                                <tr>
                                    <th class="text-center border">S. No.</th>
                                    <th class="text-center border">Question</th>
                                    <th class="text-center border">When select Option</th>
                                    <th class="text-center border">Jump to Next Question</th>
                                    <th class="text-center border">Answer Required</th>
                                    <th class="text-center border">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($questionIndex as $data)
                                    <tr>
                                        <td class="text-center border">{{ $loop->iteration }}</td>
                                        <td class="text-center border">{{ $data->question->question }}</td>
                                        <td class="text-center border">
                                            {{ $data->option->option ?? $data->trigger_option }}
                                        </td>
                                        <td class="text-center border">{{ $data->nextQuestion->question }}</td>
                                        <td class="text-center border">
                                            @if ($data->is_required)
                                                <span class="badge bg-success">Yes</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </td>
                                        <td class="text-center border">
                                            <button class="btn btn-danger btn-sm"
                                                wire:click="confirmDelete({{ $data->id }})"
                                                data-bs-toggle="tooltip" title="Delete this logic">
                                                <i class='fa fa-trash'></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No logic rules defined yet</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-hidden="true"
                        wire:ignore.self>
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Confirm Deletion</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to delete this Question Logic? This action cannot be
                                    undone.
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-danger"
                                        wire:click="deleteLogic">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:load', function() {
            Livewire.on('showDeleteConfirmation', () => {
                const modal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
                modal.show();
            });

            Livewire.on('hideDeleteConfirmation', () => {
                const modal = bootstrap.Modal.getInstance(document.getElementById(
                    'deleteConfirmationModal'));
                modal.hide();
            });

            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(t => new bootstrap.Tooltip(t));
        });
    </script>
</div>
