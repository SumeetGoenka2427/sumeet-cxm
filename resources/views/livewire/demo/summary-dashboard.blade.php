<div>
    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">
                <span id="greeting"></span>
            </div>
            <livewire:date-filter :filters="['survey', 'month', 'year', 'dateRange']" />
        </div>

        <marquee behavior="scroll" direction="left" scrollamount="5">
            @foreach ($feedbacks as $feedback)
                <span
                    class="mx-3 fw-semibold
                    @if ($feedback['score'] <= 6) text-danger
                    @elseif($feedback['score'] >= 9) text-success
                    @else text-secondary @endif">
                    "{{ $feedback['text'] }}"
                </span>
            @endforeach
        </marquee>
        <div class="container-fluid">

            <div class="cardBox mb-3">
                <div class="row mb-3  px-md-1 scrollSection" id="summarySection">
                    <div class="col-md-3 px-md-2">
                        <div class="cardBox countResponase h-100 ">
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
                                    <th class="text-center">Audience</th>
                                    <th class="text-center">Surveys Triggered</th>
                                    <th class="text-center">Responses</th>
                                    <th class="text-center">Response %</th>
                                    <th class="text-center">NPS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">Customer</td>
                                    <td class="text-center">1156</td>
                                    <td class="text-center">73</td>
                                    <td class="text-center">6%</td>
                                    <td class="text-center">63</td>
                                </tr>
                                <tr>
                                    <td class="text-center">Painter</td>
                                    <td class="text-center">358</td>
                                    <td class="text-center">40</td>
                                    <td class="text-center">11%</td>
                                    <td class="text-center">82</td>
                                </tr>
                                <tr>
                                    <td class="text-center">Service Partner</td>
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
                    <h3 class="fs-6 fw-bold m-0">Month Wise Summary</h3>
                </div>

                <!-- Tabs -->
                <ul class="nav nav-tabs mb-3" id="summaryTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="customer-tab" data-bs-toggle="tab"
                            data-bs-target="#customer" type="button" role="tab" aria-controls="customer"
                            aria-selected="true">Customer</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="painter-tab" data-bs-toggle="tab" data-bs-target="#painter"
                            type="button" role="tab" aria-controls="painter" aria-selected="false">Painter</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="partner-tab" data-bs-toggle="tab" data-bs-target="#partner"
                            type="button" role="tab" aria-controls="partner" aria-selected="false">Service
                            Partner</button>
                    </li>
                </ul>
                <div class="px-md-2">
                    <div class="table-responsive tableDiv h-100">
                        <table class="table">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">Month</th>
                                    <th class="text-center">Surveys Triggered</th>
                                    <th class="text-center">Responses</th>
                                    <th class="text-center">Response %</th>
                                    <th class="text-center">NPS</th>
                                    <th class="text-center">Promoters </th>
                                    <th class="text-center">Passives </th>
                                    <th class="text-center">Detractors </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">JAN</td>
                                    <td class="text-center">451</td>
                                    <td class="text-center">29</td>
                                    <td class="text-center">6%</td>
                                    <td class="text-center">55</td>
                                    <td class="text-center">76%</td>
                                    <td class="text-center">3%</td>
                                    <td class="text-center">21%</td>
                                </tr>
                                <tr>
                                    <td class="text-center">FEB</td>
                                    <td class="text-center">281</td>
                                    <td class="text-center">18</td>
                                    <td class="text-center">6%</td>
                                    <td class="text-center">56</td>
                                    <td class="text-center">72%</td>
                                    <td class="text-center">11%</td>
                                    <td class="text-center">17%</td>
                                </tr>
                                <tr>
                                    <td class="text-center">MAR</td>
                                    <td class="text-center">424</td>
                                    <td class="text-center">26</td>
                                    <td class="text-center">6%</td>
                                    <td class="text-center">77</td>
                                    <td class="text-center">88%</td>
                                    <td class="text-center">0%</td>
                                    <td class="text-center">12%</td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">Journey Wise Breakdown</h3>
                </div>

                <ul class="nav nav-tabs" id="journeyTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="journey-table-tab" data-bs-toggle="tab"
                            data-bs-target="#journeyTableContent" type="button" role="tab">Table</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="journey-chart-tab" data-bs-toggle="tab"
                            data-bs-target="#journeyChartContent" type="button" role="tab">Chart</button>
                    </li>
                </ul>

                <div class="tab-content mt-3" id="journeyTabContent">
                    <div class="tab-pane fade show active" id="journeyTableContent" role="tabpanel">
                        <div class="table-responsive tableDiv h-100">
                            <table class="table">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">Stage</th>
                                        <th class="text-center">Surveys Triggered</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">Response %</th>
                                        <th class="text-center">NPS</th>
                                        <th class="text-center">Promoters</th>
                                        <th class="text-center">Passives</th>
                                        <th class="text-center">Detractors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">Lead Generation</td>
                                        <td class="text-center">362</td>
                                        <td class="text-center">25</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">52</td>
                                        <td class="text-center">76%</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">24%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Site Survey Scheduling</td>
                                        <td class="text-center">337</td>
                                        <td class="text-center">20</td>
                                        <td class="text-center">6%</td>
                                        <td class="text-center">65</td>
                                        <td class="text-center">80%</td>
                                        <td class="text-center">5%</td>
                                        <td class="text-center">15%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Site Survey</td>
                                        <td class="text-center">303</td>
                                        <td class="text-center">14</td>
                                        <td class="text-center">5%</td>
                                        <td class="text-center">50</td>
                                        <td class="text-center">71%</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">21%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Estimation & Conversion</td>
                                        <td class="text-center">120</td>
                                        <td class="text-center">7</td>
                                        <td class="text-center">6%</td>
                                        <td class="text-center">100</td>
                                        <td class="text-center">100%</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">0%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Quotation & Payment</td>
                                        <td class="text-center">15</td>
                                        <td class="text-center">2</td>
                                        <td class="text-center">13%</td>
                                        <td class="text-center">100</td>
                                        <td class="text-center">100%</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">0%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Colour Consultation</td>
                                        <td class="text-center">4</td>
                                        <td class="text-center">2</td>
                                        <td class="text-center">50%</td>
                                        <td class="text-center">100</td>
                                        <td class="text-center">100%</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">0%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Site Execution</td>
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
                    </div>

                    <div class="tab-pane fade" id="journeyChartContent" role="tabpanel">
                        <div id="journeyNpsChart" style="height: 400px;"></div>
                    </div>
                </div>
            </div>


            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold m-0">State Wise Breakdown</h3>
                </div>

                <ul class="nav nav-tabs" id="stateTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="table-tab" data-bs-toggle="tab"
                            data-bs-target="#tableTabContent" type="button" role="tab">Table</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="chart-tab" data-bs-toggle="tab"
                            data-bs-target="#chartTabContent" type="button" role="tab">Chart</button>
                    </li>
                </ul>

                <div class="tab-content mt-3" id="stateTabContent">

                    <div class="tab-pane fade show active" id="tableTabContent" role="tabpanel">
                        <div class="table-responsive tableDiv h-100">
                            <table class="table">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">State</th>
                                        <th class="text-center">Responses</th>
                                        <th class="text-center">NPS</th>
                                        <th class="text-center">Promoters </th>
                                        <th class="text-center">Passives </th>
                                        <th class="text-center">Detractors </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">Maharashtra</td>
                                        <td class="text-center">17</td>
                                        <td class="text-center">76</td>
                                        <td class="text-center">82%</td>
                                        <td class="text-center">12%</td>
                                        <td class="text-center">6%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Karnataka</td>
                                        <td class="text-center">14</td>
                                        <td class="text-center">79</td>
                                        <td class="text-center">86%</td>
                                        <td class="text-center">7%</td>
                                        <td class="text-center">7%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Delhi</td>
                                        <td class="text-center">13</td>
                                        <td class="text-center">54</td>
                                        <td class="text-center">77%</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">23%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Telangana</td>
                                        <td class="text-center">8</td>
                                        <td class="text-center">25</td>
                                        <td class="text-center">62%</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">37%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Gujarat</td>
                                        <td class="text-center">8</td>
                                        <td class="text-center">50</td>
                                        <td class="text-center">75%</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">25%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Tamil Nadu</td>
                                        <td class="text-center">5</td>
                                        <td class="text-center">100</td>
                                        <td class="text-center">100%</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">0%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Uttar Pradesh</td>
                                        <td class="text-center">5</td>
                                        <td class="text-center">60</td>
                                        <td class="text-center">80%</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">20%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Rajasthan</td>
                                        <td class="text-center">2</td>
                                        <td class="text-center">100</td>
                                        <td class="text-center">100%</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">0%</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">West Bengal</td>
                                        <td class="text-center">1</td>
                                        <td class="text-center">-100</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">0%</td>
                                        <td class="text-center">100%</td>
                                    </tr>
                                    <tr class="fw-bold">
                                        <td class="text-center">Grand Total</td>
                                        <td class="text-center">73</td>
                                        <td class="text-center">63</td>
                                        <td class="text-center">{{ round((58 / 73) * 100, 0) }}%</td>
                                        <td class="text-center">{{ round((3 / 73) * 100, 0) }}%</td>
                                        <td class="text-center">{{ round((12 / 73) * 100, 0) }}%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="chartTabContent" role="tabpanel">
                        <div id="npsBarChart" style="height: 400px;"></div>
                    </div>
                </div>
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
                                <th class="text-center">Promoters </th>
                                <th class="text-center">Passives </th>
                                <th class="text-center">Detractors </th>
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

                <ul class="nav nav-tabs" id="wordCloudTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-type="promoter">Positive Feedback</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-type="detractor">Negative Feedback</button>
                    </li>
                </ul>

                <div id="wordCloudContainer" style="height: 400px;"></div>

                <div id="feedbackText" class="mt-4 p-3 border rounded bg-light" style="display: none;">
                    <h5>Consumer Voices</h5>
                    <div class="table-responsive tableDiv h-100">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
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
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/modules/wordcloud.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const journeys = [
            'Lead Generation',
            'Site Survey Scheduling',
            'Site Survey',
            'Estimation & Conversion',
            'Quotation & Payment',
            'Colour Consultation',
            'Site Execution'
        ];

        const npsValues = [52, 65, 50, 100, 100, 100, 67];

        const coloredData = npsValues.map(value => {
            let color = '#28a745'; // green

            if (value < 0) {
                color = '#dc3545'; // red
            } else if (value < 50) {
                color = '#ffc107'; // amber
            }

            return {
                y: value,
                color
            };
        });

        Highcharts.chart('journeyNpsChart', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Journey Wise NPS'
            },
            credits: {
                enabled: false
            },
            xAxis: {
                categories: journeys,
                crosshair: true
            },
            yAxis: {
                min: -100,
                max: 100,
                title: {
                    text: 'NPS Score'
                }
            },
            tooltip: {
                valueSuffix: ''
            },
            plotOptions: {
                column: {
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontWeight: 'bold'
                        }
                    }
                }
            },
            series: [{
                name: 'NPS',
                data: coloredData
            }]
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const states = [
            'Maharashtra', 'Karnataka', 'Delhi', 'Telangana',
            'Gujarat', 'Tamil Nadu', 'Uttar Pradesh', 'Rajasthan', 'West Bengal'
        ];

        const npsValues = [76, 79, 54, 25, 50, 100, 60, 100, -100];

        const coloredData = npsValues.map(value => {
            let color = '#28a745'; // green

            if (value < 0) {
                color = '#dc3545'; // red
            } else if (value < 50) {
                color = '#ffc107'; // amber
            }

            return {
                y: value,
                color
            };
        });

        Highcharts.chart('npsBarChart', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'NPS by State'
            },
            credits: {
                enabled: false
            },
            xAxis: {
                categories: states,
                crosshair: true
            },
            yAxis: {
                min: -100,
                max: 100,
                title: {
                    text: 'NPS Score'
                }
            },
            tooltip: {
                valueSuffix: ''
            },
            plotOptions: {
                column: {
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontWeight: 'bold'
                        }
                    }
                }
            },
            series: [{
                name: 'NPS',
                data: coloredData
            }]
        });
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
                <td class="text-center">${stage}</td>
                <td class="text-center">${row[0]}</td>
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
            },
            credits: {
                enabled: false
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
