<div>
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">

                </div>
                <livewire:date-filter :filters="['survey', 'month', 'year']" />
            </div>
            <div class="row mb-3  px-md-1 scrollSection" id="summarySection">
                <div class="col-md-3 px-md-2">
                    <div class="cardBox countResponase h-100">
                        <figure class="m-0 position-absolute end-0 top-0">
                            <img src="{{ asset('dashboard-img/contactresponded.svg') }}" alt="survey-invitations"
                                width="70">
                        </figure>
                        <p>Data Triggered</p>
                        <div class="row">
                            <div class="col-6">
                                <b class="border-end-0">{{ $npsData['triggered_count'] }}</b>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 px-md-2">
                    <div class="cardBox countResponase h-100">
                        <figure class="m-0 position-absolute end-0 top-0">
                            <img src="{{ asset('dashboard-img/survey-invitations.svg') }}" alt="survey-invitations"
                                width="70">
                        </figure>
                        <p>Response Received</p>
                        <div class="row">
                            <div class="col-6">
                                <b class="border-end-0">{{ $npsData['response_count'] }}</b>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 px-md-2">
                    <div class="cardBox countResponase h-100">
                        <figure class="m-0 position-absolute end-0 top-0">
                            <img src="{{ asset('dashboard-img/percentage-response.svg') }}" alt="survey-invitations"
                                width="70">
                        </figure>
                        <p>% Response</p>
                        <div class="row">
                            <div class="col-6">
                                <b class="border-end-0">{{ $npsData['response_percentage'] }}%</b>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 px-md-2">
                    <div class="cardBox countResponase p-2 h-100">
                        <figure class="m-0 position-absolute end-0 top-0">
                            <img src="{{ asset('dashboard-img/nps-score.svg') }}" alt="survey-invitations"
                                width="70">
                        </figure>
                        <p>NPS Score</p>
                        <div class="row">
                            <div class="col-6">
                                <b class="border-end-0">{{ $npsData['nps_score'] }}</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="scrollSection" id="npsScoreSection">
                    <div class="row px-md-1">
                        <div class="col-md-6 px-md-2">
                            <h3 class="fs-6 fw-bold mb-3">Product Wise NPS Score</h3>
                            <div class="table-responsive tableDiv">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            @foreach ($timePeriods as $timePeriod)
                                                <th colspan="2" class="text-center fw-bold pb-0">{{ $timePeriod }}
                                                </th>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <th class="text-center pt-1">Product</th>
                                            @foreach ($timePeriods as $timePeriod)
                                                <th class="text-center pt-1">Response</th>
                                                <th class="text-center pt-1">NPS</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($productWiseData as $productData)
                                            <tr>
                                                <td class="text-center">
                                                    <a href="javascript:void(0);"
                                                        class="tdLink">{{ $productData['name'] }}</a>
                                                </td>
                                                <td class="text-center">
                                                    {{ number_format($productData['last_month']['response_count'] ?? 0) }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $productData['last_month']['nps_score'] ?? '-' }}
                                                </td>
                                                <td class="text-center">
                                                    {{ number_format($productData['previous_month']['response_count'] ?? 0) }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $productData['previous_month']['nps_score'] ?? '-' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6 px-md-2">
                            <h3 class="fs-6 fw-bold mb-3">Region Wise NPS Score</h3>
                            <div class="table-responsive tableDiv">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th colspan="2" class="text-center fw-bold pb-0">Last Month</th>
                                            <th colspan="2" class="text-center fw-bold pb-0">Current Month</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center pt-1">Region</th>
                                            <th class="text-center pt-1">Response</th>
                                            <th class="text-center pt-1">NPS</th>
                                            <th class="text-center pt-1">Response</th>
                                            <th class="text-center pt-1">NPS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($regionWiseData as $regionData)
                                            @php
                                                $monthlyData = array_values($regionData['monthly_data']);
                                                $lastMonth = $monthlyData[0] ?? [];
                                                $currentMonth = $monthlyData[1] ?? [];
                                            @endphp
                                            <tr>
                                                <td class="text-center">{{ $regionData['region'] }}</td>
                                                <td class="text-center">
                                                    {{ number_format($lastMonth['response_count'] ?? 0) }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $lastMonth['nps_score'] ?? '-' }}
                                                </td>
                                                <td class="text-center">
                                                    {{ number_format($currentMonth['response_count'] ?? 0) }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $currentMonth['nps_score'] ?? '-' }}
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

            <livewire:trend-chart />
        </div>
    </div>
</div>
