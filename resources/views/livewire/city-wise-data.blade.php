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

            <div class="cardBox mb-3">
                <a href="{{ route('regionNps') }}" class="btn wiseNps mb-3">State Wise NPS</a>
                <h3 class="fs-6 fw-bold mb-3">City wise NPS & Response of {{ $stateName }}</h3>
                <div class="row px-md-1">
                    <div class="col-md-5 px-md-2">
                        <div class="table-responsive tableDiv">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>City</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">NPS</th>
                                        <th class="text-center">View</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($npsData as $data)
                                        <tr>
                                            <td>{{ $data['city'] }}</td>
                                            <td class="text-center">{{ number_format($data['response_count']) }}</td>
                                            <td class="text-center">{{ $data['nps_score'] }}</td>
                                            <td class="text-center">
                                                <button wire:click="viewCityDetails('{{ $data['city'] }}')"
                                                    class="eyeBtn">
                                                    <i class="bi bi-eye-fill"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-5 px-md-2">
                        <livewire:charts.chart-component :chart-data="$npsData->toArray()" :chart-type="$chartType" title="City-wise NPS"
                            lable="city" score="nps_score" />
                    </div>



                </div>
            </div>

            <!-- Metadata and Survey Rating Div -->
            @if ($cityDetails)
                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="fs-6 fw-bold mb-3">Customer Data for {{ $cityDetails['city'] }}</h3>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive tableDiv">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Branch</th>
                                        <th>Rating</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cityDetails['data'] as $data)
                                        <tr>
                                            <td>{{ $data->survey_response_id }}</td>
                                            <td>{{ $data->branch }}</td>
                                            <td>{{ $data->nps }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif


        </div>
    </div>
</div>
