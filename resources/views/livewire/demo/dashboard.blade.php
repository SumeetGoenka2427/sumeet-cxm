<div>
    <style>
        .tableDiv {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            position: sticky;
            top: 0;
            background: #f8f9fa;
            z-index: 10;
        }

        .zone-tabs .nav-link {
            padding: 8px 15px;
            font-size: 14px;
            border-radius: 20px;
            margin-right: 5px;
            color: #495057;
            border: 1px solid #dee2e6;
        }

        .zone-tabs .nav-link.active {
            background-color: #0d6efd;
            color: white;
            border-color: #0d6efd;
        }

        .cardBox {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .zone-content h5 {
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .btn-details {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 2px 8px;
            border-radius: 4px;
            color: #495057;
        }

        .btn-details:hover {
            background: #e9ecef;
        }
    </style>

    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">
                <span id="greeting"></span>
            </div>
            <livewire:date-filter :filters="['survey', 'month', 'year','dateRange']" />
        </div>
        <div class="container-fluid">
            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Region Wise NPS | All Products</h3>
                    <ul class="nav nav-pills m-0 zone-tabs" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#all-zones"
                                type="button">All Zones</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#north-zone"
                                type="button">North</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#south-zone"
                                type="button">South</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#east-zone"
                                type="button">East</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#west-zone"
                                type="button">West</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#central-zone"
                                type="button">Central</button>
                        </li>
                    </ul>
                </div>

                <div class="row align-items-center mt-4">
                    <div class="col-md-6 px-md-2 text-center">
                        <div id="regionMap" style="width: 100%; height: 300px; border-radius: 8px;"></div>
                    </div>
                    <div class="col-md-6 px-md-2">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="all-zones">
                                <h5>All Zones</h5>
                                <div class="table-responsive tableDiv">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Sr No.</th>
                                                <th>Journey</th>
                                                <th>State</th>
                                                <th class="text-center">NPS</th>
                                                <th class="text-center">Responses</th>
                                                <th class="text-center">Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($npsData['all'] as $group)
                                                @foreach ($group['data'] as $index => $item)
                                                    <tr>
                                                        <td class="text-center">{{ $index + 1 }}</td>
                                                        <td>{{ $item['survey'] }}</td>
                                                        <td>{{ $item['region'] }}</td>
                                                        <td class="text-center">{{ $item['nps'] }}</td>
                                                        <td class="text-center">{{ $item['responses'] }}</td>
                                                        <td class="text-center">
                                                            <button
                                                                wire:click="fetchCityNps('{{ $item['survey'] }}', '{{ $item['region'] }}')"
                                                                class="btn btn-details btn-sm">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="north-zone">
                                <h5>North Zone</h5>
                                <div class="table-responsive tableDiv">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Sr No.</th>
                                                <th>Journey</th>
                                                <th>State</th>
                                                <th class="text-center">NPS</th>
                                                <th class="text-center">Responses</th>
                                                <th class="text-center">Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (isset($npsData['North']))
                                                @foreach ($npsData['North'] as $group)
                                                    @foreach ($group['data'] as $index => $item)
                                                        <tr>
                                                            <td class="text-center">{{ $index + 1 }}</td>
                                                            <td>{{ $item['survey'] }}</td>
                                                            <td>{{ $item['region'] }}</td>
                                                            <td class="text-center">{{ $item['nps'] }}</td>
                                                            <td class="text-center">{{ $item['responses'] }}</td>
                                                            <td class="text-center">
                                                                <button
                                                                    wire:click="fetchCityNps('{{ $item['survey'] }}', '{{ $item['region'] }}')"
                                                                    class="btn btn-details btn-sm">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No data available
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="south-zone">
                                <h5>South Zone</h5>
                                <div class="table-responsive tableDiv">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Sr No.</th>
                                                <th>Journey</th>
                                                <th>State</th>
                                                <th class="text-center">NPS</th>
                                                <th class="text-center">Responses</th>
                                                <th class="text-center">Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (isset($npsData['South']))
                                                @foreach ($npsData['South'] as $group)
                                                    @foreach ($group['data'] as $index => $item)
                                                        <tr>
                                                            <td class="text-center">{{ $index + 1 }}</td>
                                                            <td>{{ $item['survey'] }}</td>
                                                            <td>{{ $item['region'] }}</td>
                                                            <td class="text-center">{{ $item['nps'] }}</td>
                                                            <td class="text-center">{{ $item['responses'] }}</td>
                                                            <td class="text-center">
                                                                <button
                                                                    wire:click="fetchCityNps('{{ $item['survey'] }}', '{{ $item['region'] }}')"
                                                                    class="btn btn-details btn-sm">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No data available
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="east-zone">
                                <h5>East Zone</h5>
                                <div class="table-responsive tableDiv">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Sr No.</th>
                                                <th>Journey</th>
                                                <th>State</th>
                                                <th class="text-center">NPS</th>
                                                <th class="text-center">Responses</th>
                                                <th class="text-center">Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (isset($npsData['East']))
                                                @foreach ($npsData['East'] as $group)
                                                    @foreach ($group['data'] as $index => $item)
                                                        <tr>
                                                            <td class="text-center">{{ $index + 1 }}</td>
                                                            <td>{{ $item['survey'] }}</td>
                                                            <td>{{ $item['region'] }}</td>
                                                            <td class="text-center">{{ $item['nps'] }}</td>
                                                            <td class="text-center">{{ $item['responses'] }}</td>
                                                            <td class="text-center">
                                                                <button
                                                                    wire:click="fetchCityNps('{{ $item['survey'] }}', '{{ $item['region'] }}')"
                                                                    class="btn btn-details btn-sm">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No data
                                                        available</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="west-zone">
                                <h5>West Zone</h5>
                                <div class="table-responsive tableDiv">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Sr No.</th>
                                                <th>Journey</th>
                                                <th>State</th>
                                                <th class="text-center">NPS</th>
                                                <th class="text-center">Responses</th>
                                                <th class="text-center">Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (isset($npsData['West']))
                                                @foreach ($npsData['West'] as $group)
                                                    @foreach ($group['data'] as $index => $item)
                                                        <tr>
                                                            <td class="text-center">{{ $index + 1 }}</td>
                                                            <td>{{ $item['survey'] }}</td>
                                                            <td>{{ $item['region'] }}</td>
                                                            <td class="text-center">{{ $item['nps'] }}</td>
                                                            <td class="text-center">{{ $item['responses'] }}</td>
                                                            <td class="text-center">
                                                                <button
                                                                    wire:click="fetchCityNps('{{ $item['survey'] }}', '{{ $item['region'] }}')"
                                                                    class="btn btn-details btn-sm">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No data
                                                        available</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="central-zone">
                                <h5>Central Zone</h5>
                                <div class="table-responsive tableDiv">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Sr No.</th>
                                                <th>Journey</th>
                                                <th>State</th>
                                                <th class="text-center">NPS</th>
                                                <th class="text-center">Responses</th>
                                                <th class="text-center">Details</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (isset($npsData['Central']))
                                                @foreach ($npsData['Central'] as $group)
                                                    @foreach ($group['data'] as $index => $item)
                                                        <tr>
                                                            <td class="text-center">{{ $index + 1 }}</td>
                                                            <td>{{ $item['survey'] }}</td>
                                                            <td>{{ $item['region'] }}</td>
                                                            <td class="text-center">{{ $item['nps'] }}</td>
                                                            <td class="text-center">{{ $item['responses'] }}</td>
                                                            <td class="text-center">
                                                                <button
                                                                    wire:click="fetchCityNps('{{ $item['survey'] }}', '{{ $item['region'] }}')"
                                                                    class="btn btn-details btn-sm">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No data
                                                        available</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
                    <h3 class="fs-6 fw-semibold m-0">City Wise NPS</h3>
                </div>

                <div>
                    @if (!empty($cityNpsMap))
                        <div class="table-responsive tableDiv">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center">Sr No.</th>
                                        <th>Journey</th>
                                        <th>City</th>
                                        <th class="text-center">NPS</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cityNpsMap as $index => $city)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>{{ $city['survey'] }}</td>
                                            <td>{{ $city['city'] }}</td>
                                            <td class="text-center">{{ $city['nps'] }}</td>
                                            <td class="text-center">{{ $city['responses'] }}</td>
                                            <td class="text-center">
                                                <button
                                                    wire:click="leadSource('{{ $city['survey'] }}', '{{ $city['city'] }}')"
                                                    class="btn btn-details btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            Click on a state's "View Details" button to see city-wise NPS data.
                        </div>
                    @endif
                </div>

                @if (!empty($leadSourceNps))
                    <div class="mt-4">
                        <h5 class="font-bold text-lg mb-2">NPS by Lead Source (City Level)</h5>
                        <div class="table-responsive tableDiv">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="px-4 py-2 border text-center">Lead Source</th>
                                        <th class="px-4 py-2 border text-center">State</th>
                                        <th class="px-4 py-2 border text-center">City</th>
                                        <th class="px-4 py-2 border text-center">NPS</th>
                                        <th class="px-4 py-2 border text-center">Responses</th>
                                        <th class="px-4 py-2 border text-center">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($leadSourceNps as $row)
                                        <tr>
                                            <td class="px-4 py-2 border text-center">{{ $row['lead_source'] }}</td>
                                            <td class="px-4 py-2 border text-center">{{ $row['state'] }}</td>
                                            <td class="px-4 py-2 border text-center">{{ $row['city'] }}</td>
                                            <td class="px-4 py-2 border text-center">{{ $row['nps'] }}</td>
                                            <td class="px-4 py-2 border text-center">{{ $row['responses'] }}</td>
                                            <td class="text-center">
                                                <button
                                                    wire:click="leadDetails('{{ $row['lead_source'] }}', '{{ $row['city'] }}', '{{ $row['survey'] }}')"
                                                    class="btn btn-details btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                @if (!empty($leadDetailsData))
                    <div class="mt-4">
                        <h5 class="font-bold text-lg mb-2">Lead Details</h5>
                        <div class="table-responsive tableDiv">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr class="bg-gray-100">
                                        <th class="px-4 py-2 border text-center">Lead ID</th>
                                        <th class="px-4 py-2 border text-center">Lead Pin Code</th>
                                        <th class="px-4 py-2 border text-center">Lead Status</th>
                                        <th class="px-4 py-2 border text-center">Site Visit Date</th>
                                        <th class="px-4 py-2 border text-center">Visit Status</th>
                                        <th class="px-4 py-2 border text-center">NPS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($leadDetailsData as $lead)
                                        <tr>
                                            <td class="px-4 py-2 border text-center">{{ $lead['lead_id'] }}</td>
                                            <td class="px-4 py-2 border text-center">{{ $lead['pin_code'] }}</td>
                                            <td class="px-4 py-2 border text-center">{{ $lead['status'] }}</td>
                                            <td class="px-4 py-2 border text-center">{{ $lead['visit_date'] }}</td>
                                            <td class="px-4 py-2 border text-center">{{ $lead['visit_status'] }}</td>
                                            <td class="px-4 py-2 border text-center">{{ $lead['nps'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://www.amcharts.com/lib/4/core.js"></script>
    <script src="https://www.amcharts.com/lib/4/maps.js"></script>
    <script src="https://www.amcharts.com/lib/4/geodata/india2019High.js"></script>
    <script src="https://www.amcharts.com/lib/4/themes/animated.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>

    <script>
        function getZoneForState(state) {
            for (const zone in zones) {
                if (zones[zone].includes(state)) {
                    return zone;
                }
            }
            return null;
        }

        var zoneColors = {
            "North": "#FF9999",
            "South": "#99CCFF",
            "East": "#99FF99",
            "West": "#FFCC99",
            "Central": "#D1B3FF",
        };
        var zones = {
            "North": ["IN-JK", "IN-LA", "IN-PB", "IN-HR", "IN-HP", "IN-UT", "IN-DL", "IN-CH", "IN-RJ", "IN-UP"],
            "South": ["IN-AP", "IN-KA", "IN-KL", "IN-TN", "IN-TG", "IN-PY", "IN-LD", "IN-AN"],
            "West": ["IN-GJ", "IN-MH", "IN-GA", "IN-DD", "IN-DN"],
            "East": ["IN-WB", "IN-OR", "IN-JH", "IN-BR", "IN-SK", "IN-AS", "IN-AR", "IN-MN", "IN-NL", "IN-MZ", "IN-TR",
                "IN-ML"
            ],
            "Central": ["IN-MP", "IN-CH", "IN-UP", "IN-CG"]
        };

        function initStateChart() {
            am4core.useTheme(am4themes_animated);
            var chart = am4core.create("regionMap", am4maps.MapChart);
            chart.geodata = am4geodata_india2019High;
            chart.projection = new am4maps.projections.Miller();

            var polygonSeries = chart.series.push(new am4maps.MapPolygonSeries());
            polygonSeries.useGeodata = true;

            var polygonTemplate = polygonSeries.mapPolygons.template;
            polygonTemplate.tooltipText = "{name}";
            polygonTemplate.nonScalingStroke = true;
            polygonTemplate.strokeWidth = 0.5;
            polygonTemplate.propertyFields.fill = "fill";



            var allStates = [].concat(...Object.values(zones));
            console.log(allStates);
            polygonSeries.data = allStates.map(state => ({
                id: state,
                fill: am4core.color(zoneColors[getZoneForState(state)])
            }));
            // document.addEventListener('DOMContentLoaded', () => {
            //     // Initialize map with all zones
            //     polygonSeries.data = allStates.map(state => ({
            //         id: state,
            //         fill: am4core.color(zoneColors[getZoneForState(state)])
            //     }));
            // });
        }

        window.addEventListener('contentChanged', e => {
            setTimeout(() => {
                initStateChart();
            }, 10)
        });


        document.addEventListener('DOMContentLoaded', () => {
            initStateChart();
        });





        document.querySelectorAll('.zone-tabs .nav-link').forEach(tab => {
            tab.addEventListener('click', function() {
                const target = this.getAttribute('data-bs-target');
                if (target === '#all-zones') {
                    polygonSeries.data = allStates.map(state => ({
                        id: state,
                        fill: am4core.color(zoneColors[getZoneForState(state)])
                    }));
                } else {
                    const zone = target.replace('#', '').replace('-zone', '');
                    polygonSeries.data = allStates.map(state => ({
                        id: state,
                        fill: am4core.color(zones[zone].includes(state) ? zoneColors[zone] :
                            "#E0E0E0")
                    }));
                }
                polygonSeries.invalidateData();
                chart.goHome();
            });
        });
    </script>
</div>
