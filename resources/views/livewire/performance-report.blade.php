<div>
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">
                </div>
                <livewire:date-filter :filters="['survey']" />
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold mb-0">{{ strtoupper($type) }} (Aug'24) |
                        <b class="text-success fw-semibold"> Top Performing
                            <img src="{{ asset('dashboard-img/top-performing.svg') }}" alt="" width="10">
                        </b>
                    </h3>
                    <div class="dropdown">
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
                <div class="table-responsive tableDiv mb-4">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="">Top Performing {{ strtoupper($type) }}</th>
                                <th class=""> Detractor</th>
                                <th class=""> Passive</th>
                                <th class=""> Promoter</th>
                                <th class=""> Total Response</th>
                                <th class=""> NPS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($perfromanceData['top_' . $type] as $asm => $data)
                                <tr>
                                    <td class="">{{ $asm }}</td>
                                    <td class="">{{ $data['detractors'] }}</td>
                                    <td class="">{{ $data['passives'] }}</td>
                                    <td class="">{{ $data['promoters'] }}</td>
                                    <td class="">{{ $data['total_responses'] }}</td>
                                    <td class="">{{ number_format($data['nps'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold mb-0">{{ strtoupper($type) }} (Aug'24) |
                        <b class="text-danger fw-semibold"> Bottom Performing
                            <img src="{{ asset('dashboard-img/bottom-performing.svg') }}" alt=""
                                width="10">
                        </b>
                    </h3>
                    <div class="dropdown">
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
                <div class="table-responsive tableDiv">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="">Bottom Performing {{ strtoupper($type) }}</th>
                                <th class=""> Detractor</th>
                                <th class=""> Passive</th>
                                <th class=""> Promoter</th>
                                <th class=""> Total Response</th>
                                <th class=""> NPS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($perfromanceData['bottom_' . $type] as $asm => $data)
                                <tr>
                                    <td class="">{{ $asm }}</td>
                                    <td class="">{{ $data['detractors'] }}</td>
                                    <td class="">{{ $data['passives'] }}</td>
                                    <td class="">{{ $data['promoters'] }}</td>
                                    <td class="">{{ $data['total_responses'] }}</td>
                                    <td class="">{{ number_format($data['nps'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
