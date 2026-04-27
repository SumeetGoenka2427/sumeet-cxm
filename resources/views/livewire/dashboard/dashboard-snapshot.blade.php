<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <h2 class="fs-5 mb-0">Snapshot</h2>

            {{-- <div class="col-md-auto ms-auto d-flex gap-2 align-items-center">
                <button class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <button class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-download"></i> Export Data
                </button>
            </div> --}}
        </div>

        <div class="row px-lg-1">
            <div class="col-lg-4 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-purple">
                            <i class="bi bi-bar-chart"></i>
                        </div>
                        <span class="green-badge">+12.5%</span>
                    </div>
                    <p class="mb-0">Global NPS Score</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">71</b>
                </div>
            </div>
            <div class="col-lg-4 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-green">
                            <i class="bi bi-pie-chart"></i>
                        </div>
                        <span class="red-badge">-8.1%</span>
                    </div>
                    <p class="mb-0">Sentiment Score</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">64% Positive</b>
                </div>
            </div>
            <div class="col-lg-4 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-orange">
                            <i class="bi bi-bar-chart-line"></i>

                        </div>
                        <span class="green-badge">+4.2%</span>
                    </div>
                    <p class="mb-0">Action Planning</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">24.8%</b>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class=" mb-3">
                <h6 class="fs-6 mb-0 fw-semibold text-capitalize">Channel Performance</h6>
                <small class="text-muted">Breakdown of sentiment by communication channel.</small>
            </div>

            <div class="cp-mini-wrapper">
                <div class="cp-mini-card">
                    <div class="cardIcon icon-purple mx-auto">
                        <i class="bi bi-globe cp-mini-icon "></i>
                    </div>
                    <div class="cp-mini-title">Web Store</div>
                    <div class="cp-mini-value">74</div>
                    <div class="cp-mini-growth cp-green">+2.4%</div>
                </div>

                <div class="cp-mini-card">
                    <div class="cardIcon icon-orange mx-auto">
                        <i class="bi bi-envelope cp-mini-icon"></i>
                    </div>
                    <div class="cp-mini-title">Email Surveys</div>
                    <div class="cp-mini-value">68</div>
                    <div class="cp-mini-growth cp-red">-1.1%</div>
                </div>

                <div class="cp-mini-card">
                    <div class="cardIcon icon-green mx-auto">
                        <i class="bi bi-phone cp-mini-icon"></i>
                    </div>
                    <div class="cp-mini-title">Mobile App</div>
                    <div class="cp-mini-value">82</div>
                    <div class="cp-mini-growth cp-green">+5.2%</div>
                </div>
            </div>

        </div>

        <div class="cardBox mb-3">
            <h6 class="fs-6 mb-3 fw-semibold text-capitalize">Performance Highlights</h6>
            <div class="row">
                <div class="col-md-6 px-md-2 mb-3 mb-md-0">
                    <div class="cp-highlight cp-highlight-green">
                        <div class="cp-highlight-header">
                            <div class="cp-highlight-title text-success">
                                <i class="bi bi-check-circle"></i> Key Positive Drivers
                            </div>
                            <a href="#" class="cp-deep-link cp-deep-green">Deep Dive ></a>
                        </div>
                        <div>
                            <strong class="d-block">Checkout Speed & UI Clarity</strong>
                            <p>Customers highly appreciate the updated checkout flow. "Fastest purchase experience"
                                is a recurring positive comment.
                            </p>
                        </div>
                        <hr class="my-2">
                        <div>
                            <strong class="d-block">RECOMMENDATION:</strong>
                            <p> Scale the simplified UI patterns to the product discovery pages.</p>
                        </div>

                    </div>
                </div>
                <div class="col-md-6 px-md-2">
                    <div class="cp-highlight cp-highlight-red">
                        <div class="cp-highlight-header">
                            <div class="cp-highlight-title text-danger">
                                <i class="bi bi-x-circle"></i> Key Negative Drivers
                            </div>
                            <a href="#" class="cp-deep-link cp-deep-red">Deep Dive ></a>
                        </div>
                        <div>
                            <strong class="d-block">Support Response Latency</strong>
                            <p>Wait times for chat support exceed 15 mins. Users report "Frustrated by robotic initial
                                responses."</p>
                        </div>
                        <hr class="my-2">
                        <div>
                            <strong class="d-block">RECOMMENDATION:</strong>
                            <p> Implement AI triage to resolve 40% of common queries instantly.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                <div class="">
                    <h6 class="fs-6 mb-0 fw-semibold text-capitalize">Touchpoint Analysis</h6>
                    <small class="text-muted">NPS and Sentiment scores across journey touchpoints.</small>
                </div>
                <div class="tp-toggle">
                    <button class="active">All</button>
                    <button>Top</button>
                </div>
            </div>
            <div class="tp-row">
                <div class="tp-icon"><i class="bi bi-globe"></i></div>
                <div class="w-100">
                    <div class="d-flex align-items-end gap-3 justify-content-between">
                        <div class="tp-name">Website Experience</div>
                        <div class="ms-auto">
                            <div class="tp-metric">NPS</div>
                            <div class="tp-value">+42</div>
                        </div>
                        <div>
                            <div class="tp-metric">SENTIMENT</div>
                            <div class="tp-value">84%</div>
                        </div>
                    </div>
                    <div class="tp-progress">
                        <div class="tp-bar" style="width:85%"></div>
                    </div>
                    <div class="d-flex align-items-center gap-3 justify-content-between">
                        <div class="tp-feedback">1,240 feedback entries</div>
                        <div class="tp-bottom gap-3">
                            <span class="tp-status-positive">Positive</span>
                            <a href="#" class="tp-link">Deep Dive ></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tp-row">
                <div class="tp-icon"><i class="bi bi-phone"></i></div>
                <div class="w-100">
                    <div class="d-flex align-items-end gap-3 justify-content-between">
                        <div class="tp-name">Mobile Application</div>
                        <div class="ms-auto">
                            <div class="tp-metric">NPS</div>
                            <div class="tp-value">+43</div>
                        </div>
                        <div>
                            <div class="tp-metric">SENTIMENT</div>
                            <div class="tp-value">80%</div>
                        </div>
                    </div>
                    <div class="tp-progress">
                        <div class="tp-bar" style="width:80%"></div>
                    </div>
                    <div class="d-flex align-items-center gap-3 justify-content-between">
                        <div class="tp-feedback">1,890 feedback entries</div>
                        <div class="tp-bottom gap-3">
                            <span class="tp-status-positive">Positive</span>
                            <a href="#" class="tp-link">Deep Dive ></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tp-row">
                <div class="tp-icon"><i class="bi bi-credit-card"></i></div>
                <div class="w-100">
                    <div class="d-flex align-items-end gap-3 justify-content-between">
                        <div class="tp-name">Checkout Process</div>
                        <div class="ms-auto">
                            <div class="tp-metric">NPS</div>
                            <div class="tp-value">+12</div>
                        </div>
                        <div>
                            <div class="tp-metric">SENTIMENT</div>
                            <div class="tp-value">65%</div>
                        </div>
                    </div>
                    <div class="tp-progress">
                        <div class="tp-bar" style="width:65%"></div>
                    </div>
                    <div class="d-flex align-items-center gap-3 justify-content-between">
                        <div class="tp-feedback">1,890 feedback entries</div>
                        <div class="tp-bottom gap-3">
                            <span class="tp-status-neutral">Neutral</span>
                            <a href="#" class="tp-link">Deep Dive ></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tp-row">
                <div class="tp-icon"><i class="bi bi-headphones"></i></div>
                <div class="w-100">
                    <div class="d-flex align-items-end gap-3 justify-content-between">
                        <div class="tp-name">Customer Support</div>
                        <div class="ms-auto">
                            <div class="tp-metric">NPS</div>
                            <div class="tp-value">+35</div>
                        </div>
                        <div>
                            <div class="tp-metric">SENTIMENT</div>
                            <div class="tp-value">78%</div>
                        </div>
                    </div>
                    <div class="tp-progress">
                        <div class="tp-bar" style="width:78%"></div>
                    </div>
                    <div class="d-flex align-items-center gap-3 justify-content-between">
                        <div class="tp-feedback">1,100 feedback entries</div>
                        <div class="tp-bottom gap-3">
                            <span class="tp-status-improving">Improving</span>
                            <a href="#" class="tp-link">Deep Dive ></a>
                        </div>
                    </div>
                </div>
            </div>
            <button class="tp-btn">View Full Journey Analytics</button>
        </div>
        <div class="cardBox mb-3">
            <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                <div class="">
                    <h5 class="fs-6 fw-semibold text-capitalize mb-0">Trend</h5>
                    <small class="text-muted">Comparative analysis over 30 days</small>
                </div>
                <div class="tp-toggle">
                    <button class="active">NPS Trend</button>
                    <button>CSAT Trend</button>
                </div>
            </div>

            <div class="mt-3">
                <div id="trendChart" height="80"></div>
            </div>
        </div>

    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/11.4.0/highcharts.js"></script>
<script>
    Highcharts.chart('trendChart', {
        chart: {
            type: 'area',
            backgroundColor: 'transparent'
        },

        title: {
            text: null
        },
        credits: {
            enabled: false
        },

        xAxis: {
            categories: ['Oct 01', 'Oct 05', 'Oct 10', 'Oct 15', 'Oct 20', 'Oct 25', 'Oct 30'],
            tickmarkPlacement: 'on',
            lineColor: '#eee'
        },

        yAxis: {
            title: {
                text: null
            },
            gridLineColor: '#f1f1f1'
        },

        tooltip: {
            shared: true,
            valueSuffix: '%'
        },

        legend: {
            align: 'right',
            verticalAlign: 'top'
        },

        plotOptions: {
            area: {
                fillOpacity: 0.1,
                marker: {
                    radius: 3
                }
            }
        },

        series: [{
                name: 'NPS Score',
                data: [65, 67, 63, 71, 73, 75, 74],
                color: '#4c6ef5'
            },
            {
                name: 'CSAT %',
                data: [82, 83, 85, 86, 84, 88, 87],
                color: '#f06595'
            }
        ]
    });
</script>
