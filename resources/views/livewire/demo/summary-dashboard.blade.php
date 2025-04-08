<div>
    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">
                <span id="greeting"></span>
            </div>
            <livewire:date-filter :filters="['survey', 'month', 'year']" />
        </div>
        <div class="container-fluid">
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

                {{-- Survey-wise NPS --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Survey-wise NPS</h3>
                </div>
                <div class="row px-md-1 mb-4">
                    <div class="col-md-5 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            <div id="survey-nps-chart" style="height: 300px; width: 100%;"></div>
                        </div>
                    </div>
                    <div class="col-md-7 px-md-2">
                        <div class="table-responsive tableDiv border rounded-3 p-3 h-100">
                            <table class="table table-hover">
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
                        <div class="table-responsive tableDiv border rounded-3 p-3 h-100">
                            <table class="table table-hover">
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

                {{-- Lead Source NPS --}}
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
                        <div class="table-responsive tableDiv border rounded-3 p-3 h-100">
                            <table class="table table-hover">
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

                {{-- Project Description --}}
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
                        <div class="table-responsive tableDiv border rounded-3 p-3 h-100">
                            <table class="table table-hover">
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
                            <div id="parallel-coordinates-chart" style="height: 500px; width: 100%;"></div>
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
            'Survey-wise NPS',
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
                pointFormat: '{series.name}: <b>{point.y} NPS</b>'
            },
            accessibility: {
                point: {
                    valueSuffix: ' NPS'
                }
            },
            plotOptions: {
                pie: {
                    innerSize: 80, // donut style
                    depth: 45,
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.y}'
                    }
                }
            },
            series: [{
                name: 'NPS',
                data: stateNps.map(row => ({
                    name: row.parameter,
                    y: row.nps
                }))
            }]
        });
    </script>

    <script>
        const parallelData = @json($loadPolarData);
        const categories = ['Sentiment Score', 'NPS Rating'];

        Highcharts.chart('parallel-coordinates-chart', {
            chart: {
                polar: true,
                type: 'line',
                backgroundColor: '#f8f9fa'
            },
            title: {
                text: '<b>Sentiment (-5 to +5) vs NPS (0–100)</b>',
                style: {
                    fontSize: '16px'
                }
            },
            pane: {
                size: '85%'
            },
            xAxis: {
                categories: categories,
                tickmarkPlacement: 'on',
                lineWidth: 0,
                labels: {
                    style: {
                        fontWeight: 'bold'
                    }
                }
            },
            yAxis: {
                gridLineInterpolation: 'polygon',
                lineWidth: 1,
                min: -5, // Sentiment minimum
                max: 100, // NPS maximum
                tickPositions: [-5, 0, 25, 50, 75, 100], // Explicit ticks for clarity
                labels: {
                    formatter: function() {
                        // Label Sentiment (-5 to +5) and NPS (0–100) clearly
                        return this.value === -5 ? '-5 (Negative)' :
                            this.value === 0 ? '0 (Neutral)' :
                            this.value === 100 ? '100 (Max NPS)' : this.value;
                    }
                },
                plotBands: [{
                    from: -5,
                    to: 0,
                    color: 'rgba(255, 100, 100, 0.1)', // Negative sentiment
                    label: {
                        text: 'Negative Sentiment',
                        align: 'center'
                    }
                }, {
                    from: 0,
                    to: 50,
                    color: 'rgba(255, 212, 96, 0.1)', // Low NPS
                    label: {
                        text: 'Low NPS',
                        align: 'center'
                    }
                }, {
                    from: 50,
                    to: 100,
                    color: 'rgba(100, 255, 100, 0.1)', // High NPS
                    label: {
                        text: 'High NPS',
                        align: 'center'
                    }
                }]
            },
            tooltip: {
                shared: true,
                pointFormat: '<span style="color:{series.color}">●</span> {series.name}: ' +
                    '<b>{point.y}</b> (' +
                    (this.x === 'Sentiment Score' ?
                        (point.y > 0 ? '+' : '') + '{point.y}' :
                        '{point.y}%') +
                    ')<br/>'
            },
            series: parallelData.map((item, i) => ({
                name: item.category,
                data: [
                    item.sentiment,
                    item.nps
                ],
                color: Highcharts.getOptions().colors[i % 10],
                dashStyle: i % 2 === 0 ? 'Solid' : 'Dash'
            })),
            plotOptions: {
                series: {
                    pointPlacement: 'on',
                    marker: {
                        enabled: true,
                        radius: 4
                    },
                    states: {
                        hover: {
                            lineWidthPlus: 2
                        }
                    }
                }
            },
            legend: {
                align: 'right',
                verticalAlign: 'middle'
            }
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
