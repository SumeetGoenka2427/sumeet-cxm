<div class="survey-container">
    <h2>Survey List</h2>

    <div class="survey-card">
        <!-- Header -->
        <div class="survey-card-header">
            <h3><strong>Survey List</strong></h3>
            <div class="filters">
                <input type="text" class="search-input" placeholder="Search surveys..." wire:model.debounce.10ms="search"
                    wire:keyup="loadSurveys" />

                <select wire:model="filtPublished" wire:change="loadSurveys">
                    <option value="">All Surveys</option>
                    <option value="1">Published</option>
                    <option value="0">Unpublished</option>
                </select>

                <select wire:model="surveyType" wire:change="loadSurveys">
                    <option value="">Survey Type</option>
                    <option value="excel">Excel</option>
                    <option value="qr">QR Code</option>
                </select>

                <button wire:click="openModal" class="btn btn-primary">
                    Create Survey
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="survey-table-wrapper">
            <table class="survey-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Survey Name</th>
                        <th>Created At</th>
                        <th>Action</th>
                        <th>Configurations</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($surveys as $index => $survey)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $survey->name }}</td>
                            <td>{{ $survey->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('create-survey', ['surveyId' => base64_encode($survey->id)]) }}"
                                        class="btn btn-success">Edit</a>
                                    <a href="{{ route('survey-preview', ['surveyId' => base64_encode($survey->id)]) }}"
                                        class="btn btn-info">Preview</a>
                                    <a href="{{ route('survey-add-logic', ['surveyId' => base64_encode($survey->id)]) }}"
                                        class="btn btn-dark">Add Logic</a>
                                    <div class="custom-toggle ms-2">
                                        <input type="checkbox" id="toggle-{{ $survey->id }}"
                                            wire:click="published({{ $survey->id }})"
                                            @if ($survey->is_published == '1') checked @endif>
                                        <label for="toggle-{{ $survey->id }}"></label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('survey-other-config', ['surveyId' => base64_encode($survey->id)]) }}"
                                        class="btn btn-cyan ">Other Config</a>

                                    <button wire:click="openTemplateModal({{ $survey->id }})"
                                        class="btn btn-danger">Template</button>
                                    @if (!is_null($survey->type))
                                        <a href="{{ route('survey-type', ['surveyId' => base64_encode($survey->id)]) }}"
                                            class="btn btn-primary">Survey Type</a>
                                    @endif
                                    @if ($survey->is_multilingual == 1)
                                        <a href="{{ route('survey-language', ['surveyId' => base64_encode($survey->id)]) }}"
                                            class="btn btn-lang">Language Converter</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="no-data">No surveys available</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if ($showTemplateModal)
                <div class="custom-modal-overlay">
                    <div class="custom-modal-box">
                        <div class="modal-header">
                            <h5>Choose Template</h5>
                            <button class="btn-close" wire:click="closeTemplateModal">×</button>
                        </div>
                        <div class="modal-body text-center">
                            <label class="fw-bold mb-2">Choose Template:</label>
                            <select wire:model="selectedTemplate" class="w-full border rounded px-3 py-2">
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
            @endif

            @if ($showModal)
                <div class="custom-modal-overlay">
                    <div class="custom-modal-box">
                        <div class="modal-header" style="background:#004182; color:#fff;">
                            <h5>Create Survey</h5>
                            <button class="btn-close" wire:click="closeModal">×</button>
                        </div>
                        <div class="modal-body">
                            <input type="text" class="w-full border rounded px-3 py-2 mb-3" placeholder="Survey Name"
                                wire:model.defer="surveyName">

                            <div class="mt-3">
                                <label class="d-block">Do you want a detailed form page or language select page?</label>
                                <label class="me-3">
                                    <input type="radio" name="detailedPage" wire:model="detailedPage" value="1">
                                    Yes
                                </label>
                                <label>
                                    <input type="radio" name="detailedPage" wire:model="detailedPage" value="0">
                                    No
                                </label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" wire:click="closeModal">Cancel</button>
                            <button class="btn btn-success" wire:click="saveSurvey">Save</button>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
    <style>
        /* Overlay */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1050;
        }

        /* Modal Box */
        .modal-box {
            background: #fff;
            border-radius: 8px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            animation: fadeIn 0.3s ease-in-out;
        }

        /* Header */
        .modal-header {
            padding: 12px 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h5 {
            margin: 0;
            font-size: 18px;
        }

        .modal-header .btn-close {
            cursor: pointer;
            font-size: 20px;
            border: none;
            background: transparent;
        }

        /* Body */
        .modal-body {
            padding: 20px;
        }

        /* Footer */
        .modal-footer {
            padding: 12px 20px;
            border-top: 1px solid #ddd;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
    </style>
</div>
