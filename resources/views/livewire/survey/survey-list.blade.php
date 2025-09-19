<div>
    <h2 class="text-2xl font-bold mb-4">Survey List</h2>

    <div class="" style="padding-top:76px">
        <div class="container-fluid">
            <!-- Modal -->
            <!-- Button to trigger modal -->
            <button class="btn btn-primary" wire:click="openModal">
                Create Survey
            </button>
            <!-- Survey Table -->
            <div class="mt-4">
                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border border-gray-300 px-4 py-2 text-left">#</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Survey Name</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Created At</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Action</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Configuartions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($surveys as $index => $survey)
                            <tr class="hover:bg-gray-100">
                                <td class="border border-gray-300 px-4 py-2">{{ $index + 1 }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $survey->name }}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    {{ $survey->created_at->format('d M Y') }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <div class="d-flex flex-wrap align-items-center gap-2">

                                        <a href="{{ route('create-survey', ['surveyId' => base64_encode($survey->id)]) }}"
                                            class="btn btn-success btn-sm">
                                            Edit Survey
                                        </a>

                                        <a href="{{ route('survey-preview', ['surveyId' => base64_encode($survey->id)]) }}"
                                            class="btn btn-info btn-sm">
                                            Preview Survey
                                        </a>

                                        <a href="{{ route('survey-add-logic', ['surveyId' => base64_encode($survey->id)]) }}"
                                            class="btn btn-dark btn-sm">
                                            Add Logic
                                        </a>
                                        <div class="custom-toggle ms-2">
                                            <input type="checkbox" id="toggle-{{ $survey->id }}"
                                                wire:click="published({{ $survey->id }})"
                                                @if ($survey->is_published == '1') checked @endif>
                                            <label for="toggle-{{ $survey->id }}"></label>
                                            <span
                                                class="status-text {{ $survey->is_published == '1' ? 'published' : 'not-published' }}">
                                                {{ $survey->is_published == '1' ? 'Published' : 'Not Published' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <div class="d-flex flex-wrap align-items-center gap-2">

                                        <a href="{{ route('survey-other-config', ['surveyId' => base64_encode($survey->id)]) }}"
                                            class="btn btn-sm"
                                            style="background-color:#17a2b8; color:white; border:none;">
                                            Other Configurations
                                        </a>
                                        @if (!is_null($survey->type))
                                            <a href="{{ route('survey-type', ['surveyId' => base64_encode($survey->id)]) }}"
                                                class="btn btn-sm"
                                                style="background-color:#007bff; color:white; border:none;">
                                                Survey Type
                                            </a>
                                        @endif

                                        <button type="button" class="btn btn-danger btn-sm"
                                            wire:click="openTemplateModal({{ $survey->id }})">
                                            Template
                                        </button>

                                        @if ($survey->is_multilingual == 1)
                                            <a href="{{ route('survey-language', ['surveyId' => base64_encode($survey->id)]) }}"
                                                class="btn btn-sm"
                                                style="background-color:#1b51b6; color:white; border:none;">
                                                Language Converter
                                            </a>
                                        @endif


                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center border border-gray-300 px-4 py-2">
                                    No surveys available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($showTemplateModal)
                <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-light">
                                <h5 class="modal-title">Choose Template</h5>
                                <button type="button" class="btn-close" wire:click="closeTemplateModal"></button>
                            </div>

                            <div class="modal-body text-center">
                                <label class="fw-bold mb-2">Choose Template:</label>
                                <select wire:model="selectedTemplate" class="form-select">
                                    <option value="">-- Select Template --</option>
                                    <option value="default">Default</option>
                                    <option value="template-2">Template 2</option>
                                </select>
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" wire:click="closeTemplateModal">Close</button>
                                <button class="btn btn-primary" wire:click="saveTemplate">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif



            <div class="modal fade @if ($showModal) show d-block @endif" tabindex="-1" role="dialog"
                @if ($showModal) style="background: rgba(0,0,0,0.5);" @endif>
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: #b41f2e; color: #fff;">
                            <h5 class="modal-title">Create Survey</h5>
                            <button type="button" class="btn-close" wire:click="closeModal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="text" class="w-full border rounded px-3 py-2 mb-3" placeholder="Survey Name"
                                wire:model.defer="surveyName">

                            <div class="mt-3">
                                <label class="form-label d-block">Do you want a detailed form page or language select
                                    page?</label>
                                <div>
                                    <label class="me-3">
                                        <input type="radio" name="detailedPage" wire:model="detailedPage"
                                            value="1">
                                        Yes
                                    </label>
                                    <label>
                                        <input type="radio" name="detailedPage" wire:model="detailedPage"
                                            value="0">
                                        No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" wire:click="closeModal">Cancel</button>
                            <button class="btn btn-success" wire:click="saveSurvey">Save</button>
                        </div>
                    </div>
                </div>
            </div>

            {{--  <!-- Modal -->
            @if ($showModal)
                <div class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
                    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
                        <h2 class="text-xl font-semibold mb-4">Create Survey</h2>

                        <input type="text" class="w-full border rounded px-3 py-2" placeholder="Survey Name"
                            wire:model.defer="surveyName">

                        <div class="mt-4 flex justify-end space-x-2">
                            <button class="px-4 py-2 bg-gray-300 rounded-lg" wire:click="closeModal">Cancel</button>
                            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg" wire:click="saveSurvey">
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            @endif  --}}

        </div>
    </div>

</div>
