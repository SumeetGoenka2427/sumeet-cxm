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
        <div class="container-fluid">
            <div class="cardBox mb-3">


                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Region Wise NPS | All Products</h3>
                    <ul class="nav nav-pills m-0 tabsPd" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link zone-btn active" data-zone="all" type="button"
                                onclick="resetMap(this)">All
                                Zones</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link zone-btn" data-zone="North" type="button"
                                onclick="filterZone('North', this)">North</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link zone-btn" data-zone="South" type="button"
                                onclick="filterZone('South', this)">South</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link zone-btn" data-zone="East" type="button"
                                onclick="filterZone('East', this)">East</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link zone-btn" data-zone="West" type="button"
                                onclick="filterZone('West', this)">West</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link zone-btn" data-zone="Central" type="button"
                                onclick="filterZone('Central', this)">Central</button>
                        </li>
                    </ul>
                </div>

                <div class="row align-items-center mt-5">
                    <div class="col-md-6 px-md-2 text-center">
                        <div id="regionMap" style="width: 100%; height: 300px;"></div>
                    </div>
                    <div class="col-md-6 px-md-2">
                        <div id="zone-all" class="zone-content">
                            <h5>All Zones</h5>
                            <div class="table-responsive tableDiv">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Sr No.</th>
                                            <th class="text-center">Journey</th>
                                            <th class="text-center">State</th>
                                            <th class="text-center">NPS</th>
                                            <th class="text-center">Responses</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body-all"></tbody>
                                </table>
                            </div>
                        </div>

                        <div id="zone-North" class="zone-content" style="display: none;">
                            <h5>North Zone</h5>
                            <div class="table-responsive tableDiv">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Sr No.</th>
                                            <th class="text-center">Journey</th>
                                            <th class="text-center">State</th>
                                            <th class="text-center">NPS</th>
                                            <th class="text-center">Responses</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body-North"></tbody>
                                </table>
                            </div>
                        </div>

                        <div id="zone-South" class="zone-content" style="display: none;">
                            <h5>South Zone</h5>
                            <div class="table-responsive tableDiv">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Sr No.</th>
                                            <th class="text-center">Journey</th>
                                            <th class="text-center">State</th>
                                            <th class="text-center">NPS</th>
                                            <th class="text-center">Responses</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body-South"></tbody>
                                </table>
                            </div>
                        </div>

                        <div id="zone-East" class="zone-content" style="display: none;">
                            <h5>East Zone</h5>
                            <div class="table-responsive tableDiv">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Sr No.</th>
                                            <th class="text-center">Journey</th>
                                            <th class="text-center">State</th>
                                            <th class="text-center">NPS</th>
                                            <th class="text-center">Responses</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body-East"></tbody>
                                </table>
                            </div>
                        </div>
                        <div id="zone-West" class="zone-content" style="display: none;">
                            <h5>West Zone</h5>
                            <div class="table-responsive tableDiv">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Sr No.</th>
                                            <th class="text-center">Journey</th>
                                            <th class="text-center">State</th>
                                            <th class="text-center">NPS</th>
                                            <th class="text-center">Responses</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body-West"></tbody>
                                </table>
                            </div>
                        </div>

                        <div id="zone-Central" class="zone-content" style="display: none;">
                            <h5>Central Zone</h5>
                            <div class="table-responsive tableDiv">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Sr No.</th>
                                            <th class="text-center">Journey</th>
                                            <th class="text-center">State</th>
                                            <th class="text-center">NPS</th>
                                            <th class="text-center">Responses</th>
                                            <th class="text-center">Details</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body-Central"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
                    <h3 class="fs-7 fw-semibold m-0">City Wise NPS</h3>
                </div>

                <div wire:key="city-nps-table">
                    @if (!empty($cityNpsMap))
                            <div class="table-responsive tableDiv">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">Sr No.</th>
                                        <th class="text-center">Journey</th>
                                        <th class="text-center">City</th>
                                        <th class="text-center">NPS</th>
                                        <th class="text-center">Responses</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cityNpsMap as $index => $city)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td class="text-center">{{ $city['survey'] }}</td>
                                            <td class="text-center">{{ $city['city'] }}</td>
                                            <td class="text-center">{{ $city['nps'] }}</td>
                                            <td class="text-center">{{ $city['responses'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">Click a state to view city-wise NPS.</p>
                    @endif
                </div>

            </div>
        </div>
    </div>


    <script src="https://www.amcharts.com/lib/4/core.js"></script>
    <script src="https://www.amcharts.com/lib/4/maps.js"></script>
    <script src="https://www.amcharts.com/lib/4/geodata/india2019High.js"></script>
    <script src="https://www.amcharts.com/lib/4/themes/animated.js"></script>

    <script>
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

        const zoneColors = {
            "North": "#FF9999",
            "South": "#99CCFF",
            "East": "#99FF99",
            "West": "#FFCC99",
            "Central": "#D1B3FF", // Light Purple for Central
        };
        const zones = {
            "North": ["IN-JK", "IN-LA", "IN-PB", "IN-HR", "IN-HP", "IN-UT", "IN-DL", "IN-CH", "IN-RJ", "IN-UP"],
            "South": ["IN-AP", "IN-KA", "IN-KL", "IN-TN", "IN-TG", "IN-PY", "IN-LD", "IN-AN"],
            "West": ["IN-GJ", "IN-MH", "IN-GA", "IN-DD", "IN-DN"],
            "East": ["IN-WB", "IN-OR", "IN-JH", "IN-BR", "IN-SK", "IN-AS", "IN-AR", "IN-MN", "IN-NL", "IN-MZ", "IN-TR",
                "IN-ML"
            ],
            "Central": ["IN-MP", "IN-CH", "IN-UP", "IN-CG"] // MP, Chhattisgarh, parts of UP & CH
        };


        const allStates = [].concat(...Object.values(zones));

        // Inline NPS data from Blade (provided via Livewire)
        const npsData = @json($npsData);

        document.addEventListener('DOMContentLoaded', () => {
            setMapDataForAllZones();
            fetchNpsData("all");
        });

        function setMapDataForAllZones() {
            polygonSeries.data = allStates.map(state => ({
                id: state,
                fill: am4core.color(zoneColors[getZoneForState(state)])
            }));
            polygonSeries.invalidateData();
            showZoneContent("all");
            updateActiveButton(document.querySelector('[data-zone="all"]'));
        }

        function getZoneForState(state) {
            for (const zone in zones) {
                if (zones[zone].includes(state)) {
                    return zone;
                }
            }
            return null;
        }

        function filterZone(selectedZone, button) {
            polygonSeries.data = allStates.map(state => ({
                id: state,
                fill: am4core.color(zones[selectedZone].includes(state) ? zoneColors[selectedZone] : "#E0E0E0")
            }));
            polygonSeries.invalidateData();
            chart.goHome();
            showZoneContent(selectedZone);
            updateActiveButton(button);
            fetchNpsData(selectedZone);
        }

        function resetMap(button = null) {
            setMapDataForAllZones();
            chart.goHome();
            updateActiveButton(button || document.querySelector('[data-zone="all"]'));
            fetchNpsData("all");
        }

        function updateActiveButton(activeButton) {
            document.querySelectorAll(".zone-btn").forEach(btn => btn.classList.remove("active"));
            if (activeButton) activeButton.classList.add("active");
        }

        function fetchNpsData(region) {
            const surveyGroups = npsData[region] || [];
            let flatData = [];

            // Flatten the nested survey > data structure
            surveyGroups.forEach(group => {
                if (group.data && Array.isArray(group.data)) {
                    flatData = flatData.concat(group.data);
                }
            });

            populateTable(region, flatData);
        }

        function populateTable(region, data) {
            const tableBody = document.getElementById(`table-body-${region}`);
            if (tableBody) {
                tableBody.innerHTML = "";
                data.forEach((item, index) => {
                    tableBody.innerHTML += `
                    <tr>
                        <td class="text-center">${index + 1}</td>
                        <td class="text-center">${item.survey}</td>
                        <td class="text-center">${item.region}</td>
                        <td class="text-center">${item.nps}</td>
                        <td class="text-center">${item.responses}</td>
                        <td class="text-center">
                            <button onclick="fetchCityNps('${item.survey}', '${item.region}')" class="btn btn-sm btn-primary">
                                👁️
                            </button>
                        </td>
                    </tr>
                `;
                });
            }
        }

        function fetchCityNps(survey, region) {
            @this.call('fetchCityNps', survey, region);
        }

        function showZoneContent(zone) {
            document.querySelectorAll(".zone-content").forEach(div => {
                div.style.display = "none";
            });
            const selectedZoneTable = document.getElementById(`zone-${zone}`);
            if (selectedZoneTable) {
                selectedZoneTable.style.display = "block";
            }
        }
    </script>
</div>
