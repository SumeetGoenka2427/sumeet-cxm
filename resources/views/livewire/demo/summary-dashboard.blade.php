<div>
    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">
                <span id="greeting"></span>
            </div>
            <livewire:date-filter :filters="['survey', 'month', 'year', 'dateRange']" />
        </div>
        <div class="container-fluid">

            <div class="cardBox mb-3">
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
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Journey Wise NPS</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-5 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            <div id="survey-nps-chart" style="height: 300px; width: 100%;"></div>
                        </div>
                    </div>
                    <div class="col-md-7 px-md-2">
                        <div class="table-responsive tableDiv h-100">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Survey</th>
                                        <th>NPS</th>
                                        <th>Responses</th>
                                        <th>Promoters</th>
                                        <th>Passives</th>
                                        <th>Detractors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($surveyNps as $row)
                                        <tr>
                                            <td>{{ $row['parameter'] }}</td>
                                            <td class="text-center">{{ $row['nps'] }}</td>
                                            <td class="text-center">{{ $row['responses'] }}</td>
                                            <td class="text-center">{{ $row['promoters'] }}</td>
                                            <td class="text-center">{{ $row['passives'] }}</td>
                                            <td class="text-center">{{ $row['detractors'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                {{-- Top 5 States --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Top 5 States by NPS</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-5 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            <div id="state-nps-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                    <div class="col-md-7 px-md-2">
                        <div class="table-responsive tableDiv h-100">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>State</th>
                                        <th>NPS</th>
                                        <th>Responses</th>
                                        <th>Promoters</th>
                                        <th>Passives</th>
                                        <th>Detractors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($stateNps as $row)
                                        <tr>
                                            <td>{{ $row['parameter'] }}</td>
                                            <td class="text-center">{{ $row['nps'] }}</td>
                                            <td class="text-center">{{ $row['responses'] }}</td>
                                            <td class="text-center">{{ $row['promoters'] }}</td>
                                            <td class="text-center">{{ $row['passives'] }}</td>
                                            <td class="text-center">{{ $row['detractors'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Lead Source NPS</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-5 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            <div id="leadsource-nps-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                    <div class="col-md-7 px-md-2">
                        <div class="table-responsive tableDiv h-100">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Lead Source</th>
                                        <th>NPS</th>
                                        <th>Responses</th>
                                        <th>Promoters</th>
                                        <th>Passives</th>
                                        <th>Detractors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($leadSourceNps as $row)
                                        <tr>
                                            <td>{{ $row['parameter'] }}</td>
                                            <td class="text-center">{{ $row['nps'] }}</td>
                                            <td class="text-center">{{ $row['responses'] }}</td>
                                            <td class="text-center">{{ $row['promoters'] }}</td>
                                            <td class="text-center">{{ $row['passives'] }}</td>
                                            <td class="text-center">{{ $row['detractors'] }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Project Description NPS</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-5 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            <div id="projectdesc-nps-chart" style="height: 300px;"></div>
                        </div>
                    </div>
                    <div class="col-md-7 px-md-2">
                        <div class="table-responsive tableDiv h-100">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th>NPS</th>
                                        <th>Responses</th>
                                        <th>Promoters</th>
                                        <th>Passives</th>
                                        <th>Detractors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($projectDescriptionNps as $row)
                                        <tr>
                                            <td>{{ $row['parameter'] }}</td>
                                            <td class="text-center">{{ $row['nps'] }}</td>
                                            <td class="text-center">{{ $row['responses'] }}</td>
                                            <td class="text-center">{{ $row['promoters'] }}</td>
                                            <td class="text-center">{{ $row['passives'] }}</td>
                                            <td class="text-center">{{ $row['detractors'] }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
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
            credits: {
                enabled: false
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
        'Journey Wise NPS',
        surveyNps.map(r => r.parameter),
        surveyNps.map(r => r.nps),
        surveyNps.map(r => r.responses)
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
        },
        credits: {
            enabled: false
        },
    });

    const totalResponses = stateNps.reduce((sum, row) => sum + row.responses, 0);

    Highcharts.chart('state-nps-chart', {
        chart: {
            type: 'pie',
            options3d: {
                enabled: true,
                alpha: 45,
                beta: 0
            }
        },
        title: {
            text: 'Top States NPS Distribution'
        },
        credits: {
            enabled: false
        },
        tooltip: {
            pointFormat: '<b>{point.name}</b><br>NPS: <b>{point.nps}</b><br>Responses: <b>{point.percentage:.1f}%</b>'
        },
        accessibility: {
            point: {
                valueSuffix: '%'
            }
        },
        plotOptions: {
            pie: {
                innerSize: 80,
                depth: 45,
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: `
                    <b>{point.name}</b><br>
                    NPS: <b>{point.nps}</b><br>
                    Responses: <b>{point.responses}</b>
                `
                }
            }
        },
        series: [{
            name: 'Response Share',
            data: stateNps.map(row => ({
                name: row.parameter,
                y: (row.responses / totalResponses) * 100,
                responses: row.responses,
                nps: row.nps
            }))
        }]
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const greetingEl = document.getElementById('greeting');
        const now = new Date();
        const hour = now.getHours();
        let greeting = 'Hello';

        if (hour >= 5 && hour < 12) {
            greeting = 'Good Morning';
        } else if (hour >= 12 && hour < 17) {
            greeting = 'Good Afternoon';
        } else if (hour >= 17 && hour < 22) {
            greeting = 'Good Evening';
        } else {
            greeting = 'Good Night';
        }

        greetingEl.innerText = greeting;
    });
</script>
</div>
