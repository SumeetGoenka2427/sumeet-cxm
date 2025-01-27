@extends('layouts.new-app')
@section('content')
    <div class="dashboardMain">
        <div class="profileHeader">
            <div class="d-flex align-items-center gap-2">

            </div>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <button data-bs-toggle="dropdown" class="border-0 bg-transparent ms-2"><img
                            src="{{ asset('dashboard-img/calender-round.svg') }}" width="40" alt="calender-image"></button>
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
        <div class="container-fluid">
            <div class="cardBox mb-3">
                <h3 class="fs-7 fw-semibold mb-3">Category Sentiment</h3>

                <div class="row innerCont">
                    <div class="col-md-4">
                        <span class="heading fw-bold d-block mb-3 text-warning">Free Text Categorization</span>
                        <ul class="nav nav-pills Departmentwise sentiment mb-3">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#freeTxt1"
                                    type="button">
                                    Lorem Ipsum
                                    <div class="d-flex justify-content-between mt-2">
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">62%</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="red">2.5</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">57</b></span>
                                        </div>
                                    </div>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#freeTxt2" type="button">
                                    Dummy Text
                                    <div class="d-flex justify-content-between mt-2">
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">62%</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="red">2.5</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">57</b></span>
                                        </div>
                                    </div>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#freeTxt3" type="button">
                                    Dummy Text
                                    <div class="d-flex justify-content-between mt-2">
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">62%</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="red">2.5</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">57</b></span>
                                        </div>
                                    </div>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#freeTxt4" type="button">
                                    Dummy Text
                                    <div class="d-flex justify-content-between mt-2">
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">62%</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="red">2.5</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">57</b></span>
                                        </div>
                                    </div>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#freeTxt5" type="button">
                                    Dummy Text
                                    <div class="d-flex justify-content-between mt-2">
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">62%</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="red">2.5</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">57</b></span>
                                        </div>
                                    </div>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#freeTxt6"
                                    type="button">
                                    Dummy Text
                                    <div class="d-flex justify-content-between mt-2">
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">62%</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="red">2.5</b></span>
                                        </div>
                                        <div class="contribution">
                                            <span>Dummy Text <b class="warning">57</b></span>
                                        </div>
                                    </div>
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-8">
                        <span class="fw-bold heading d-block mb-3 text-warning">Sentiment Analysis</span>
                        <div class="tab-content contextTab">
                            <div class="tab-pane fade show active" id="freeTxt1">
                                <div id="chart2"></div>
                            </div>
                            <div class="tab-pane fade" id="freeTxt2">
                                2
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div>
                        <img src="{{ asset('dashboard-img/cloud-bg.png') }}" alt="" class="w-100 h-100 py-3">
                    </div>
                    <div class="tabs-al-cloud mb-3">
                        <ul class="nav nav-pills clouds justify-content-end" role="tablist">
                            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill"
                                    data-bs-target="#tabAll" type="button">Overall</button>
                            </li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill"
                                    data-bs-target="#tabPromotor" type="button">Promotor</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill"
                                    data-bs-target="#tabPassive" type="button">Passive</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill"
                                    data-bs-target="#TabDetractor" type="button">Detractor</button></li>
                        </ul>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="tabAll">
                            <figure class="p-3"><a href="#" data-bs-toggle="modal"><img
                                        src="{{ asset('dashboard-img/graph.svg') }}"></a>
                            </figure>
                        </div>
                        <div class="tab-pane fade" id="tabPromotor">
                            <figure class="p-3"><a href="#" data-bs-toggle="modal"><img src="{{ asset('dashboard-img/graph.svg') }}">
                                </a></figure>
                        </div>
                        <div class="tab-pane fade" id="tabPassive">
                            <figure class="p-3"><a href="#" data-bs-toggle="modal"><img src="{{ asset('dashboard-img/graph.svg') }}">
                                </a></figure>
                        </div>
                        <div class="tab-pane fade" id="TabDetractor">
                            <figure class="p-3"><a href="#" data-bs-toggle="modal"><img src="{{ asset('dashboard-img/graph.svg') }}">
                                </a></figure>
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
    <script>
        Highcharts.chart('chart2', {
            chart: {
                type: 'bar'
            },
            title: {
                text: ''
            },
            xAxis: {
                categories: ['Positive', 'Neutral', 'Negative'],
                lineColor: 'transparent',
                lineWidth: 0,
                gridLineWidth: 0,
                gridLineDashStyle: 'dash'
            },
            yAxis: {
                min: 0,
                title: {
                    text: ''
                },
                lineColor: 'transparent',
                lineWidth: 0,
                gridLineWidth: 1,
                gridLineDashStyle: 'dash'
            },
            legend: {
                reversed: true
            },
            plotOptions: {
                series: {
                    stacking: 'normal',
                    dataLabels: {
                        enabled: false
                    }
                }
            },
            series: [{
                name: 'CATEGORY SENTIMENT',
                color: '#A4C45D',
                data: [{
                        y: 6750,
                        color: '#3AC16B'
                    },
                    {
                        y: 1270,
                        color: '#FFB740'
                    },
                    {
                        y: 6000,
                        color: '#F51818'
                    }
                ],
            }]
        });
    </script>
@endsection
