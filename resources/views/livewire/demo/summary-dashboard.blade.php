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
                            <p>Data Triggered</p>
                            <div class="row">
                                <div class="col-6">
                                    <b class="border-end-0">1570</b>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 px-md-2">
                        <div class="cardBox countResponase h-100">
                            <p>Response Received</p>
                            <div class="row">
                                <div class="col-6">
                                    <b class="border-end-0">120</b>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 px-md-2">
                        <div class="cardBox countResponase h-100">
                            <p>Response % </p>
                            <div class="row">
                                <div class="col-6">
                                    <b class="border-end-0">8%</b>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 px-md-2">
                        <div class="cardBox countResponase h-100">
                            <p>NPS Score</p>
                            <div class="row">
                                <div class="col-6">
                                    <b class="border-end-0">77</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Audience Wise Summary</h3>
                </div>
                <div class="px-md-2">
                    <div class="table-responsive tableDiv h-100">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Audience</th>
                                    <th class="text-center">Surveys Triggered</th>
                                    <th class="text-center">Responses</th>
                                    <th class="text-center">Response %</th>
                                    <th class="text-center">Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Customer</td>
                                    <td class="text-center">1156</td>
                                    <td class="text-center">73</td>
                                    <td class="text-center">6%</td>
                                    <td class="text-center">63</td>
                                </tr>
                                <tr>
                                    <td>Painter</td>
                                    <td class="text-center">358</td>
                                    <td class="text-center">40</td>
                                    <td class="text-center">11%</td>
                                    <td class="text-center">82</td>
                                </tr>
                                <tr>
                                    <td>Service Partner</td>
                                    <td class="text-center">56</td>
                                    <td class="text-center">7</td>
                                    <td class="text-center">13%</td>
                                    <td class="text-center">86</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Journey Wise Breakdown</h3>
                    <div>
                        <button class="btn btn-sm btn-primary me-2" onclick="showTable()">Table</button>
                        <button class="btn btn-sm btn-outline-primary" onclick="showChart()">Chart</button>
                    </div>
                </div>

                <div id="tableView" class="table-responsive tableDiv h-100">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Stage</th>
                                <th class="text-center">Surveys Triggered</th>
                                <th class="text-center">Responses</th>
                                <th class="text-center">Response %</th>
                                <th class="text-center">NPS Score</th>
                                <th class="text-center">Promoters %</th>
                                <th class="text-center">Passives %</th>
                                <th class="text-center">Detractors %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Lead Generation</td>
                                <td class="text-center">362</td>
                                <td class="text-center">25</td>
                                <td class="text-center">7%</td>
                                <td class="text-center">52</td>
                                <td class="text-center">76%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">24%</td>
                            </tr>
                            <tr>
                                <td>Site Survey Scheduling</td>
                                <td class="text-center">337</td>
                                <td class="text-center">20</td>
                                <td class="text-center">6%</td>
                                <td class="text-center">65</td>
                                <td class="text-center">80%</td>
                                <td class="text-center">5%</td>
                                <td class="text-center">15%</td>
                            </tr>
                            <tr>
                                <td>Site Survey</td>
                                <td class="text-center">303</td>
                                <td class="text-center">14</td>
                                <td class="text-center">5%</td>
                                <td class="text-center">50</td>
                                <td class="text-center">71%</td>
                                <td class="text-center">7%</td>
                                <td class="text-center">21%</td>
                            </tr>
                            <tr>
                                <td>Estimation & Conversion</td>
                                <td class="text-center">120</td>
                                <td class="text-center">7</td>
                                <td class="text-center">6%</td>
                                <td class="text-center">100</td>
                                <td class="text-center">100%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">0%</td>
                            </tr>
                            <tr>
                                <td>Quotation & Payment</td>
                                <td class="text-center">15</td>
                                <td class="text-center">2</td>
                                <td class="text-center">13%</td>
                                <td class="text-center">100</td>
                                <td class="text-center">100%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">0%</td>
                            </tr>
                            <tr>
                                <td>Colour Consultation</td>
                                <td class="text-center">4</td>
                                <td class="text-center">2</td>
                                <td class="text-center">50%</td>
                                <td class="text-center">100</td>
                                <td class="text-center">100%</td>
                                <td class="text-center">0%</td>
                                <td class="text-center">0%</td>
                            </tr>
                            <tr>
                                <td>Site Execution</td>
                                <td class="text-center">15</td>
                                <td class="text-center">3</td>
                                <td class="text-center">20%</td>
                                <td class="text-center">67</td>
                                <td class="text-center">67%</td>
                                <td class="text-center">33%</td>
                                <td class="text-center">0%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="chartView" class="d-none">
                    <div id="npsChart" style="height: 300px;"></div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Trend Chart</h3>
                </div>
                <div id="npsTrendChart" style="height: 400px;"></div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Stages-Attribute wise Breakdown</h3>
                </div>

                <div class="mb-3">
                    <button class="btn btn-outline-primary btn-sm me-2" onclick="showStage('Lead generation')">Lead
                        generation</button>
                    <button class="btn btn-outline-primary btn-sm me-2"
                        onclick="showStage('Site Survey Scheduling')">Site Survey Scheduling</button>
                    <button class="btn btn-outline-primary btn-sm me-2" onclick="showStage('Site Survey')">Site
                        Survey</button>
                    <button class="btn btn-outline-primary btn-sm me-2"
                        onclick="showStage('Estimation & conversion')">Estimation & conversion</button>
                    <button class="btn btn-outline-primary btn-sm me-2"
                        onclick="showStage('Quotation & Payment')">Quotation & Payment</button>
                    <button class="btn btn-outline-primary btn-sm me-2"
                        onclick="showStage('Colour Consultation')">Colour Consultation</button>
                    <button class="btn btn-outline-primary btn-sm" onclick="showStage('Site Execution')">Site
                        Execution</button>
                </div>

                <div class="table-responsive tableDiv h-100">
                    <table class="table table-bordered table-sm" id="attributeTable">
                        <thead>
                            <tr>
                                <th class="text-center">Stages</th>
                                <th class="text-center">Attribute</th>
                                <th class="text-center">Count</th>
                                <th class="text-center">NPS</th>
                                <th class="text-center">Promoters</th>
                                <th class="text-center">Passive</th>
                                <th class="text-center">Detractors</th>
                            </tr>
                        </thead>
                        <tbody id="attributeTableBody">
                            <tr>
                                <td colspan="6" class="text-center">Select a stage to view data</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Customer Feedback Word Cloud</h3>
                </div>

                <!-- Tabs -->
                <ul class="nav nav-tabs" id="wordCloudTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-type="promoter">Positive Feedback</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-type="detractor">Negative Feedback</button>
                    </li>
                </ul>

                <!-- Word Cloud -->
                <div id="wordCloudContainer" style="height: 400px;"></div>

                <!-- Feedback Table -->
                <div id="feedbackText" class="mt-4 p-3 border rounded bg-light" style="display: none;">
                    <h5>Consumer Voices</h5>
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Feedback</th>
                            </tr>
                        </thead>
                        <tbody id="feedbackTable"></tbody>
                    </table>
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
    function showTable() {
        document.getElementById('tableView').classList.remove('d-none');
        document.getElementById('chartView').classList.add('d-none');
    }

    function showChart() {
        document.getElementById('tableView').classList.add('d-none');
        document.getElementById('chartView').classList.remove('d-none');
        renderChart();
    }

    function renderChart() {
        Highcharts.chart('npsChart', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Journey Wise Breakdown'
            },
            xAxis: {
                categories: [
                    'Lead Generation',
                    'Site Survey Scheduling',
                    'Site Survey',
                    'Estimation & Conversion',
                    'Quotation & Payment',
                    'Colour Consultation',
                    'Site Execution'
                ],
                crosshair: true
            },
            yAxis: [{
                min: 0,
                max: 100,
                title: {
                    text: 'Promoter / Passive / Detractor %'
                },
                stackLabels: {
                    enabled: true,
                }
            }],
            tooltip: {
                shared: true,
                pointFormat: '{series.name}: <b>{point.y}%</b><br/>'
            },
            plotOptions: {
                column: {
                    stacking: 'normal',
                    dataLabels: {
                        enabled: true,
                        format: '{point.y}%',
                        color: 'white'
                    }
                }
            },
            series: [{
                name: 'Detractors',
                data: [24, 15, 21, 0, 0, 0, 0],
                color: '#e74c3c'
            }, {
                name: 'Passives',
                data: [0, 5, 7, 0, 0, 0, 33],
                color: '#f1c40f'
            }, {
                name: 'Promoters',
                data: [76, 80, 71, 100, 100, 100, 67],
                color: '#2ecc71'
            }, {
                type: 'spline',
                name: 'NPS Score',
                data: [52, 65, 50, 100, 100, 100, 67],
                marker: {
                    lineWidth: 2,
                    lineColor: '#3498db',
                    fillColor: 'white'
                },
                color: '#3498db',
                tooltip: {
                    valueSuffix: ''
                }
            }]
        });
    }
