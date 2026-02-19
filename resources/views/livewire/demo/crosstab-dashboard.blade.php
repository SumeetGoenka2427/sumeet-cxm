<div>
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span id="greeting"></span>
                </div>
                <livewire:date-filter :filters="['survey', 'year', 'dateRange']" />
            </div>

            <div class="cardBox mb-3">

                <div class="d-flex justify-content-between space-x-4 mb-4">
                    <div class="row surveyForm">
                        <div class="col">
                            <label class="form-label">Row Field</label>
                            <select wire:model="rowField" class="form-select">
                                @foreach ($headers as $header)
                                    <option value="{{ trim($header) }}">{{ $header }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label">Column Field</label>
                            <select wire:model="columnField" class="form-select">
                                @foreach ($headers as $header)
                                    <option value="{{ trim($header) }}">{{ $header }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label">Metric</label>
                            <select wire:model="metricType" class="form-select">
                                <option value="NPS">NPS</option>
                                <option value="Count">Count</option>
                            </select>
                        </div>
                    <div class="col mt-auto mb-2 pb-1">
                        <button wire:click="generateCrosstab" class="btn btn-primary">
                            Generate Table
                        </button>
                    </div>
                    </div>
                </div>

                @if ($crosstab)
                    <div class="table-responsive tableDiv2">
                        @php
                            $allColumns = collect($crosstab)
                                ->flatMap(function ($cols) {
                                    return array_keys($cols);
                                })
                                ->unique()
                                ->sort()
                                ->values();
                        @endphp

                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="text-center">{{ $rowField }}</th>
                                    @foreach ($allColumns as $colKey)
                                        <th class="text-center">{{ $colKey }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($crosstab as $rowKey => $cols)
                                    <tr>
                                        <td class="text-center">{{ $rowKey }}</td>
                                        @foreach ($allColumns as $colKey)
                                            <td class="text-center">
                                                {{ $cols[$colKey] ?? '-' }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="d-flex align-items-center p-3 rounded shadow-sm mb-3"
                style="background-color: #fbe9ea; border-left: 5px solid #004182;">
                <i class="bi bi-grid-3x3-gap-fill fs-5 me-3" style="color: #004182;"></i>
                <div class="text-dark" style="font-size: 14px; line-height: 1.5;">
                    <strong>Cross Tab:</strong> use it just like an Excel pivot to perform deeper analysis.
                </div>
            </div>
        </div>
    </div>
</div>
