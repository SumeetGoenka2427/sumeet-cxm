<div>
    <style>
        .tableDiv {
            max-height: 400px;
            overflow-y: auto;
        }

        .table-body {
            max-height: calc(5 * 40px);
            overflow-y: auto;
        }
    </style>
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">

                </div>
                <livewire:date-filter :filters="['survey', 'year', 'month']" />
            </div>

            <div class="cardBox mb-3">
                <h3 class="fs-6 fw-bold  mb-4">NPS at one Glance - Onboarding (ONPS)</h3>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-7 fw-semibold  mb-3">Month - on - Month NPS and Response</h3>
                    <div class="dropdown ">
                        <button class="bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img src="{{ asset('dashboard-img/dropdown.svg') }}" alt="" width="30"
                                height="30">
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Download Table</a></li>
                            <li><a class="dropdown-item" href="#">Take Snapshot</a></li>
                        </ul>
                    </div>
                </div>

                <div class="row px-md-1  mb-3">
                    <div class="col-md-6 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            @if (!empty($npsData))
                                <livewire:charts.chart-component :chart-data="$npsData" :chart-type="'column'"
                                    title="Month Wise NPS" x-axis="month" y-axis="nps_score" lable="month"
                                    score="nps_score" wire:key="{{ md5(json_encode($npsData)) }}" />
                            @else
                                <p class="text-center">No data available for the selected filters.</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 px-md-2">
                        <div class="table-responsive tableDiv">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">Month</th>
                                        <th class="text-center">Triggered</th>
                                        <th class="text-center">Responses </th>
                                        <th class="text-center">Responses % </th>
                                        <th class="text-center">NPS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($npsData as $data)
                                        <tr>
                                            <td class="text-center">{{ $data['month'] }}</td>
                                            <td class="text-center">{{ $data['triggered_count'] }}</td>
                                            <td class="text-center">{{ $data['response_count'] }}</td>
                                            <td class="text-center">{{ $data['response_percentage'] }}%</td>
                                            <td class="text-center">{{ $data['nps_score'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-7 fw-semibold m-0">Region Wise NPS & Response - Sep' 24</h3>
                    <div class="dropdown ">
                        <button class="bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img src="{{ asset('dashboard-img/dropdown.svg') }}" alt="" width="30"
                                height="30">
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Download Table</a></li>
                            <li><a class="dropdown-item" href="#">Take Snapshot</a></li>
                        </ul>
                    </div>
                </div>
                <div class="row px-md-1 mb-3">
                    <div class="col-md-6 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            @if (!empty($regionData))
                                <livewire:charts.chart-component :chart-data="$regionData" :chart-type="'column'"
                                    title="Month Wise NPS" x-axis="month" y-axis="nps_score" lable="region"
                                    score="nps_score" wire:key="{{ md5(json_encode($regionData)) }}" />
                            @else
                                <p class="text-center">No data available for the selected filters.</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 px-md-2">
                        <div class="table-responsive tableDiv">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">Zone</th>
                                        <th class="text-center">Triggered</th>
                                        <th class="text-center">Responses </th>
                                        <th class="text-center">Responses % </th>
                                        <th class="text-center">NPS</th>
                                    </tr>
                                </thead>
                                <tbody class="table-body">
                                    @foreach ($regionData as $data)
                                        <tr>
                                            <td class="text-center">{{ $data['region'] }}</td>
                                            <td class="text-center">{{ $data['triggered_count'] }}</td>
                                            <td class="text-center">{{ $data['response_count'] }}</td>
                                            <td class="text-center">{{ $data['response_percentage'] }}%</td>
                                            <td class="text-center">{{ $data['nps_score'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-7 fw-semibold m-0">YTD</h3>
                    <div class="dropdown ">
                        <button class="bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img src="{{ asset('dashboard-img/dropdown.svg') }}" alt="" width="30"
                                height="30">
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Download Table</a></li>
                            <li><a class="dropdown-item" href="#">Take Snapshot</a></li>
                        </ul>
                    </div>
                </div>

                <div class="row px-md-1 mb-3">
                    <div class="col-md-6 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            @if (!empty($surveyData))
                                <livewire:charts.chart-component :chart-data="$surveyData" :chart-type="'pie'"
                                    title="Month Wise NPS" x-axis="month" y-axis="nps_score" lable="survey"
                                    score="nps_score" wire:key="{{ md5(json_encode($surveyData)) }}" />
                            @else
                                <p class="text-center">No data available for the selected filters.</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 px-md-2">
                        <div class="table-responsive tableDiv">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="text-center">Product</th>
                                        <th class="text-center">Triggered</th>
                                        <th class="text-center">Response</th>
                                        <th class="text-center">Response %</th>
                                        <th class="text-center">NPS</th>
                                    </tr>
                                </thead>
                                <tbody class="table-body">
                                    @foreach ($surveyData as $data)
                                        <tr>
                                            <td class="text-center">{{ $data['survey'] }}</td>
                                            <td class="text-center">{{ $data['triggered_count'] }}</td>
                                            <td class="text-center">{{ $data['response_count'] }}</td>
                                            <td class="text-center">{{ $data['response_percentage'] }}%</td>
                                            <td class="text-center">{{ $data['nps_score'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-7 fw-semibold m-0">State Wise NPS Score <p class="fs-8 m-0"> (> 50 responses are
                            considered to show state wise scores)</p>
                    </h3>
                    <div class="dropdown ">
                        <button class="bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img src="{{ asset('dashboard-img/dropdown.svg') }}" alt="" width="30"
                                height="30">
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Download Table</a></li>
                            <li><a class="dropdown-item" href="#">Take Snapshot</a></li>
                        </ul>
                    </div>
                </div>

                <div class="row px-md-1">
                    <div class="col-md-7 px-md-2">
                        <!-- For TreeMap -->
                        @if (!empty($stateData))
                            <livewire:charts.chart-component :chart-data="$stateData" :chart-type="'treemap'" title="State Wise NPS"
                                x-axis="state" y-axis="nps_score" lable="state" score="nps_score"
                                wire:key="{{ md5(json_encode($stateData)) }}" />
                        @else
                            <p class="text-center">No data available for the selected filters.</p>
                        @endif

                    </div>
                    <div class="col-md-5 px-md-2">
                        <div class="table-responsive tableDiv ">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>States</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">NPS</th>
                                    </tr>
                                </thead>
                                <tbody class="table-body">
                                    @foreach ($stateData as $data)
                                        <tr>
                                            <td class="text-center">{{ $data['state'] }}</td>
                                            <td class="text-center">{{ $data['response_count'] }}</td>
                                            <td class="text-center">{{ $data['nps_score'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
