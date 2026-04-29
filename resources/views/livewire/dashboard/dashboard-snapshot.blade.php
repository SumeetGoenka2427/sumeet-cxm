<div class="container">
    @livewire('survey.survey-sidebar', ['campaignId' => $campaignId])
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
        @livewire('filters', ['campaignId' => $campaignId])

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
                    <b class="border-end-0  fs-5 text-black fw-bold">{{ $globalNps }}</b>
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
                    <b class="border-end-0  fs-5 text-black fw-bold">{{ $allSurveySentiment }}</b>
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
                    <b class="border-end-0  fs-5 text-black fw-bold">{{ $totalActionPlanning }}%</b>
                </div>
            </div>
        </div>

        <div class="cardBox mb-3">
            <div class="mb-3">
                <h6 class="fs-6 mb-0 fw-semibold text-capitalize">Channel Performance</h6>
                <small class="text-muted">Breakdown of sentiment by communication channel.</small>
            </div>

            <div class="cp-mini-wrapper">
                @foreach ($channelPerformance as $channel)
                    <div class="cp-mini-card">

                        {{-- ICON + COLOR --}}
                        <div
                            class="cardIcon
                    @if ($channel['channel'] == 'Marketplace') icon-purple
                    @elseif($channel['channel'] == 'Website') icon-orange
                    @else icon-green @endif mx-auto">

                            <i
                                class="bi
                        @if ($channel['channel'] == 'Marketplace') bi-shop
                        @elseif($channel['channel'] == 'Website') bi-globe
                        @else bi-building @endif cp-mini-icon">
                            </i>
                        </div>

                        {{-- TITLE --}}
                        <div class="cp-mini-title">
                            {{ $channel['channel'] }}
                        </div>

                        {{-- NPS VALUE --}}
                        <div class="cp-mini-value">
                            {{ $channel['nps'] }}
                        </div>

                        {{-- GROWTH --}}
                        <div
                            class="cp-mini-growth
                    {{ $channel['growth'] >= 0 ? 'cp-green' : 'cp-red' }}">

                            {{ $channel['growth'] >= 0 ? '+' : '' }}{{ $channel['growth'] }}%
                        </div>

                    </div>
                @endforeach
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
            @foreach ($this->touchpoints as $item)
                <div class="tp-row">
                    <div class="tp-icon">
                        <i class="bi bi-bar-chart"></i>
                    </div>

                    <div class="w-100">
                        <div class="d-flex align-items-end gap-3 justify-content-between">

                            <div class="tp-name">{{ $item['name'] }}</div>

                            <div class="ms-auto">
                                <div class="tp-metric">{{ $item['type'] }}</div>
                                <div class="tp-value">
                                    @if ($item['type'] === 'NPS')
                                        {{ $item['score'] > 0 ? '+' : '' }}{{ $item['score'] }}
                                    @else
                                        {{ $item['score'] }}
                                    @endif
                                </div>
                            </div>

                            <div>
                                <div class="tp-metric">SENTIMENT</div>
                                <div class="tp-value">
                                    {{ $item['sentiment'] }}
                                </div>
                            </div>
                        </div>

                        <div class="tp-progress">
                            <div class="tp-bar" style="width: {{ $item['progress'] }}%"></div>
                        </div>

                        <div class="d-flex align-items-center gap-3 justify-content-between">
                            {{-- <div class="tp-feedback">-- feedback entries</div> --}}

                            <div class="tp-bottom gap-3">
                                <span class="tp-status-positive">
                                    {{ $item['sentiment'] }}
                                </span>
                                <a href="#" class="tp-link">Deep Dive ></a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <button class="tp-btn">View Full Journey Analytics</button>
        </div>
        <div class="cardBox mb-3">
            <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                <div class="">
                    <h5 class="fs-6 fw-semibold text-capitalize mb-0">Trend</h5>
                    <small class="text-muted">Comparative analysis over 30 days</small>
                </div>
                {{-- <div class="tp-toggle">
                    <button class="active">NPS Trend</button>
                    <button>CSAT Trend</button>
                </div> --}}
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
            categories: ['Apr 01', 'Apr 05', 'Apr 10', 'Apr 15', 'Apr 20', 'Apr 25', 'Apr 29'],
            tickmarkPlacement: 'on',
            lineColor: '#eee'
        },

        yAxis: {
            title: {
                text: null
            },
            min: 0,
            max: 100,
            gridLineColor: '#f1f1f1'
        },

        tooltip: {
            shared: true,
            valueSuffix: ''
        },

        legend: {
            align: 'right',
            verticalAlign: 'top'
        },

        plotOptions: {
            area: {
                fillOpacity: 0.08,
                marker: {
                    radius: 3
                }
            }
        },

        series: [{
                name: 'NPS Score',
                data: [26, 29, 27, 32, 35, 38, 40], // ends at global NPS = 40
                color: '#4c6ef5'
            },
            {
                name: 'CSAT %',
                data: [62, 65, 67, 69, 72, 75, 74], // realistic CSAT range
                color: '#f06595'
            }
        ]
    });
</script>
