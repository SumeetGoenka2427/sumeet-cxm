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

            </div>
            <livewire:date-filter :filters="['survey', 'year', 'month']" />
        </div>

        <div class="container-fluid">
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
                            <div id="wheelerLoan" style="height: 260px;"></div>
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
                            <div id="regionWise" style="height: 260px;"></div>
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
                    <div class="col-md-12 px-md-2">
                        <div class="table-responsive tableDiv ">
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
                        <div id="regionMap" style="width: 100%;height: 400px;"></div>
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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://code.highcharts.com/maps/highmaps.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script>
        Highcharts.chart('wheelerLoan', {
            chart: {
                backgroundColor: 'transparent'
            },
            title: {
                text: null,
            },
            credits: false,
            xAxis: [{
                categories: @json($npsData->pluck('month'))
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
                data: @json($npsData->pluck('response_percentage')),
                color: '#FFBA00'
            }, {
                name: 'NPS Score',
                type: 'line',
                data: @json($npsData->pluck('nps_score')),
                color: '#2BA0D6',
            }],
            plotOptions: {
                series: {
                    point: {
                        events: {
                            click: function() {
                                var region = this.category;
                                openModal(region);
                            }
                        }
                    }
                }
            }
        });


        Highcharts.chart('regionWise', {
            chart: {
                backgroundColor: 'transparent' // Optional: Set background to transparent
            },
            title: {
                text: null,
            },
            credits: false,
            xAxis: [{
                categories: @json($regionData->pluck('region'))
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
                    text: 'Response Count',
                },
                opposite: true,
                labels: {
                    enabled: true,
                    format: '{value}%', // Format percentage values
                },
            }],
            tooltip: {
                shared: true
            },
            series: [{
                name: 'Response Count',
                type: 'column',
                yAxis: 1,
                data: @json($regionData->pluck('response_count')),
                color: '#FFBA00'
            }, {
                name: 'NPS Score',
                type: 'line',
                data: @json($regionData->pluck('nps_score')),
                color: '#2BA0D6',
            }],
            plotOptions: {
                series: {
                    point: {
                        events: {
                            click: function() {
                                var region = this.category;
                                openModal(region); // Call modal on region click
                            }
                        }
                    }
                }
            }
        });

    </script>

    <script src="https://www.amcharts.com/lib/4/core.js"></script>
    <script src="https://www.amcharts.com/lib/4/maps.js"></script>
    <script src="https://www.amcharts.com/lib/4/geodata/india2019High.js"></script>
    <script src="https://www.amcharts.com/lib/4/themes/animated.js"></script>

    <script>
        am4core.useTheme(am4themes_animated);

        var chart3 = am4core.create("regionMap", am4maps.MapChart);

        chart3.seriesContainer.draggable = false;
        chart3.seriesContainer.resizable = false;
        chart3.chartContainer.wheelable = false;

        chart3.geodata = am4geodata_india2019High;

        var polygonSeries = chart3.series.push(new am4maps.MapPolygonSeries());

        let mapData = @json($stateData);
        let stateCodes = @json(config('constants.stateMap'));

        let transformedData = mapData
            .map(data => {

                const normalizedState = data.state.trim().replace(/\s+/g, ' ').toLowerCase().replace(/\b\w/g, char => char.toUpperCase());

                const stateCode = stateCodes[normalizedState];

                if (!stateCode) return null;

                return {
                    id: stateCode,
                    state: normalizedState,
                    nps: parseFloat(data.nps_score),
                    responses: data.response_count,
                    color: getHeatmapColor(parseFloat(data.nps_score)),
                };
            })
            .filter(data => data !== null);


        polygonSeries.useGeodata = true;
        polygonSeries.data = transformedData;

        let polygonTemplate = polygonSeries.mapPolygons.template;
        polygonTemplate.propertyFields.fill = "color";
        polygonTemplate.tooltipText = "{state}\nNPS: {nps}\nResponses: {responses}";
        polygonTemplate.nonScalingStroke = true;
        polygonTemplate.strokeWidth = 0.5;

        let hs = polygonTemplate.states.create("hover");
        hs.properties.fill = am4core.color("#0066FF"); //Blue

        function getHeatmapColor(nps) {
            if (nps >= 60) return "rgba(0, 128, 0, 0.8)"; // Green
            if (nps >= 50) return "rgba(255, 165, 0, 0.8)"; // Amber
            return "rgba(255, 0, 0, 0.8)"; // Red
        }
    </script>

</div>
