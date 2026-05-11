<div class="container">
    @livewire('survey.survey-sidebar', ['campaignId' => $campaignId])
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')

        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <h2 class="fs-5 mb-0">Snapshot Dashboard</h2>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0 fw-semibold"></h6>

            <button class="btn btn-outline-secondary btn-sm px-3" type="button" data-bs-toggle="collapse"
                data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
                <i class="bi bi-funnel"></i> Filters
            </button>

        </div>

        <div class="collapse" id="filterCollapse" wire:ignore.self>
            @livewire('filters', ['campaignId' => $campaignId])
        </div>


        <div class="row px-lg-1">
            <div class="col-lg-4 mb-3 px-lg-2">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-purple">
                            <i class="bi bi-bar-chart"></i>
                        </div>
                    </div>

                    <p class="mb-1">NPS Score</p>
                    <b class="fs-5 text-black fw-bold">{{ $globalNps }}</b>


                    <div class="d-flex justify-content-between gap-3 mt-2 small ">
                        <div class="text-success fs-7">
                            Promoters: {{ $totalPramoters }}
                        </div>

                        <div class="text-danger fs-7">
                            Detractors: {{ $totalDetractors }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-3 px-lg-2">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-green">
                            <i class="bi bi-pie-chart"></i>
                        </div>
                    </div>
                    <p class="mb-0">Sentiment Score</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">{{ $allSurveySentiment }}</b>
                </div>
            </div>
            <div class="col-lg-4 mb-3 px-lg-2">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-orange">
                            <i class="bi bi-bar-chart-line"></i>

                        </div>
                    </div>
                    <p class="mb-0">Action Planning</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">{{ $totalActionPlanning }}%</b>
                </div>
            </div>
        </div>

        <div class="cardBox mb-3">
            <div class="">
                @livewire('key-analytics', ['campaignId' => $campaignId])
            </div>


            {{-- <div class="cp-mini-wrapper">

                @foreach ($channelPerformance as $channel)
                    <div class="cp-mini-card">


                        <div
                            class="cardIcon
                    @if ($channel['channel'] == 'Website') icon-purple
                    @elseif($channel['channel'] == 'SMS') icon-orange
                    @else icon-green @endif mx-auto">

                            <i
                                class="bi
                        @if ($channel['channel'] == 'Website') bi-globe
                        @elseif($channel['channel'] == 'SMS') bi-shop
                        @else bi-building @endif cp-mini-icon">
                            </i>
                        </div>


                        <div class="cp-mini-title">
                            {{ $channel['channel'] }}
                        </div>


                        <div class="cp-mini-value">
                            {{ $channel['nps'] }}
                        </div>


                        <div
                            class="cp-mini-growth
                    {{ $channel['growth'] >= 0 ? 'cp-green' : 'cp-red' }}">

                            {{ $channel['growth'] >= 0 ? '+' : '' }}{{ $channel['growth'] }}%
                        </div>

                    </div>
                @endforeach
            </div> --}}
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
                            <a href="{{ route('dashboard.sentiment-analysis', ['id' => base64_encode($campaignId)]) }}"
                                class="cp-deep-link cp-deep-green">Deep Dive ></a>
                        </div>
                        <div>
                            <strong class="d-block">Quick turnaround time</strong>
                            <p>Speed and efficiency in processing applications, approvals, and disbursements with
                                minimal delays.
                            </p>
                        </div>
                        <hr class="my-2">
                        <div>
                            <strong class="d-block">RECOMMENDATION:</strong>
                            <p> Streamline workflows using automation, reduce manual dependencies, and enable real-time
                                status tracking for faster decision-making.
                            </p>
                        </div>

                    </div>
                </div>
                <div class="col-md-6 px-md-2">
                    <div class="cp-highlight cp-highlight-red">
                        <div class="cp-highlight-header">
                            <div class="cp-highlight-title text-danger">
                                <i class="bi bi-x-circle"></i> Key Negative Drivers
                            </div>
                            <a href="{{ route('dashboard.sentiment-analysis', ['id' => base64_encode($campaignId)]) }}"
                                class="cp-deep-link cp-deep-red">Deep Dive ></a>
                        </div>
                        <div>
                            <strong class="d-block">Lack of real-time application tracking</strong>
                            <p>Providing customers with live visibility into their loan application status at every
                                stage of the journey.
                            </p>
                        </div>
                        <hr class="my-2">
                        <div>
                            <strong class="d-block">RECOMMENDATION:</strong>
                            <p> Implement digital dashboards with automated status updates and proactive notifications
                                via SMS/WhatsApp/app.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                <div class="">
                    <h6 class="fs-6 mb-0 fw-semibold text-capitalize">Journey Analysis</h6>
                    <small class="text-muted">NPS and Sentiment scores across journey.</small>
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
                            <div class="tp-bar {{ $item['progress'] < 0 ? 'bg-danger' : 'bg-primary' }}"
                                style="width: {{ abs($item['progress']) }}%">
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 justify-content-between">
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
                    <h5 class="fs-6 fw-semibold text-capitalize mb-0">Trend Analysis</h5>
                    <small class="text-muted">Comparative analysis over date filter</small>
                </div>
            </div>

            <div class="mt-3" wire:ignore>
                <div id="trendChart" style="height: 300px;"></div>
            </div>
            {{-- <div class="mt-3" wire:ignore>
                <div id="trendChart" style="height: 300px;"></div>
            </div> --}}
        </div>

    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/11.4.0/highcharts.js"></script>
<script>
    document.addEventListener("livewire:init", function() {

        function renderChart(graphData) {

            let categories = [];

            if (graphData.nps && graphData.nps.length > 0) {
                categories = graphData.nps.map(item => {
                    let d = new Date(item.date);
                    return d.toLocaleDateString('en-GB', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    });
                });
            } else if (graphData.csat && graphData.csat.length > 0) {
                categories = graphData.csat.map(item => {
                    let d = new Date(item.date);
                    return d.toLocaleDateString('en-GB', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    });
                });
            } else if (graphData.ces && graphData.ces.length > 0) {
                categories = graphData.ces.map(item => {
                    let d = new Date(item.date);
                    return d.toLocaleDateString('en-GB', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    });
                });
            }

            let seriesData = [];

            // DEFAULT NPS
            // if (graphData.nps && graphData.nps.length > 0) {
            //     seriesData.push({
            //         name: 'NPS Score',
            //         data: graphData.nps.map(item => ({
            //             y: parseFloat(item.nps),
            //             total: item.total_responses
            //         })),
            //         color: '#4c6ef5'
            //     });
            // }

            // MARKER GREEN AND RED CODE NPS
            if (graphData.nps && graphData.nps.length > 0) {
                seriesData.push({
                    name: 'NPS Score',
                    type: 'NPS',
                    data: graphData.nps.map(item => {
                        let npsValue = parseFloat(item.nps);

                        return {
                            y: npsValue,
                            total: item.total_responses,
                            marker: {
                                fillColor: npsValue > 0 ? 'green' : (npsValue < 0 ? 'red' :
                                    '#4c6ef5')
                            }
                        };
                    }),
                    marker: {
                        enabled: true,
                        radius: 4
                    },
                    color: '#4c6ef5'
                });
            }

            // CSAT
            if (graphData.csat && graphData.csat.length > 0) {
                seriesData.push({
                    name: 'CSAT Score',
                    type: 'CSAT',
                    data: graphData.csat.map(item => ({
                        y: parseFloat(item.csat),
                        total: item.total_responses
                    })),
                    color: '#f06595'
                });
            }

            // CES
            if (graphData.ces && graphData.ces.length > 0) {
                seriesData.push({
                    name: 'CES Score',
                    type: 'CES',
                    data: graphData.ces.map(item => ({
                        y: parseFloat(item.ces),
                        total: item.total_responses
                    })),
                    color: '#12b886'
                });
            }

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
                    categories: categories,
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
                    formatter: function() {

                        let tooltipHtml = `<b>Date : ${this.x}</b><br/>`;
                        this.points.forEach(point => {
                            tooltipHtml +=
                                `${point.series.name} : <b>${point.y}</b><br/> ${point.series.type} Total Response : <b>${point.point.total}</b><br/>`;
                        });

                        return tooltipHtml;
                    }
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

                series: seriesData
            });
        }

        // Initial Load
        renderChart(@json($graphData));

        // Livewire Update
        Livewire.on('updateTrendChart', (data) => {
            renderChart(data.graphData);
        });

    });
</script>
{{-- <script>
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
</script> --}}
