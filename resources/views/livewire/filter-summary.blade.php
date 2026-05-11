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
                    @if ($errorMessage)
                        <div class="alert alert-danger py-2">
                            {{ $errorMessage }}
                        </div>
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
                            <label class="form-label">Group Filter</label>
                            <select class="form-select form-select-sm" wire:model="groupFilter"
                                wire:change="applyFilters">
                                <option value="">Select Group Filter</option>
                                @foreach ($filterData as $id => $value)
                                    <option value="{{ $id }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            @foreach (collect($filters)->sortBy('level') as $filter)
                                @php
                                    $selectedGroupLevel = str_replace('filter_', '', $groupFilter);
                                @endphp

                                @if (!in_array($filter['level'], $hiddenLevels))
                                    <div class="col-md-3">
                                        <label class="form-label">{{ $filter['label'] }}</label>
                                        <select class="form-select form-select-sm"
                                            wire:model.live="selected.{{ $filter['level'] }}"
                                            wire:change="applyFilters">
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
                </div>

                {{-- Buttons Section --}}
                <div class="d-flex gap-2 justify-content-center mt-2">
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
            </div>

            <div class="table-responsive tableDiv">

                @if ($isFilterSelected)
                    <div class="accordion summaryMainAccordion" id="mainAccordion">
                        @foreach ($tableResults as $pIndex => $parent)
                            @php
                                $parentId = 'parent-' . $pIndex;
                            @endphp

                            <div class="accordion-item mb-2">
                                <button class="accordion-button collapsed fw-bold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse-{{ $parentId }}"
                                    aria-expanded="false" aria-controls="collapse-{{ $parentId }}">

                                    <span class="text-decoration-underline text-primary"> {{ $parent['value'] }} </span>

                                    <span class="ms-auto small d-flex gap-2 align-items-center flex-wrap">
                                        <span class="badge-resolved">
                                            Promoter: {{ $parent['promoterCount'] }}
                                        </span>

                                        <span class="badge-progress">
                                            Passive: {{ $parent['passiveCount'] }}
                                        </span>

                                        <span class="badge-urgent">
                                            Detractor: {{ $parent['dectratorCount'] }}
                                        </span>

                                        <span class="badge-purple">
                                            NPS: {{ $parent['npsScore'] }}
                                        </span>
                                    </span>

                                </button>

                                <div id="collapse-{{ $parentId }}" class="accordion-collapse collapse"
                                    aria-labelledby="heading-{{ $parentId }}" data-bs-parent="#mainAccordion">

                                    <div class="accordion-body p-2">

                                        {{-- CHILD TABLE (STATES) --}}
                                        <div class="table-responsive tableDiv">
                                            <table class="table align-middle mb-0">
                                                <tbody>
                                                    @foreach ($parent['childDataSummary'] ?? [] as $cIndex => $child)
                                                        @php
                                                            $childId = 'child-' . $pIndex . '-' . $cIndex;
                                                        @endphp

                                                        <tr class="table-primary">
                                                            <td colspan="5" class="p-0">
                                                                <button
                                                                    class="btn w-100 text-start fw-medium px-3 py-3 fs-7"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#collapse-{{ $childId }}"
                                                                    aria-expanded="false"
                                                                    style="background:#f8fafc; border:none;">

                                                                    <span
                                                                        class="text-decoration-underline text-primary">
                                                                        {{ $child['value'] }}</span>

                                                                    <span class="float-end small text-muted">
                                                                        Promoter: <b
                                                                            class="text-success fw-semibold">{{ $child['promoterCount'] }}</b>
                                                                        |
                                                                        Passive: <b
                                                                            class="text-warning fw-semibold">{{ $child['passiveCount'] }}</b>
                                                                        |
                                                                        Dettractor: <b
                                                                            class="text-danger fw-semibold">{{ $child['dectratorCount'] }}</b>
                                                                        |
                                                                        NPS: <b
                                                                            class="text-purple fw-semibold">{{ $child['npsScore'] }}</b>
                                                                    </span>
                                                                </button>

<<<<<<< HEAD
                                                    <tr class="table-primary">
                                                        <td colspan="5" class="p-0">
                                                            <button
                                                                class="btn w-100 text-start fw-medium px-3 py-3 fs-7"
                                                                data-bs-toggle="collapse"
                                                                data-bs-target="#collapse-{{ $childId }}"
                                                                aria-expanded="false"
                                                                style="background:#f8fafc; border:none;">

                                                                {{ $child['value'] }}

                                                                <span class="float-end small text-muted">
                                                                    Promoter: <b
                                                                        class="text-success fw-semibold">{{ $child['promoterCount'] }}</b>
                                                                    |
                                                                    Passive: <b
                                                                        class="text-warning fw-semibold">{{ $child['passiveCount'] }}</b>
                                                                    |
                                                                    Dettractor: <b
                                                                        class="text-danger fw-semibold">{{ $child['dectratorCount'] }}</b>
                                                                    |
                                                                    NPS: <b
                                                                        class="text-purple fw-semibold">{{ $child['npsScore'] }}</b>
                                                                </span>
                                                            </button>

                                                            <div id="collapse-{{ $childId }}" class="collapse">
                                                                <div class="p-2">
                                                                    <div class="table-responsive tableDiv">
                                                                        <table class="table align-middle mb-0">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>City</th>
                                                                                    <th class="text-center">Promoter
                                                                                    </th>
                                                                                    <th class="text-center">Passive</th>
                                                                                    <th class="text-center">Detractor
                                                                                    </th>
                                                                                    <th class="text-center">NPS</th>
                                                                                </tr>
                                                                            </thead>

                                                                            <tbody>
                                                                                @foreach ($child['childDataSummary'] ?? [] as $city)
=======
                                                                <div id="collapse-{{ $childId }}"
                                                                    class="collapse">
                                                                    <div class="p-2">
                                                                        <div class="table-responsive tableDiv">
                                                                            <table class="table align-middle mb-0">
                                                                                <thead>
>>>>>>> b415b3692fab8bed3b2d30a071c52e62beaa768a
                                                                                    <tr>
                                                                                        <th>City</th>
                                                                                        <th class="text-center">Promoter
                                                                                        </th>
                                                                                        <th class="text-center">Passive
                                                                                        </th>
                                                                                        <th class="text-center">
                                                                                            Detractor
                                                                                        </th>
                                                                                        <th class="text-center">NPS
                                                                                        </th>
                                                                                    </tr>
                                                                                </thead>

                                                                                <tbody>
                                                                                    @foreach ($child['childDataSummary'] ?? [] as $city)
                                                                                        <tr>
                                                                                            <td>{{ $city['value'] }}
                                                                                            </td>
                                                                                            <td class="text-center">
                                                                                                {{ $city['promoterCount'] }}
                                                                                            </td>
                                                                                            <td class="text-center">
                                                                                                {{ $city['passiveCount'] }}
                                                                                            </td>
                                                                                            <td class="text-center">
                                                                                                {{ $city['dectratorCount'] }}
                                                                                            </td>
                                                                                            <td class="text-center">
                                                                                                <span
                                                                                                    class="badge bg-success">
                                                                                                    {{ $city['npsScore'] }}
                                                                                                </span>
                                                                                            </td>
                                                                                        </tr>
                                                                                    @endforeach

                                                                                    @if (empty($child['childDataSummary']))
                                                                                        <tr>
                                                                                            <td colspan="5"
                                                                                                class="text-center text-muted">
                                                                                                No city data available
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
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <h6 class="text-center"> No Data Found - Please Select Filters </h6>
                @endif
            </div>
        </div>
    </div>

</div>
