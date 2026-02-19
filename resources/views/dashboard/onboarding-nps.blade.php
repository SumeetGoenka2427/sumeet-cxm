@extends('layouts.new-app')
@section('content')
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">

                </div>
                <div class="d-flex align-items-center">
                    <div class="dropdown">
                        <button data-bs-toggle="dropdown" class="border-0 bg-transparent ms-2"><img
                                src="{{ asset('dashboard-img/calender-round.svg') }}" width="40"
                                alt="calender-image"></button>
                        <ul class="dropdown-menu calenderMenuman"
                            style="box-shadow: rgba(0, 0, 0, 0.16) 0px 0px 10px;    transform: translate3d(2px, 44px, 0px);">
                            <li><a class="dropdown-item active" href="javascript:void(0);"> Today</a>
                            </li>
                            <li><a class="dropdown-item " href="javascript:void(0);">Yesterday</a>
                            </li>
                            <li><a class="dropdown-item " href="javascript:void(0);">Last
                                    7 Days</a></li>
                            <li><a class="dropdown-item " href="javascript:void(0);">Last
                                    30 Days</a></li>
                            <li><a class="dropdown-item " href="javascript:void(0);">This
                                    Month</a></li>
                            <li><a class="dropdown-item " href="javascript:void(0);">Select
                                    Months</a></li>
                            <li><a class="dropdown-item " href="javascript:void(0);">Custom Range</a></li>
                        </ul>
                    </div>
                    <div class="calenderCont">
                        <h6>Today :</h6>
                        <span class="grays-clr fontsi13">2022-12-13 To 2022-12-13</span>
                    </div>
                </div>
            </div>
            <h3 class="fs-6 fw-bold mb-3">Onboarding NPS</h3>

            <div class="cardBox mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold  m-0">Month wise Response% & NPS | All Products</h3>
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
                    <div class="col-md-6 px-md-2">
                        <div class="border rounded-3 p-3 h-100">
                            <div id="npsPerformance" style="height: 260px;"></div>
                        </div>
                    </div>
                    <div class="col-md-6 px-md-2">
                        <div class="table-responsive tableDiv ">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th colspan="2" class="text-center fw-bold pb-0">Till Mar EOM</th>
                                        <th colspan="2" class="text-center fw-bold pb-0">May-24</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center pt-1">Month</th>
                                        <th class="text-center pt-1">Triggered</th>
                                        <th class="text-center pt-1">Reponses</th>
                                        <th class="text-center pt-1">Reponses %</th>
                                        <th class="text-center pt-1">NPS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">Jul - 24</td>
                                        <td class="text-center">4,22,813</td>
                                        <td class="text-center">4,002</td>
                                        <td class="text-center">0.1%</td>
                                        <td class="text-center">4,002</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Aug - 24</td>
                                        <td class="text-center">3,94,336</td>
                                        <td class="text-center">3,968</td>
                                        <td class="text-center">2.1%</td>
                                        <td class="text-center">3,968</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Sep - 24</td>
                                        <td class="text-center">3,63,070</td>
                                        <td class="text-center">5,099</td>
                                        <td class="text-center">0.3%</td>
                                        <td class="text-center">5,099</td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">Oct -24</td>
                                        <td class="text-center">3,72,423</td>
                                        <td class="text-center">5,943</td>
                                        <td class="text-center">0.5%</td>
                                        <td class="text-center">5,943</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <div class="cardBox mb-3">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="fs-6 fw-bold  m-0">Region Wise NPS | All Products</h3>
                    <ul class="nav nav-pills m-0 tabsPd" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#allTab"
                                type="button">All</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#northTab"
                                type="button">North</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#eastTab"
                                type="button">East</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#southTab"
                                type="button">South</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#westTab"
                                type="button">West</button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="allTab">
                        <div class="row align-items-center mt-5">
                            <div class="col-md-6 px-md-2">
                                <div id="allmap"></div>
                            </div>
                            <div class="col-md-6 px-md-2">
                                <div class="table-responsive tableDiv ">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Sr No.</th>
                                                <th class="text-center">States</th>
                                                <th class="text-center">NPS</th>
                                                <th class="text-center">Reponses </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center">1</td>
                                                <td class="text-center">Himachal Pradesh</td>
                                                <td class="text-center">99</td>
                                                <td class="text-center">4,002</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">2</td>
                                                <td class="text-center">Uttar Pradesh</td>
                                                <td class="text-center">68</td>
                                                <td class="text-center">3,968</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">3</td>
                                                <td class="text-center">Rajasthan</td>
                                                <td class="text-center">99</td>
                                                <td class="text-center">5,099</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">4</td>
                                                <td class="text-center">Uttarakhand</td>
                                                <td class="text-center">43</td>
                                                <td class="text-center">5,943</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">5</td>
                                                <td class="text-center">Punjab</td>
                                                <td class="text-center">50</td>
                                                <td class="text-center">5,099</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">6</td>
                                                <td class="text-center">Haryana</td>
                                                <td class="text-center">59</td>
                                                <td class="text-center">5,943</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="customPagination mt-4">
                                    <ul class="pagination">
                                        <li class="page-item previous-item">
                                            <a class="page-link" href="javascript:void(0);">
                                                <span><img src="{{ asset('dashboard-img/arrowprw.svg') }}"
                                                        width="6"></span>
                                            </a>
                                        </li>
                                        <li class="page-item active"><a class="page-link"
                                                href="javascript:void(0);">1</a>
                                        </li>
                                        <li class="page-item"><a class="page-link" href="javascript:void(0);">2</a>
                                        </li>
                                        <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a>
                                        </li>
                                        <li class="page-item"><a class="page-link p-2" href="javascript:void(0);"><img
                                                    src="{{ asset('dashboard-img/threedot.svg') }}" alt=""
                                                    width="36"></a></li>
                                        <li class="page-item next-item">
                                            <a class="page-link" href="javascript:void(0);">
                                                <span><img src="{{ asset('dashboard-img/arrownxt.svg') }}"
                                                        width="6"></span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="northTab">
                        <div class="row align-items-center mt-5">
                            <div class="col-md-6 px-md-2">
                                <div id="northmap"></div>
                            </div>
                            <div class="col-md-6 px-md-2">
                                <div class="table-responsive tableDiv ">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Sr No.</th>
                                                <th class="text-center">States</th>
                                                <th class="text-center">NPS</th>
                                                <th class="text-center">Reponses </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center">1</td>
                                                <td class="text-center">Bihar</td>
                                                <td class="text-center">99</td>
                                                <td class="text-center">4,002</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">2</td>
                                                <td class="text-center">Jharkhand</td>
                                                <td class="text-center">68</td>
                                                <td class="text-center">3,968</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">3</td>
                                                <td class="text-center">Odisha</td>
                                                <td class="text-center">99</td>
                                                <td class="text-center">5,099</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">4</td>
                                                <td class="text-center">West Bengal</td>
                                                <td class="text-center">43</td>
                                                <td class="text-center">5,943</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">5</td>
                                                <td class="text-center">Punjab</td>
                                                <td class="text-center">50</td>
                                                <td class="text-center">5,099</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">6</td>
                                                <td class="text-center">Haryana</td>
                                                <td class="text-center">59</td>
                                                <td class="text-center">5,943</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="customPagination mt-4">
                                    <ul class="pagination">
                                        <li class="page-item previous-item">
                                            <a class="page-link" href="javascript:void(0);">
                                                <span><img src="{{ asset('dashboard-img/arrowprw.svg') }}"
                                                        width="6"></span>
                                            </a>
                                        </li>
                                        <li class="page-item active"><a class="page-link"
                                                href="javascript:void(0);">1</a>
                                        </li>
                                        <li class="page-item"><a class="page-link" href="javascript:void(0);">2</a>
                                        </li>
                                        <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a>
                                        </li>
                                        <li class="page-item"><a class="page-link p-2" href="javascript:void(0);"><img
                                                    src="{{ asset('dashboard-img/threedot.svg') }}" alt=""
                                                    width="36"></a></li>
                                        <li class="page-item next-item">
                                            <a class="page-link" href="javascript:void(0);">
                                                <span><img src="{{ asset('dashboard-img/arrownxt.svg') }}"
                                                        width="6"></span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="eastTab">...</div>
                    <div class="tab-pane fade" id="southTab">...</div>
                    <div class="tab-pane fade" id="westTab">...</div>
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
        Highcharts.chart('npsPerformance', {
            chart: {
                backgroundColor: 'transparent' // Optional: Set background to transparent
            },
            title: {
                text: null,
            },
            credits: false,
            xAxis: [{
                categories: [
                    'Jul -24', 'Aug -24', 'Sep -24', 'Oct -24',
                ],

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
                data: [
                    90, 70, 55, 35,
                ],
                color: '#FFBA00'
            }, {
                name: 'NPS Score',
                type: 'line',
                data: [
                    45, 55, 70, 45,
                ],
                color: '#2BA0D6'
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
        (async () => {

            const topology = await fetch(
                'https://code.highcharts.com/mapdata/countries/in/in-all.topo.json'
            ).then(response => response.json());

            // Prepare demo data. Each data point can have a specific color
            const data = [{
                    'hc-key': 'in-py',
                    color: '#DBDBDB'
                }, // Puducherry
                {
                    'hc-key': 'in-ld',
                    color: '#DBDBDB'
                }, // Lakshadweep
                {
                    'hc-key': 'in-wb',
                    color: '#FFBA00'
                }, // West Bengal
                {
                    'hc-key': 'in-or',
                    color: '#DBDBDB',
                }, // Odisha
                {
                    'hc-key': 'in-br',
                    color: '#2A4575'
                }, // Bihar
                {
                    'hc-key': 'in-sk',
                    color: '#DBDBDB'
                }, // Sikkim
                {
                    'hc-key': 'in-ct',
                    color: '#DBDBDB'
                }, // Chhattisgarh
                {
                    'hc-key': 'in-tn',
                    color: '#A04B0E'
                }, // Tamil Nadu
                {
                    'hc-key': 'in-mp',
                    color: '#DBDBDB'
                }, // Madhya Pradesh
                {
                    'hc-key': 'in-2984',
                    color: '#F88236'
                }, // Gujrat
                {
                    'hc-key': 'in-ga',
                    color: '#DBDBDB'
                }, // Goa
                {
                    'hc-key': 'in-nl',
                    color: '#DBDBDB'
                }, // Nagaland
                {
                    'hc-key': 'in-mn',
                    color: '#DBDBDB'
                }, // Manipur
                {
                    'hc-key': 'in-ar',
                    color: '#DBDBDB'
                }, // Arunachal Pradesh
                {
                    'hc-key': 'in-mz',
                    color: '#DBDBDB'
                }, // Mizoram
                {
                    'hc-key': 'in-tr',
                    color: '#DBDBDB'
                }, // Tripura
                {
                    'hc-key': 'in-3464',
                    color: '#DBDBDB'
                }, // Dadra and Nagar Haveli
                {
                    'hc-key': 'in-dl',
                    color: '#DBDBDB'
                }, // Delhi
                {
                    'hc-key': 'in-hr',
                    color: '#DBDBDB'
                }, // Haryana
                {
                    'hc-key': 'in-ch',
                    color: '#DBDBDB'
                }, // Chandigarh
                {
                    'hc-key': 'in-hp',
                    color: '#DBDBDB'
                }, // Himachal Pradesh
                {
                    'hc-key': 'in-jk',
                    color: '#DBDBDB'
                }, // Jammu and Kashmir
                {
                    'hc-key': 'in-kl',
                    color: '#DBDBDB'
                }, // Kerala
                {
                    'hc-key': 'in-ka',
                    color: '#616365'
                }, // Karnataka
                {
                    'hc-key': 'in-dn',
                    color: 'rgba(211, 74, 51, .35)F'
                }, // Dadar Nagar Haveli
                {
                    'hc-key': 'in-mh',
                    color: '#A5A2AA'
                }, // Maharashtra
                {
                    'hc-key': 'in-as',
                    color: '#DBDBDB'
                }, // Assam
                {
                    'hc-key': 'in-ap',
                    color: '#DBDBDB'
                }, // Andhra Pradesh
                {
                    'hc-key': 'in-ml',
                    color: '#DBDBDB'
                }, // Meghalaya
                {
                    'hc-key': 'in-pb',
                    color: '#DBDBDB'
                }, // Punjab
                {
                    'hc-key': 'in-rj',
                    color: '#DBDBDB'
                }, // Rajasthan
                {
                    'hc-key': 'in-up',
                    color: '#9A7000'
                }, // Uttar Pradesh
                {
                    'hc-key': 'in-ut',
                    color: '#DBDBDB'
                }, // Uttarakhand
                {
                    'hc-key': 'in-jh',
                    color: '#DBDBDB'
                } // Jharkhand
            ];

            // Create the chart
            $(function() {
                Highcharts.mapChart('allmap', {
                    chart: {
                        map: topology,
                    },

                    title: {
                        text: null
                    },


                    tooltip: {
                        formatter: function() {
                            const stateData = this.point;
                            return `
<b>${stateData.name || 'Unknown State'}</b><br>
NPS: ${stateData.nps || 'N/A'}<br>
Responses: ${stateData.responses || 'N/A'}<br>
`;
                        }
                    },
                    legend: {
                        enabled: false // Disable the legend
                    },
                    series: [{
                        data: data,
                        name: 'State-wise Colors',
                        borderColor: 'white', // Set the border color to white
                        borderWidth: 1, // Set the border width to 1,
                        states: {
                            hover: {
                                borderColor: 'white', // Set the border color to white
                            }
                        },
                        dataLabels: {
                            enabled: false,
                        }
                    }]
                });



                $('.highcharts-credits').hide();
            });
        })();
        (async () => {

            const topology = await fetch(
                'https://code.highcharts.com/mapdata/countries/in/in-all.topo.json'
            ).then(response => response.json());

            // Prepare demo data. Each data point can have a specific color
            const data = [{
                    'hc-key': 'in-py',
                    color: '#DBDBDB'
                }, // Puducherry
                {
                    'hc-key': 'in-ld',
                    color: '#DBDBDB'
                }, // Lakshadweep
                {
                    'hc-key': 'in-wb',
                    color: '#FFBA00'
                }, // West Bengal
                {
                    'hc-key': 'in-or',
                    color: '#DBDBDB',
                }, // Odisha
                {
                    'hc-key': 'in-br',
                    color: '#2A4575'
                }, // Bihar
                {
                    'hc-key': 'in-sk',
                    color: '#DBDBDB'
                }, // Sikkim
                {
                    'hc-key': 'in-ct',
                    color: '#DBDBDB'
                }, // Chhattisgarh
                {
                    'hc-key': 'in-tn',
                    color: '#A04B0E'
                }, // Tamil Nadu
                {
                    'hc-key': 'in-mp',
                    color: '#DBDBDB'
                }, // Madhya Pradesh
                {
                    'hc-key': 'in-2984',
                    color: '#F88236'
                }, // Gujrat
                {
                    'hc-key': 'in-ga',
                    color: '#DBDBDB'
                }, // Goa
                {
                    'hc-key': 'in-nl',
                    color: '#DBDBDB'
                }, // Nagaland
                {
                    'hc-key': 'in-mn',
                    color: '#DBDBDB'
                }, // Manipur
                {
                    'hc-key': 'in-ar',
                    color: '#DBDBDB'
                }, // Arunachal Pradesh
                {
                    'hc-key': 'in-mz',
                    color: '#DBDBDB'
                }, // Mizoram
                {
                    'hc-key': 'in-tr',
                    color: '#DBDBDB'
                }, // Tripura
                {
                    'hc-key': 'in-3464',
                    color: '#DBDBDB'
                }, // Dadra and Nagar Haveli
                {
                    'hc-key': 'in-dl',
                    color: '#DBDBDB'
                }, // Delhi
                {
                    'hc-key': 'in-hr',
                    color: '#DBDBDB'
                }, // Haryana
                {
                    'hc-key': 'in-ch',
                    color: '#DBDBDB'
                }, // Chandigarh
                {
                    'hc-key': 'in-hp',
                    color: '#DBDBDB'
                }, // Himachal Pradesh
                {
                    'hc-key': 'in-jk',
                    color: '#DBDBDB'
                }, // Jammu and Kashmir
                {
                    'hc-key': 'in-kl',
                    color: '#DBDBDB'
                }, // Kerala
                {
                    'hc-key': 'in-ka',
                    color: '#616365'
                }, // Karnataka
                {
                    'hc-key': 'in-dn',
                    color: 'rgba(211, 74, 51, .35)F'
                }, // Dadar Nagar Haveli
                {
                    'hc-key': 'in-mh',
                    color: '#A5A2AA'
                }, // Maharashtra
                {
                    'hc-key': 'in-as',
                    color: '#DBDBDB'
                }, // Assam
                {
                    'hc-key': 'in-ap',
                    color: '#DBDBDB'
                }, // Andhra Pradesh
                {
                    'hc-key': 'in-ml',
                    color: '#DBDBDB'
                }, // Meghalaya
                {
                    'hc-key': 'in-pb',
                    color: '#DBDBDB'
                }, // Punjab
                {
                    'hc-key': 'in-rj',
                    color: '#DBDBDB'
                }, // Rajasthan
                {
                    'hc-key': 'in-up',
                    color: '#9A7000'
                }, // Uttar Pradesh
                {
                    'hc-key': 'in-ut',
                    color: '#DBDBDB'
                }, // Uttarakhand
                {
                    'hc-key': 'in-jh',
                    color: '#DBDBDB'
                } // Jharkhand
            ];

            // Create the chart
            $(function() {
                Highcharts.mapChart('northmap', {
                    chart: {
                        map: topology,
                    },

                    title: {
                        text: null
                    },


                    tooltip: {
                        formatter: function() {
                            const stateData = this.point;
                            return `
<b>${stateData.name || 'Unknown State'}</b><br>
NPS: ${stateData.nps || 'N/A'}<br>
Responses: ${stateData.responses || 'N/A'}<br>
`;
                        }
                    },
                    legend: {
                        enabled: false // Disable the legend
                    },
                    series: [{
                        data: data,
                        name: 'State-wise Colors',
                        borderColor: 'white', // Set the border color to white
                        borderWidth: 1, // Set the border width to 1,
                        states: {
                            hover: {
                                borderColor: 'white', // Set the border color to white
                            }
                        },
                        dataLabels: {
                            enabled: false,
                        }
                    }]
                });



                $('.highcharts-credits').hide();
            });
        })();
    </script>
@endsection
