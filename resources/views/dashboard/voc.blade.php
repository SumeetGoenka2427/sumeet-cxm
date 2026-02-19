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
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#freeTxt6" type="button">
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
                    <div class="boxDiv w-100 position-relative mb-3" id="word-cloud">

                        <div class="world_Cloud bg-gradient mb-3">
                            <div class="w-100 h-100">
                                <img src="{{ asset('dashboard-img/cloud-bg.png') }}" alt=""
                                    class="w-100 h-100 py-3">
                            </div>
                        </div>
                        <div class="preg d-flex mb-3">
                            <i class="bi bi-info-circle-fill"></i>&nbsp;
                            <p class="fontsi12 text-black m-0 ps-1">Word clouds are visual representations of text
                                data, where the size of each word indicates its frequency or importance in the
                                dataset.</p>
                        </div>

                        <div class="tbs-all d-flex justify-content-between align-items-center">
                            <div class="Expt">

                            </div>
                            <div class="tabs-al-cloud">
                                <ul class="nav nav-pills clouds mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item">
                                        <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-home" type="button" role="tab"
                                            style="padding: 8px 38px;" aria-controls="pills-home"
                                            aria-selected="true">All</button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-profile" type="button" role="tab"
                                            aria-controls="pills-profile" aria-selected="false">Promoter</button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-contact" type="button" role="tab"
                                            aria-controls="pills-contact" aria-selected="false">Passive</button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link" id="pills-disabled-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-disabled" type="button" role="tab"
                                            aria-controls="pills-disabled" aria-selected="false">Detractor</button>
                                    </li>
                                </ul>

                            </div>

                        </div>
                        <div class="position-relative w-100" style="min-height:300px;">
                            <div class="Dashboardloader" style="display:none">
                                <img src="../img/loader.gif">
                            </div>
                            <div class="tab-content tbbbb" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                    aria-labelledby="pills-home-tab" tabindex="0">

                                </div>
                                <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                    aria-labelledby="pills-profile-tab" tabindex="0">...</div>
                                <div class="tab-pane fade" id="pills-contact" role="tabpanel"
                                    aria-labelledby="pills-contact-tab" tabindex="0">...</div>
                                <div class="tab-pane fade" id="pills-disabled" role="tabpanel"
                                    aria-labelledby="pills-ste-tab" tabindex="0">...</div>
                                <div class="tab-pane fade" id="pills-ste" role="tabpanel"
                                    aria-labelledby="pills-ste-tab" tabindex="0">...</div>
                            </div>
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
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });
        // wordcloud ajax
        $.ajax({
            url: "{{ route('survey.word-cloud') }}",
            method: "POST",
            data: {
                survey_id: '{{ $survey_id }}',
                start_date: '{{ $start_date }}',
                end_date: '{{ $end_date }}',
                SERVICECENTRE: SERVICECENTRE
            },
            beforeSend: function() {
                $(".Dashboardloader").show();
            },
            success: function(response) {
                $(".Dashboardloader").hide();
                allData = response.word_cloud_all.replace(/[^A-Za-z0-9\w\ -]/g, '');
                promoterData = response.word_cloud_promoter.replace(/[^A-Za-z0-9\w\ -]/g, '');
                passiveData = response.word_cloud_passive.replace(/[^A-Za-z0-9\w\ -]/g, '');
                detractorData = response.word_cloud_detrector.replace(/[^A-Za-z0-9\w\ -]/g, '');
                // create charts for all tabs on page load
                createChart('pills-home', processData(allData));
                createChart('pills-profile', processData(promoterData));
                createChart('pills-contact', processData(passiveData));
                createChart('pills-disabled', processData(detractorData));
                // Perform any further processing or display the data as needed
            },
            error: function(xhr, status, error) {
                console.log("Error: " + error);
            }
        });
        // Handle tab change event
        $('.clouds button').on('shown.bs.tab', function(e) {
            var tabId = e.target.getAttribute('aria-controls');
            var chartData = [];
            // get data based on active tab
            switch (tabId) {
                case 'pills-home':
                    chartData = processData(allData);
                    break;
                case 'pills-profile':
                    chartData = processData(promoterData);
                    break;
                case 'pills-contact':
                    chartData = processData(passiveData);
                    break;
                case 'pills-disabled':
                    chartData = processData(detractorData);
                    break;
            }

            // create chart for active tab
            createChart(tabId, chartData);
        });
    </script>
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

    <!-- wordcloud script -->
    <script>
        function createChart(id, data) {
            var options = {
                chart: {
                    height: '70%'
                },
                plotOptions: {
                    wordcloud: {
                        point: {
                            enabled: false
                        }
                    }
                },
                series: [{
                    type: 'wordcloud',
                    data: data,
                    name: 'Level',
                    spiral: 'archimedean',
                    point: {
                        events: {
                            click: function(event) {}
                        }
                    },
                    rotation: {
                        from: 0,
                        to: 0
                    },
                }],
                credits: {
                    enabled: false
                },
                title: {
                    text: ''
                }
            };
            Highcharts.chart(id, options, function(chart) {
                chart.series[0].data.forEach(function(point) {});
            });
        }

        function processData(data) {
            var lines = data.split(/[,\. ]+/g);
            var processedData = [];
            lines.forEach(function(word) {
                var obj = processedData.find(function(obj) {
                    return obj.name === word;
                });
                if (obj) {
                    obj.weight += 1;
                } else {
                    if (processedData.length < 25) {
                        processedData.push({
                            name: word,
                            weight: 1
                        });
                    }
                }
            });
            return processedData;
        }

        function renderChart(data) {
            var chartData = processData(data);
            Highcharts.chart('chart-container', {
                series: [{
                    type: 'wordcloud',
                    data: chartData,
                    name: 'Word Frequency'
                }],
                title: {
                    text: 'Word Frequency Chart'
                },
                plotOptions: {
                    wordcloud: {
                        minFontSize: 10,
                        maxFontSize: 100
                    }
                }
            });
        }
    </script>
@endsection
