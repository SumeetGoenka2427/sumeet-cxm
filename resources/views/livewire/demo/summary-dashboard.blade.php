<div>
    <div class="dashboardMain">
        <div class="container-fluid">
            <div class="cardBox mb-3">

                {{-- Survey-wise NPS --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Survey-wise NPS</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-6 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            <div id="survey-nps-chart" style="height: 300px; width: 100%;"></div>
                        </div>
                    </div>
                    <div class="col-md-6 px-md-2">
                        <div class="table-responsive tableDiv border rounded-3 p-3 h-100">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Survey</th>
                                        <th>NPS</th>
                                        <th>Responses</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($surveyNps as $row)
                                        <tr>
                                            <td>{{ $row['parameter'] }}</td>
                                            <td>{{ $row['nps'] }}</td>
                                            <td>{{ $row['responses'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Top 5 States --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Top 5 States by NPS</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-6 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            <div id="state-nps-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                    <div class="col-md-6 px-md-2">
                        <div class="table-responsive tableDiv border rounded-3 p-3 h-100">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>State</th>
                                        <th>NPS</th>
                                        <th>Responses</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($stateNps as $row)
                                        <tr>
                                            <td>{{ $row['parameter'] }}</td>
                                            <td>{{ $row['nps'] }}</td>
                                            <td>{{ $row['responses'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Lead Source NPS --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Lead Source NPS</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-6 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            <div id="leadsource-nps-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                    <div class="col-md-6 px-md-2">
                        <div class="table-responsive tableDiv border rounded-3 p-3 h-100">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Lead Source</th>
                                        <th>NPS</th>
                                        <th>Responses</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($leadSourceNps as $row)
                                        <tr>
                                            <td>{{ $row['parameter'] }}</td>
                                            <td>{{ $row['nps'] }}</td>
                                            <td>{{ $row['responses'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Project Description --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Project Description NPS</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-6 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            <div id="projectdesc-nps-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                    <div class="col-md-6 px-md-2">
                        <div class="table-responsive tableDiv border rounded-3 p-3 h-100">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th>NPS</th>
                                        <th>Responses</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($projectDescriptionNps as $row)
                                        <tr>
                                            <td>{{ $row['parameter'] }}</td>
                                            <td>{{ $row['nps'] }}</td>
                                            <td>{{ $row['responses'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Word Cloud --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Word Cloud (Click to see responses)</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-12 px-md-2">
                        <div class="border rounded-3 p-3">
                            <div id="wordcloud-chart" style="height: 400px;"></div>
                        </div>
                    </div>
                </div>

                {{-- Sentiment Score --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Sentiment Score</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-12 px-md-2">
                        <div class="border rounded-3 p-3">
                            <div id="sentiment-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script src="https://code.highcharts.com/modules/wordcloud.js"></script>


    <script>
        const surveyNps = @json($surveyNps);
        const stateNps = @json($stateNps);
        const leadSourceNps = @json($leadSourceNps);
        const projectDescNps = @json($projectDescriptionNps);
        const wordCloud = @json($wordCloud);
        const sentiments = @json($sentimentScores);

        const makeChart = (el, title, categories, npsData, responseData) => {
            const responseColor = '#9acbdc'; // Bar color
            const npsColor = '#004182'; // Line color

            Highcharts.chart(el, {
                chart: {
                    zoomType: 'xy'
                },
                title: {
                    text: title
                },
                xAxis: [{
                    categories: categories,
                    crosshair: true
                }],
                yAxis: [{ // Primary yAxis (NPS)
                    labels: {
                        format: '{value}',
                        style: {
                            color: npsColor
                        }
                    },
                    title: {
                        text: 'NPS',
                        style: {
                            color: npsColor
                        }
                    },
                    max: 100,
                    min: -100
                }, { // Secondary yAxis (Responses)
                    title: {
                        text: 'Responses',
                        style: {
                            color: responseColor
                        }
                    },
                    labels: {
                        format: '{value}',
                        style: {
                            color: responseColor
                        }
                    },
                    opposite: true
                }],
                tooltip: {
                    shared: true
                },
                series: [{
                    name: 'Responses',
                    type: 'column',
                    yAxis: 1,
                    color: responseColor,
                    data: responseData,
                    tooltip: {
                        valueSuffix: ' responses'
                    }
                }, {
                    name: 'NPS',
                    type: 'spline',
                    color: npsColor,
                    data: npsData,
                    tooltip: {
                        valueSuffix: ' NPS'
                    }
                }]
            });
        };


        makeChart(
            'survey-nps-chart',
            'Survey-wise NPS',
            surveyNps.map(r => r.parameter),
            surveyNps.map(r => r.nps),
            surveyNps.map(r => r.responses)
        );

        makeChart(
            'state-nps-chart',
            'Top States NPS',
            stateNps.map(r => r.parameter),
            stateNps.map(r => r.nps),
            stateNps.map(r => r.responses)
        );

        makeChart(
            'leadsource-nps-chart',
            'Lead Source NPS',
            leadSourceNps.map(r => r.parameter),
            leadSourceNps.map(r => r.nps),
            leadSourceNps.map(r => r.responses)
        );

        makeChart(
            'projectdesc-nps-chart',
            'Project Description NPS',
            projectDescNps.map(r => r.parameter),
            projectDescNps.map(r => r.nps),
            projectDescNps.map(r => r.responses)
        );


        Highcharts.chart('wordcloud-chart', {
            series: [{
                type: 'wordcloud',
                data: Object.entries(wordCloud).map(([word, weight]) => ({
                    name: word,
                    weight
                })),
            }],
            title: {
                text: 'Free Text Word Cloud'
            }
        });

        Highcharts.chart('sentiment-chart', {
            chart: {
                polar: true,
                type: 'line'
            },
            title: {
                text: 'Sentiment Score',
                align: 'center'
            },
            pane: {
                size: '80%'
            },
            xAxis: {
                categories: Object.keys(sentiments),
                tickmarkPlacement: 'on',
                lineWidth: 0
            },
            yAxis: {
                gridLineInterpolation: 'polygon',
                lineWidth: 0,
                min: 0,
                title: {
                    text: 'Response Count'
                }
            },
            tooltip: {
                shared: true,
                pointFormat: '<span style="color:{series.color}">●</span> {series.name}: <b>{point.y}</b><br/>'
            },
            series: [{
                name: 'Responses',
                data: Object.values(sentiments),
                pointPlacement: 'on'
            }]
        });
    </script>
</div>
