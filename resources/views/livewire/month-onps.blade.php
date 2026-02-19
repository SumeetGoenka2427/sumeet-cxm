<div>
    <style>
        .tableDiv {
            max-height: 300px;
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
                    <!-- Add content here if needed -->
                </div>
                <livewire:date-filter :filters="['survey', 'month', 'year']" />
            </div>

            <div class="cardBox mb-3">
                @foreach ($finalRegionData as $region => $regionData)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="fs-6 fw-bold m-0">{{ $region }} Region</h3>
                        <div class="dropdown">
                            <button class="bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <img src="{{ asset('dashboard-img/dropdown.svg') }}" alt="Options" width="30"
                                    height="30">
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Download Table</a></li>
                                <li><a class="dropdown-item" href="#">Take Snapshot</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="row px-md-1 mb-3">
                        <!-- Chart Section -->
                        <div class="col-md-6 px-md-2">
                            <div class="border rounded-3 p-3 h-100">
                                @if (!empty($regionData['monthly_data']))
                                    <livewire:charts.chart-component :chart-data="$regionData['monthly_data']" :chart-type="'column'"
                                        title="Region Wise NPS" x-axis="month" y-axis="nps_score" lable="month"
                                        score="nps_score"
                                        wire:key="{{ md5(json_encode($regionData['monthly_data'])) }}" />
                                @else
                                    <p class="text-center">No data available for the selected filters.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Table Section -->
                        <div class="col-md-6 px-md-2">
                            <div class="table-responsive tableDiv">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Month</th>
                                            <th class="text-center">Triggered</th>
                                            <th class="text-center">Response %</th>
                                            <th class="text-center">Response</th>
                                            <th class="text-center">NPS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($regionData['monthly_data'] as $data)
                                            <tr>
                                                <td class="text-center">{{ $data['month'] }}</td>
                                                <td class="text-center">{{ $data['triggered_count'] }}</td>
                                                <td class="text-center">{{ $data['response_percentage'] }}%</td>
                                                <td class="text-center">{{ $data['response_count'] }}</td>
                                                <td class="text-center">{{ $data['nps_score'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>


</div>
