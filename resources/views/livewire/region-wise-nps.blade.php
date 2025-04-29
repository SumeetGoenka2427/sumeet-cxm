<div>
    <style>
        .tableDiv {
            max-height: 400px;
            overflow-y: auto;
        }

        .table-body {
            max-height: calc(7 * 40px);
            overflow-y: auto;
        }
    </style>

    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">

            </div>
            <livewire:date-filter :filters="['survey', 'month', 'year']" />

        </div>
        <div class="container-fluid">
            <div class="cardBox mb-3">
                <h3 class="fs-6 fw-bold mb-3">State Wise Performance</h3>
                <div class="row px-md-1">
                    <div class="col-md-7 px-md-2">
                        <div id="stateMap" style="width: 100%;height: 400px;"></div>
                    </div>
                    <div class="col-md-5 px-md-2">
                        <div class="table-responsive tableDiv">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>States</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">Performance</th>
                                        <th class="text-center">City</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($npsData as $data)
                                        <tr>
                                            <td>{{ $data['state'] }}</td>
                                            <td class="text-center">{{ number_format($data['response_count']) }}</td>
                                            <td class="text-center">{{ $data['nps_score'] }}</td>
                                            <td class="text-center">
                                                <a
                                                    href="{{ route('cityWiseData', ['state' => base64_encode($data['state'])]) }}">View</a>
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
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://code.highcharts.com/maps/highmaps.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>

    <script src="https://www.amcharts.com/lib/4/core.js"></script>
    <script src="https://www.amcharts.com/lib/4/maps.js"></script>
    <script src="https://www.amcharts.com/lib/4/geodata/india2019High.js"></script>
    <script src="https://www.amcharts.com/lib/4/themes/animated.js"></script>

    <script>
        am4core.useTheme(am4themes_animated);

        var chart3 = am4core.create("stateMap", am4maps.MapChart);

        chart3.seriesContainer.draggable = false;
        chart3.seriesContainer.resizable = false;
        chart3.chartContainer.wheelable = false;

        chart3.geodata = am4geodata_india2019High;

        var polygonSeries = chart3.series.push(new am4maps.MapPolygonSeries());

        let mapData = @json($npsData);
        let stateCodes = @json(config('constants.stateMap'));

        let transformedData = mapData
            .map(data => {

                const normalizedState = data.state.trim().replace(/\s+/g, ' ').toLowerCase().replace(/\b\w/g, char =>
                    char.toUpperCase());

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

        polygonTemplate.events.on("hit", function(ev) {
            let state = ev.target.dataItem.dataContext.state;
            if (state) {
                let encodedState = btoa(state); // Base64 encode the state
                window.location.href = "{{ route('cityWiseData', ['state' => '__STATE__']) }}".replace('__STATE__',
                    encodedState);
            }
        });



        let hs = polygonTemplate.states.create("hover");
        hs.properties.fill = am4core.color("#0066FF");

        function getHeatmapColor(nps) {
            if (nps >= 70) return "rgba(0, 128, 0, 0.8)";
            if (nps >= 60) return "rgba(178, 222, 39, 1)";
            if (nps >= 50) return "rgba(255, 165, 0, 0.8)";
            return "rgba(255, 0, 0, 0.8)";
        }
    </script>
</div>
