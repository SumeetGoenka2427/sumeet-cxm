@extends('demo.app')

@section('content')
    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">
                <span id="greeting"></span>
            </div>
            <livewire:date-filter :filters="['survey', 'month', 'year', 'dateRange']" />
        </div>

        <div class="container-fluid">
            <main>
                <section class="main-dash-sec mainCreateSec">
                    <div class="container-fluid">
                        <div class="sec-survey-tittle w-100">
                            <div class="innr-tittle">
                                <div class="d-flex mn-tle bg-white p-2 box_shdow">
                                    <!-- Start -->
                                    <div class="Quard-mn w-100">
                                        <div class="Quard-in quad_rent_clr">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div
                                                        class="d-flex p-3 align-items-center gap-3 bg-light border rounded">
                                                        <div class="icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                                                            style="width: 60px; height: 60px;">
                                                            <i class="bi bi-bar-chart-fill fs-4"></i>
                                                        </div>
                                                        <div class="w-75">
                                                            <h6 class="text-black m-0">Loan Disbursement Experience</h6>
                                                            <small class="text-muted">Avg Score: <b>4.2</b> from <b>120</b>
                                                                responses</small>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div
                                                        class="d-flex p-3 align-items-center gap-3 bg-light border rounded">
                                                        <div class="icon bg-danger text-white rounded-circle d-flex align-items-center justify-content-center"
                                                            style="width: 60px; height: 60px;">
                                                            <i class="bi bi-graph-down-arrow fs-4"></i>
                                                        </div>
                                                        <div class="w-75">
                                                            <h6 class="text-black m-0">Customer Service Issues</h6>
                                                            <small class="text-muted">Avg Score: <b>3.1</b> from <b>85</b>
                                                                responses</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="Nps_Impact mt-4">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6 class="fontsi16 org-clr text-center">NPS Impact Analysis</h6>
                                                    <div id="NPS-Impact-Analysis" style="height: 300px; width: 100%"></div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="Nps_Attr_Tbl mt-4 scroll-bE border rounded"
                                                        style="max-height: 343px; overflow: auto">
                                                        <div class="table-responsive tableDiv p-1 border-0">
                                                            <table class="table table-bordered">
                                                                <thead class="bg-primary text-white sticky-top">
                                                                    <tr>
                                                                        <th>Attribute</th>
                                                                        <th>Impact</th>
                                                                        <th>Quadrant</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td>Loan Disbursement Process</td>
                                                                        <td>34.10%</td>
                                                                        <td>Priority</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Customer Relationship Management</td>
                                                                        <td>23.78%</td>
                                                                        <td>Priority</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Account Opening Experience</td>
                                                                        <td>18.10%</td>
                                                                        <td>Leverage</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Digital Banking Usability</td>
                                                                        <td>10.56%</td>
                                                                        <td>Monitor</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Branch Staff Professionalism</td>
                                                                        <td>12.10%</td>
                                                                        <td>Leverage</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <script src="https://code.highcharts.com/highcharts.js"></script>
            <script src="https://code.highcharts.com/modules/exporting.js"></script>
            <script src="https://code.highcharts.com/modules/accessibility.js"></script>
            <script src="https://code.highcharts.com/highcharts-more.js"></script>

            <script>
                $(function() {
                    const data = [{
                            name: 'Loan Disbursement',
                            x: 75,
                            y: 80,
                            impact: 34.10,
                            quadrant: 'Priority',
                            color: '#FF5A5F'
                        },
                        {
                            name: 'Customer Relationship',
                            x: 65,
                            y: 70,
                            impact: 23.78,
                            quadrant: 'Priority',
                            color: '#5A9BD5'
                        },
                        {
                            name: 'Account Opening',
                            x: 60,
                            y: 30,
                            impact: 18.10,
                            quadrant: 'Leverage',
                            color: '#8CE071'
                        },
                        {
                            name: 'Digital Banking',
                            x: -30,
                            y: 40,
                            impact: 10.56,
                            quadrant: 'Monitor',
                            color: '#FFB400'
                        },
                        {
                            name: 'Branch Staff',
                            x: 55,
                            y: 25,
                            impact: 12.10,
                            quadrant: 'Leverage',
                            color: '#887BB0'
                        }
                    ];

                    Highcharts.chart('NPS-Impact-Analysis', {
                        chart: {
                            type: 'scatter',
                            backgroundColor: '#fff',
                            spacingTop: 60
                        },
                        title: {
                            text: 'NPS Impact Quadrant Analysis',
                            align: 'left',
                            style: {
                                fontSize: '16px',
                                fontWeight: 'bold'
                            }
                        },
                        subtitle: {
                            text: 'Overall NPS: +45 | Size represents impact percentage',
                            align: 'left',
                            y: 30,
                            style: {
                                fontSize: '13px',
                                color: '#666'
                            }
                        },
                        xAxis: {
                            title: {
                                text: 'Satisfaction Score',
                                style: {
                                    fontWeight: 'bold'
                                }
                            },
                            min: -100,
                            max: 100,
                            gridLineWidth: 1,
                            plotLines: [{
                                color: '#666',
                                width: 1,
                                value: 0,
                                zIndex: 5
                            }]
                        },
                        yAxis: {
                            title: {
                                text: 'NPS Impact',
                                style: {
                                    fontWeight: 'bold'
                                }
                            },
                            min: -100,
                            max: 100,
                            gridLineWidth: 1,
                            plotLines: [{
                                color: '#666',
                                width: 1,
                                value: 0,
                                zIndex: 5
                            }]
                        },
                        legend: {
                            enabled: false
                        },
                        tooltip: {
                            useHTML: true,
                            headerFormat: '<b>{point.name}</b><br>',
                            pointFormat: 'Satisfaction: {point.x}<br>' +
                                'NPS Impact: {point.y}<br>' +
                                'Impact: {point.impact}%<br>' +
                                'Quadrant: {point.quadrant}'
                        },
                        plotOptions: {
                            scatter: {
                                marker: {
                                    symbol: 'circle',
                                    lineColor: '#333',
                                    lineWidth: 1,
                                    radius: 10 // fallback if z is missing
                                }
                            }
                        },
                        series: [{
                            name: 'Attributes',
                            data: data.map(item => ({
                                ...item,
                                z: item.impact, // enables size scaling
                                marker: {
                                    radius: Math.max(6, Math.sqrt(item.impact) * 1.3),
                                    fillColor: item.color
                                }
                            }))
                        }]
                    });
                });
            </script>

        </div>
    </div>
@endsection
