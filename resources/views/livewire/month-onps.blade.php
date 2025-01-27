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
    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">
                <!-- Add content here if needed -->
            </div>
            <livewire:date-filter :filters="['survey', 'month', 'year']" />
        </div>

        <div class="container-fluid">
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
                                <div id="{{ Str::slug($region, '_') }}Chart" style="height: 260px;">
                                    <!-- Placeholder for Region Chart -->
                                </div>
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

    <!-- Scripts -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>

    <!-- Charts Initialization -->
    @foreach ($finalRegionData as $region => $regionData)
        <script>
            Highcharts.chart('{{ Str::slug($region, '_') }}Chart', {
                chart: {
                    backgroundColor: 'transparent'
                },
                title: {
                    text: '{{ $region }} Region',
                },
                credits: false,
                xAxis: [{
                    categories: @json(array_column($regionData['monthly_data'], 'month')),
                }],
                yAxis: [{
                    gridLineWidth: 0,
                    labels: {
                        enabled: true,
                    },
                    title: {
                        text: 'NPS Score',
                    },
                }, {
                    gridLineWidth: 0,
                    title: {
                        text: '% Response',
                    },
                    opposite: true,
                    labels: {
                        enabled: true,
                        format: '{value}%',
                    },
                }],
                tooltip: {
                    shared: true
                },
                series: [{
                    name: '% Response',
                    type: 'column',
                    yAxis: 1,
                    data: @json(array_column($regionData['monthly_data'], 'response_count')),
                    color: '#FFBA00'
                }, {
                    name: 'NPS Score',
                    type: 'line',
                    data: @json(array_column($regionData['monthly_data'], 'nps_score')),
                    color: '#2BA0D6'
                }],
                plotOptions: {
                    series: {
                        point: {
                            events: {
                                click: function() {
                                    var month = this.category;
                                    openModal(month, '{{ $region }}');
                                }
                            }
                        }
                    }
                }
            });
        </script>
    @endforeach

</div>
