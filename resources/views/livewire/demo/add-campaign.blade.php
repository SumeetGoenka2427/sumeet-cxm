<div>
    <div class="container">
        @livewire('survey.survey-sidebar')

        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')

            {{-- Header --}}
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span id="greeting"></span>
                </div>

                {{-- <livewire:date-filter :filters="['survey', 'monthNew', 'dateRange']" /> --}}
            </div>

            {{-- Title --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold">
                    {{ $isEdit ? 'Edit Campaign' : 'Add Campaign' }}
                </h4>
            </div>

            {{-- Flash --}}
            @if (session()->has('message'))
                <div class="alert alert-success py-2">
                    {{ session('message') }}
                </div>
            @endif

            {{-- FORM CARD --}}
            <div class="card shadow-sm border-0 mb-4" wire:key="form-{{ $campaign_id ?? 'new' }}">
                <div class="card-body">

                    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'saveSurveys' }}">
                        <div class="row g-3">

                            {{-- Campaign Name --}}
                            <div class="col-md-4">
                                <label class="form-label">Campaign Name</label>
                                <input type="text" wire:model.defer="campaign_name"
                                    class="form-control @error('campaign_name') is-invalid @enderror"
                                    placeholder="Enter campaign name">

                                @error('campaign_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            {{-- Status --}}
                            <div class="col-md-2">
                                <label class="form-label">Status</label>
                                <select wire:model.defer="status" class="form-select">
                                    <option value="">Select</option>
                                    @foreach (config('constants.status') as $value => $type)
                                        <option value="{{ $value }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Survey Type</label>
                                <select wire:model.defer="surveyType" class="form-select">
                                    <option value="">Select</option>
                                    @foreach (config('constants.SURVEY_TYPE') as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Buttons --}}
                            <div class="col-md-2 d-flex align-items-end gap-2">
                                <button class="btn btn-primary w-100">
                                    {{ $isEdit ? 'Update' : 'Add' }}
                                </button>

                                @if ($isEdit)
                                    <button type="button" wire:click="resetForm" class="btn btn-secondary w-100">
                                        Cancel
                                    </button>
                                @endif
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            {{-- LIST CARD --}}
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Campaign List</h5>

                    <div class="table-responsive tableDiv2">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Campaign</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th width="140">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($campaigns as $index => $camp)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td class="fw-semibold">
                                            {{ $camp->campaign_name }}
                                        </td>

                                        <td>{{ $camp->type ?? '-' }}</td>

                                        <td>
                                            <span
                                                class="badge bg-{{ strtoLower(config('constants.status')[$camp->status]) == 'active' ? 'success' : 'secondary' }}">
                                                {{ config('constants.status')[$camp->status] }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($camp->created_at)->format('d M Y') }}
                                        </td>

                                        <td>
                                            <div class="d-flex gap-2">
                                                <button wire:click="edit({{ $camp->id }})"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Edit
                                                </button>
                                                <button wire:click="openModal({{ $camp->id }})"
                                                    class="btn btn-sm btn-outline-success">
                                                    Add survey
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">
                                            No campaigns found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
    @if ($showModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" style="max-width: 540px;">
                <div class="modal-content border-0 shadow-lg">

                    <div class="modal-header border-0 pb-2 px-4">
                        <div>
                            <h5 class="modal-title fw-semibold mb-1" style="font-size: 1.125rem;">Add Surveys</h5>
                            <p class="text-muted mb-0" style="font-size: 0.8125rem;">Select surveys to add to your
                                collection</p>
                        </div>
                        <button type="button" class="btn-close btn-sm" wire:click="closeModal"></button>
                    </div>

                    <div class="modal-body px-4 py-3">

                        <!-- Available Surveys (Chip Selection) -->
                        <div>
                            <label class="form-label text-uppercase text-muted fw-semibold mb-2"
                                style="font-size: 0.6875rem; letter-spacing: 0.5px;">Available Surveys</label>
                            <div class="available-surveys-container mb-3">

                                @forelse ($surveys as $id => $name)
                                    @php
                                        $isSelected = in_array(
                                            (int) $id,
                                            array_map('intval', $tempSelectedSurveys ?? []),
                                        );
                                    @endphp

                                    <button type="button"
                                        class="btn rounded-pill survey-chip {{ $isSelected ? 'btn-primary text-white' : 'btn-outline-secondary' }}"
                                        wire:click="toggleSurvey({{ $id }})">

                                        <i class="bi {{ $isSelected ? 'bi-check-circle' : 'bi-plus-circle' }}"></i>
                                        <span>{{ $name }}</span>
                                    </button>

                                @empty
                                    <p class="text-muted text-center py-4">No surveys available</p>
                                @endforelse

                            </div>

                            {{-- Filter Selection (only if surveys selected) --}}
                            @if (!empty($tempSelectedSurveys))
                                <div class="mt-3">
                                    <label class="form-label small text-muted mb-2">Select Filter for Survey</label>

                                    @foreach ($tempSelectedSurveys as $surveyId)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio"
                                                id="filter_{{ $surveyId }}" name="filterSurvey"
                                                wire:model="selectedFilterSurvey" value="{{ $surveyId }}">

                                            <label class="form-check-label" for="filter_{{ $surveyId }}">
                                                {{ $surveys[$surveyId] ?? 'Survey ' . $surveyId }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer border-0 bg-light pt-3 px-4" style="border-radius: 0 0 1rem 1rem;">
                        <button class="btn btn-light px-4 border" wire:click="closeModal"
                            style="font-size: 0.875rem; font-weight: 500;">
                            Cancel
                        </button>
                        <button class="btn btn-primary px-4" style="font-size: 0.875rem; font-weight: 500;"
                            wire:click="save" @if (empty($tempSelectedSurveys)) disabled @endif>
                            <i class="bi bi-check-circle" style="font-size: 0.8125rem;"></i> Add

                        </button>
                    </div>

                </div>
            </div>
        </div>

        <style>
            /* Selected chips container */
            .selected-chips-container {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                max-width: 100%;
            }

            .selected-chip {
                padding: 6px 12px;
                font-size: 0.8125rem;
                font-weight: 500;
                max-width: 100%;
                transition: all 0.2s ease;
            }

            .chip-text {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                max-width: 100%;
            }

            /* Available surveys container */
            .available-surveys-container {
                border: 1px solid #e5e7eb;
                background: #fafafa;
                border-radius: 8px;
                padding: 12px;
                max-height: 280px;
                overflow-y: auto;
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                align-content: flex-start;
            }

            .survey-chip {
                padding: 6px 16px;
                font-size: 0.8125rem;
                font-weight: 500;
                border-color: #d1d5db;
                color: #4b5563;
                transition: all 0.2s ease;
                white-space: nowrap;
                max-width: 100%;
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }

            .survey-chip span {
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .survey-chip:hover {
                background-color: #0d6efd !important;
                color: white !important;
                border-color: #0d6efd !important;
                transform: translateY(-1px);
                box-shadow: 0 2px 4px rgba(13, 110, 253, 0.2);
            }

            .modal-content {
                border-radius: 12px;
            }

            .badge:hover {
                box-shadow: 0 2px 8px rgba(13, 110, 253, 0.25);
            }

            /* Custom scrollbar */
            .available-surveys-container::-webkit-scrollbar {
                width: 5px;
            }

            .available-surveys-container::-webkit-scrollbar-track {
                background: transparent;
            }

            .available-surveys-container::-webkit-scrollbar-thumb {
                background-color: #d1d5db;
                border-radius: 10px;
            }

            .available-surveys-container::-webkit-scrollbar-thumb:hover {
                background-color: #9ca3af;
            }

            /* Button refinements */
            .btn-close {
                transition: transform 0.2s ease;
            }

            .btn-close:hover {
                transform: rotate(90deg);
            }

            .btn {
                border-radius: 8px;
            }

            .btn-primary:disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }

            /* Responsive adjustments */
            @media (max-width: 576px) {
                .modal-dialog {
                    max-width: 95% !important;
                    margin: 1rem auto;
                }

                .selected-chip,
                .survey-chip {
                    font-size: 0.75rem;
                }
            }
        </style>
    @endif
</div>
