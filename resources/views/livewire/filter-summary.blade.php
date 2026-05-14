<div class="container">
    @livewire('survey.survey-sidebar', ['campaignId' => $campaignId])
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')

        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <h2 class="fs-5 mb-0">Deep Dive Analysis</h2>
        </div>

        <div class="cardBox mb-3 ">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 fw-semibold">Filters</h6>
            </div>
            <div class="filter-card">
                <div class=" surveyForm">
                    @if (!empty($errorMessage))
                        <span class="text-danger small">
                            {{ $errorMessage }}
                        </span>
                    @endif
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control form-control-sm" wire:model="start_date">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control form-control-sm" wire:model="end_date">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Group By Filters</label>
                            <select class="form-select form-select-sm" wire:model="groupFilter"
                                wire:change="applyFilters">
                                <option value="">Select Group Filter</option>
                                @foreach ($filterData as $id => $value)
                                    <option value="{{ $id }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        @foreach (collect($filters)->sortBy('level') as $filter)
                            @php
                                $selectedGroupLevel = str_replace('filter_', '', $groupFilter);
                            @endphp

                            @if (!in_array($filter['level'], $hiddenLevels))
                                <div class="col-md-3">
                                    <label class="form-label">{{ $filter['label'] }}</label>
                                    <select class="form-select form-select-sm"
                                        wire:model.live="selected.{{ $filter['level'] }}" wire:change="applyFilters">
                                        <option value="">Select </option>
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
                <div class="d-flex gap-2 justify-content-end mt-2 pt-3 border-top">
                    <button class="btn btn-sm btn-primary px-3" wire:click="applyFilters" wire:loading.attr="disabled"
                        wire:target="applyFilters">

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
        <div class="cardBox mb-3">

            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 fw-semibold">NPS Summary</h6>
                @if ($isFilterSelected)
                    <button class="btn btn-sm btn-success" wire:click="downloadDeepDiveNpsSummaryExcel"
                        wire:loading.attr="disabled" wire:target="downloadDeepDiveNpsSummaryExcel"
                        style="padding: 5px 12px">

                        {{-- Normal State --}}
                        <span wire:loading.remove wire:target="downloadDeepDiveNpsSummaryExcel">
                            Export Excel
                        </span>

                        {{-- Loading State --}}
                        <span wire:loading wire:target="downloadDeepDiveNpsSummaryExcel">
                            <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                            Exporting...
                        </span>
                    </button>
                @endif
            </div>

            <div class="table-responsive tableDiv">

                @if ($isFilterSelected)
                    <div class="accordion summaryMainAccordion" id="mainAccordion">

                        @foreach ($tableResults as $pIndex => $parent)
                            @php
                                $parentId = 'parent-' . $pIndex;
                            @endphp

                            <div class="accordion-item mb-2">

                                {{-- PARENT BUTTON --}}
                                <button class="accordion-button collapsed fw-bold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-{{ $parentId }}"
                                    aria-expanded="false" aria-controls="collapse-{{ $parentId }}"
                                    wire:click="loadChildData({{ $parent['id'] }}, {{ $pIndex }})">

                                    <span class="fw-semibold"> {{ $parent['value'] }} </span>

                                    <span class="ms-auto small d-flex gap-2 align-items-center flex-wrap">
                                        <span class="badge-resolved d-flex align-items-center gap-1">
                                            <img src="{{ asset('survey-images/great-img6.svg') }}" alt=""
                                                width="15">
                                            Promoter: {{ $parent['promoterCount'] }}
                                        </span>

                                        <span class="badge-progress d-flex align-items-center gap-1">
                                            <img src="{{ asset('survey-images/okay-img6.svg') }}" alt=""
                                                width="15">
                                            Passive: {{ $parent['passiveCount'] }}
                                        </span>

                                        <span class="badge-urgent d-flex align-items-center gap-1">
                                            <img src="{{ asset('survey-images/terrible-img6.svg') }}" alt=""
                                                width="15">
                                            Detractor: {{ $parent['dectratorCount'] }}
                                        </span>

                                        <span class="fs-6 fw-bold text-purple ms-2">
                                            <b class="fw-medium fs-7 text-muted">NPS:</b> {{ $parent['npsScore'] }}
                                        </span>
                                    </span>

                                </button>

                                {{-- COLLAPSE BODY --}}
                                <div id="collapse-{{ $parentId }}" class="accordion-collapse collapse"
                                    aria-labelledby="heading-{{ $parentId }}" data-bs-parent="#mainAccordion"
                                    wire:ignore.self>

                                    <div class="accordion-body p-2 bg-white">

                                        {{-- LOADER WHEN CHILD IS LOADING --}}
                                        @if (!$parent['childLoaded'])
                                            <div class="text-center text-success fw-semibold">
                                                <span class="spinner-border spinner-border-sm me-2"
                                                    role="status"></span>
                                                Please wait while data loading ...
                                            </div>
                                        @endif

                                        {{-- CHILD TABLE --}}
                                        @if (!empty($parent['childDataSummary']))
                                            <div class="table-responsive tableDiv">
                                                <table class="table align-middle mb-0">
                                                    <tbody>

                                                        @foreach ($parent['childDataSummary'] ?? [] as $cIndex => $child)
                                                            @php
                                                                $childId = 'child-' . $pIndex . '-' . $cIndex;
                                                            @endphp

                                                            <tr class="table-primary">
                                                                <td colspan="5" class="p-0 border-0">

                                                                    {{-- CHILD BUTTON --}}
                                                                    <button
                                                                        class="btn w-100 text-start fw-medium px-3 py-3 fs-7 mb-2"
                                                                        data-bs-toggle="collapse"
                                                                        data-bs-target="#collapse-{{ $childId }}"
                                                                        aria-expanded="false"
                                                                        style="background:#f6f8f9; border:none;">

                                                                        <span
                                                                            class="fs-7">{{ $child['value'] }}</span>

                                                                        <span
                                                                            class="float-end d-flex align-items-center gap-2 small text-muted">
                                                                            <span>
                                                                                Promoter:
                                                                                <b
                                                                                    class="text-success fw-semibold">{{ $child['promoterCount'] }}</b>
                                                                            </span>
                                                                            |
                                                                            <span>
                                                                                Passive:
                                                                                <b
                                                                                    class="text-warning fw-semibold">{{ $child['passiveCount'] }}</b>
                                                                            </span>
                                                                            |
                                                                            <span>
                                                                                Dettractor:
                                                                                <b
                                                                                    class="text-danger fw-semibold">{{ $child['dectratorCount'] }}</b>
                                                                            </span>
                                                                            |
                                                                            <span>
                                                                                NPS:
                                                                                <b
                                                                                    class="text-purple fw-semibold fs-6">{{ $child['npsScore'] }}</b>
                                                                            </span>
                                                                        </span>

                                                                    </button>

                                                                    {{-- CHILD COLLAPSE --}}
                                                                    <div id="collapse-{{ $childId }}"
                                                                        class="collapse" wire:ignore.self>
                                                                        <div class="p-2">
                                                                            <div class="table-responsive tableDiv">
                                                                                <table class="table align-middle mb-0">
                                                                                    <thead>
                                                                                        <tr>
                                                                                            <th>City</th>
                                                                                            <th class="text-center">
                                                                                                Promoter</th>
                                                                                            <th class="text-center">
                                                                                                Passive</th>
                                                                                            <th class="text-center">
                                                                                                Detractor</th>
                                                                                            <th class="text-center">NPS
                                                                                            </th>
                                                                                        </tr>
                                                                                    </thead>

                                                                                    <tbody>
                                                                                        @foreach ($child['childDataSummary'] ?? [] as $city)
                                                                                            <tr>
                                                                                                <td>{{ $city['value'] }}
                                                                                                </td>
                                                                                                <td
                                                                                                    class="text-center">
                                                                                                    {{ $city['promoterCount'] }}
                                                                                                </td>
                                                                                                <td
                                                                                                    class="text-center">
                                                                                                    {{ $city['passiveCount'] }}
                                                                                                </td>
                                                                                                <td
                                                                                                    class="text-center">
                                                                                                    {{ $city['dectratorCount'] }}
                                                                                                </td>
                                                                                                <td
                                                                                                    class="text-center">
                                                                                                    <span
                                                                                                        class="badge-resolved">
                                                                                                        {{ $city['npsScore'] }}
                                                                                                    </span>
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endforeach

                                                                                        @if (empty($child['childDataSummary']))
                                                                                            <tr>
                                                                                                <td colspan="5"
                                                                                                    class="text-center text-muted">
                                                                                                    No city data
                                                                                                    available
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endif
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </td>
                                                            </tr>
                                                        @endforeach

                                                        @if (empty($parent['childDataSummary']))
                                                            <tr>
                                                                <td colspan="5" class="text-center text-muted">
                                                                    No child data available
                                                                </td>
                                                            </tr>
                                                        @endif

                                                    </tbody>
                                                </table>
                                            </div>
                                        @elseif($parent['childLoaded'])
                                            <div class="text-center text-danger fw-semibold">
                                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                                No Data Available !!
                                            </div>
                                        @endif


                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted ">
                        <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                        <h6 class="mb-0">No data found</h6>
                        <small>Please select filters to view the summary.</small>
                    </div>
                @endif

            </div>
        </div>
    </div>

</div>