</script>
<script>
    Highcharts.chart('npsTrendChart', {
        chart: {
            type: 'spline'
        },
        title: {
            text: '3-Month NPS Trend by Journey'
        },
        xAxis: {
            categories: ['Jan-25', 'Feb-25', 'Mar-25']
        },
        yAxis: {
            title: {
                text: 'NPS Score'
            },
            max: 100,
            min: 0
        },
        tooltip: {
            shared: true,
            valueSuffix: ' NPS'
        },
        plotOptions: {
            line: {
                dataLabels: {
                    enabled: true
                },
                marker: {
                    enabled: true
                }
            }
        },
        series: [{
                name: 'Lead Generation',
                data: [33, 60, 75]
            },
            {
                name: 'Site Survey Scheduling',
                data: [56, 80, 67]
            },
            {
                name: 'Site Survey',
                data: [100, 0, 67]
            },
            {
                name: 'Estimation & Conversion',
                data: [100, 100, 100]
            },
            {
                name: 'Quotation & Payment',
                data: [100, 100, 0]
            },
            {
                name: 'Colour Consultation',
                data: [0, 0, 100]
            },
            {
                name: 'Site Execution',
                data: [0, 100, 100]
            }
        ]
    });
</script>

<script>
    const sampleData = {
        "Lead generation": [
            ["Ease & speed of registration", "14", "71", "86", "0", "14"],
            ["Searviceable area", "2", "-100", "0", "0", "100"],
            ["Communication for lead generation", "2", "0", "50", "0", "50"],
            ["Others", "2", "100", "100", "0", "0"],
            ["Avalability of information on site", "5", "60", "80", "0", "20"],
        ],
        "Site Survey Scheduling": [
            ["Response time post registration", "9", "67", "78", "11", "11"],
            ["Professionalism of CCE", "4", "100", "100", "0", "0"],
            ["Availability of survey slots", "4", "0", "50", "0", "50"],
            ["Information shared for survey", "2", "100", "100", "0", "0"],
            ["Others", "1", "100", "100", "0", "0"],
        ],
        "Site Survey": [
            ["Accuracy of measurements", "3", "100", "100", "0", "0"],
            ["Explanation of Site Survey process", "1", "100", "100", "0", "0"],
            ["Punctuality of Site Surveyor", "4", "50", "75", "0", "25"],
            ["Professionalism of Site Surveyor", "5", "40", "60", "20", "20"],
            ["Others", "1", "-100", "0", "0", "100"],
        ],
        "Estimation & conversion": [
            ["Ease of understanding of estimate", "1", "100", "100", "0", "0"],
            ["Response time for receipt of estimate", "2", "100", "100", "0", "0"],
            ["Accuracy of information & calculation", "2", "100", "100", "0", "0"],
            ["Pricing", "1", "100", "100", "0", "0"],
            ["Payment Terms", "1", "100", "100", "0", "0"],
        ],
        "Quotation & Payment": [
            ["Clarity of information in quotation", "1", "100", "100", "0", "0"],
            ["Ease of processing payment", "1", "100", "100", "0", "0"],
        ],
        "Colour Consultation": [
            ["Quiz / exercise done to choose the Colour", "1", "100", "100", "0", "0"],
            ["Options of colours & designs offered", "1", "100", "100", "0", "0"],
        ],
        "Site Execution": [
            ["Project delivery as per commitment", "1", "100", "100", "0", "0"],
            ["Quality of painting job", "1", "100", "100", "0", "0"],
            ["Flexibility for additional jobs", "1", "0", "0", "100", "0"],
        ]
    };

    function showStage(stage) {
        const data = sampleData[stage] || [];
        const tbody = document.getElementById('attributeTableBody');
        tbody.innerHTML = '';

        if (data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center">No data available</td></tr>`;
            return;
        }

        data.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${stage}</td>
                <td>${row[0]}</td>
                <td class="text-center">${row[1] || ''}</td>
                <td class="text-center">${row[2] || ''}</td>
                <td class="text-center">${row[3] || ''}%</td>
                <td class="text-center">${row[4] || ''}%</td>
                <td class="text-center">${row[5] || ''}%</td>
            `;
            tbody.appendChild(tr);
        });
    }
</script>

<script>
    const promoterData = @json($promoterWords);
    const passiveData = @json($passiveWords);
    const detractorData = @json($detractorWords);

    function renderWordCloud(type) {
        let data = [];
        if (type === 'promoter') data = promoterData;
        else if (type === 'passive') data = passiveData;
        else data = detractorData;

        Highcharts.chart('wordCloudContainer', {
            series: [{
                type: 'wordcloud',
                data: data.map(word => ({
                    name: word.name,
                    weight: word.weight,
                    events: {
                        click: () => showRemarks(word.sentences)
                    }
                })),
            }],
            title: {
                text: ''
            }
        });
    }

    function showRemarks(sentences) {
        const table = document.getElementById('feedbackTable');
        table.innerHTML = '';
        sentences.forEach((text, i) => {
            const row = `<tr><td>${i + 1}</td><td>${text}</td></tr>`;
            table.innerHTML += row;
        });
        document.getElementById('feedbackText').style.display = 'block';
    }

    // Tab click events
    document.querySelectorAll('#wordCloudTabs button').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('#wordCloudTabs .nav-link').forEach(b => b.classList.remove(
                'active'));
            this.classList.add('active');
            renderWordCloud(this.dataset.type);
            document.getElementById('feedbackText').style.display = 'none';
        });
    });

    // Initial load
    renderWordCloud('promoter');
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
