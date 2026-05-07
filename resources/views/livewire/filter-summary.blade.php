<div class="container">
    @livewire('survey.survey-sidebar', ['campaignId' => $campaignId])
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')

        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <h2 class="fs-5 mb-0">Deep Dive Analysis</h2>
        </div>

        <div class="cardBox p-3 mb-3 lw-filter-v1 mb-3">
            <style>
                .lw-filter-v1 label.form-label {
                    font-size: 12px;
                    font-weight: 600;
                    color: #374151;
                    margin-bottom: 4px;
                }

                .lw-filter-v1 .form-control,
                .lw-filter-v1 .form-select {
                    border-radius: 10px;
                    font-size: 13px;
                    padding: 6px 10px;
                    border: 1px solid #e5e7eb;
                    background-color: #f9fafb !important;
                    /* ✅ keep bootstrap icon */
                    transition: .2s;
                    min-height: 34px;
                }

                /* ✅ Fix dropdown icon + spacing */
                .lw-filter-v1 .form-select {
                    padding-right: 32px !important;
                    /* space for arrow */
                    background-position: right 10px center !important;
                    background-size: 14px 10px !important;
                }

                /* ✅ prevent squeezed labels */
                .lw-filter-v1 label.form-label {
                    font-size: 12px;
                    font-weight: 600;
                    color: #374151;
                    margin-bottom: 6px;
                    white-space: nowrap;
                }

                .lw-filter-v1 .form-control:focus,
                .lw-filter-v1 .form-select:focus {
                    outline: 0;
                    border-color: #6366f1;
                    background: #fff;
                    box-shadow: 0 0 0 3px rgba(99, 102, 241, .15);
                }

                .lw-filter-v1 .btn {
                    border-radius: 10px;
                    font-size: 13px;
                    font-weight: 600;
                    padding: 7px 16px;
                }

                .lw-filter-v1 .btn-primary {
                    background: linear-gradient(135deg, #6366f1, #4f46e5);
                    border: none;
                }

                .lw-filter-v1 .btn-primary:hover {
                    transform: translateY(-1px);
                    box-shadow: 0 6px 14px rgba(99, 102, 241, .25);
                }

                .lw-filter-v1 .btn-outline-secondary:hover {
                    background: #f3f4f6;
                }

                .lw-filter-v1 .spinner-border {
                    width: 14px;
                    height: 14px;
                }

                .lw-filter-v1 .row.g-2 {
                    row-gap: 10px !important;
                }
            </style>

            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 fw-semibold">Filters</h6>

            </div>
            <div class="filter-card">
                {{-- Date Range Section --}}
                <div class="p-3 bg-white">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-bold">Start Date</label>
                            <input type="date" class="form-control form-control-sm" wire:model="start_date">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-bold">End Date</label>
                            <input type="date" class="form-control form-control-sm" wire:model="end_date">
                        </div>
                    </div>
                </div>

                {{-- Filters Section --}}
                <div class="p-3 mb-3 bg-white">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small mb-1 fw-bold">Group Filter</label>
                            <select class="form-select form-select-sm" wire:model.live="groupFilter">
                                <option value="">Select Group Filter</option>
                                @foreach ($filterData as $id => $value)
                                    <option value="{{ $id }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>

                        @foreach (collect($filters)->sortBy('level') as $filter)
                            @php
                                $selectedGroupLevel = str_replace('filter_', '', $groupFilter);
                            @endphp

                            @if (!in_array($filter['level'], $hiddenLevels))
                                <div class="col-md-2">
                                    <label class="form-label small mb-1 fw-bold">{{ $filter['label'] }}</label>
                                    <select class="form-select form-select-sm"
                                        wire:model.live="selected.{{ $filter['level'] }}">
                                        <option value="">Select {{ $filter['label'] }}</option>
                                        @foreach ($filter['values'] as $id => $value)
                                            <option value="{{ $id }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Buttons Section --}}
                <div class="p-3 bg-white">
                    <div class="d-flex gap-2 justify-content-start">

                        <button class="btn btn-sm btn-primary px-3" wire:click="applyFilters"
                            wire:loading.attr="disabled" wire:target="applyFilters">

                            <span wire:loading.remove wire:target="applyFilters">
                                <i class="bi bi-check2"></i> Apply
                            </span>

                            <span wire:loading wire:target="applyFilters">
                                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                Applying...
                            </span>
                        </button>

                        <button class="btn btn-sm btn-outline-secondary px-3" wire:click="resetFilters"
                            wire:loading.attr="disabled" wire:target="resetFilters">

                            <span wire:loading.remove wire:target="resetFilters">
                                Reset
                            </span>

                            <span wire:loading wire:target="resetFilters">
                                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                Resetting...
                            </span>
                        </button>

                    </div>
                </div>
            </div>


            <div class="cardBox p-3 mt-4">

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="mb-0 fw-semibold">NPS Summary</h6>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Filter Name</th>
                                <th class="text-center">Promoter Count</th>
                                <th class="text-center">Passive Count</th>
                                <th class="text-center">Detractor Count</th>
                                <th class="text-center">NPS Score</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($tableResults as $result)
                                <tr>
                                    <td>{{ $result['value'] }}</td>
                                    <td class="text-center">{{ $result['promoterCount'] }}</td>
                                    <td class="text-center">{{ $result['passiveCount'] }}</td>
                                    <td class="text-center">{{ $result['dectratorCount'] }}</td>
                                    <td class="text-center"><span
                                            class="badge bg-success">{{ $result['npsScore'] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
