<div class="container">
    @livewire('survey.survey-sidebar', ['campaignId' => $campaignId])
    {{-- @livewire('dashboard.filters',['campaignId' => $campaignId]) --}}
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="fs-5 mb-1">Trend Analysis</h2>
                <p class="mb-0">
                    Comparing {{ $periodLabels[0] ?? '' }} vs {{ $periodLabels[1] ?? '' }}
                </p>
            </div>
            {{-- <div class="col-md-auto ms-auto d-flex gap-2 align-items-center">
                <button class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <button class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-calendar"></i> Date Range
                </button>
            </div> --}}
        </div>
        {{-- @livewire('filters') --}}


        <div class="row px-md-1">
            <div class="col-md-7 px-md-2 mb-3">
                <div class="cardBox h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h5 class="fs-6 fw-semibold text-capitalize mb-0">Overall Performance Trend</h5>
                            <small class="text-muted small">
                                Performance tracking across weekly intervals
                            </small>
                        </div>
                    </div>
                    <div id="perf-trend" class="perf-chart"></div>

                </div>
            </div>
            <div class="col-md-5 px-md-2 mb-3">
                <div class="cardBox h-100">
                    <div class="mb-3">
                        <h5 class="fs-6 fw-semibold text-capitalize mb-0">Top Attribute Delta</h5>
                        <small class="text-muted small">
                            Comparing key performance pillars
                        </small>
                    </div>
                    <div id="perf-bar" class="perf-chart"></div>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="mb-3">
                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Category Breakdown</h5>
                <small class="text-muted small">
                    Category-wise percentage change in positive sentiment versus the previous period
                </small>
            </div>
            <div class="table-responsive tableDiv">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Segment / Group</th>
                            <th>{{ $periodLabels[0] }}</th>
                            <th>{{ $periodLabels[1] }}</th>
                            <th>Performance Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categoryTableData as $item)
                            <tr>

                                {{-- CATEGORY --}}
                                <td class="text-black fw-semibold">
                                    {{ $item['category'] ?? '—' }}
                                </td>

                                {{-- P1 --}}
                                <td>
                                    {{ isset($item['p1']) ? $item['p1'] . '%' : '—' }}
                                </td>

                                {{-- P2 --}}
                                <td>
                                    {{ isset($item['p2']) ? $item['p2'] . '%' : '—' }}
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @php
                                        $statusClass = match ($item['status']) {
                                            'improved' => 'badge-progress',
                                            'declined' => 'badge-urgent',
                                            default => 'badge-secondary',
                                        };

                                        $arrow = match ($item['status']) {
                                            'improved' => '↑',
                                            'declined' => '↓',
                                            default => '→',
                                        };
                                    @endphp

                                    <span class="{{ $statusClass }}">
                                        {{ $arrow }} {{ ucfirst($item['status']) }}
                                    </span>
                                </td>

                                {{-- ACTION --}}
                                <td class="text-center">
                                    <div class="dropdown actionDropdown">
                                        <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>

                                        <ul class="dropdown-menu">
                                            <li>
                                                <a href="#" class="seg-link">
                                                    View Data
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    No data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="mb-3">
                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Key Comparison Insights</h5>
                <small class="text-muted small">
                    Data-driven observations across business segments
                </small>
            </div>

            <div class="row px-lg-1">

                {{-- LEFT --}}
                <div class="col-lg-6 px-lg-2 mb-3 mb-lg-0">

                    <div class="kci-item">
                        <div class="kci-bullet kci-green">
                            <i class="bi bi-arrow-up"></i>
                        </div>
                        <div>
                            <div class="kci-head">Strong Improvement in Core Experience</div>
                            <div class="kci-text">
                                General Experience, Payment/Billing, and Process Experience improved significantly
                                (up to +29%), indicating better service delivery and smoother operations.
                            </div>
                        </div>
                    </div>

                    <div class="kci-item">
                        <div class="kci-bullet kci-blue">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <div>
                            <div class="kci-head">Customer Service Recovery</div>
                            <div class="kci-text">
                                Customer Service and Communication saw steady gains (+20% range),
                                reflecting improved support responsiveness and interaction quality.
                            </div>
                        </div>
                    </div>

                </div>

                {{-- RIGHT --}}
                <div class="col-lg-6 px-lg-2">

                    <div class="kci-item">
                        <div class="kci-bullet kci-red">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>
                        <div>
                            <div class="kci-head">Decline in Fulfillment & Documentation</div>
                            <div class="kci-text">
                                Turnaround Time (-7%) and Documentation (-10%) declined,
                                suggesting delays and gaps in process clarity that need immediate attention.
                            </div>
                        </div>
                    </div>

                    <div class="kci-item">
                        <div class="kci-bullet kci-pink">
                            <i class="bi bi-bar-chart"></i>
                        </div>
                        <div>
                            <div class="kci-head">Product Expectations Rising</div>
                            <div class="kci-text kci-quote">
                                Product/Feature Requests dropped (-12%), indicating unmet expectations.
                                Prioritize feature enhancements and clearer value communication.
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>

<script>
    window.chartData = {
        trendCategories: @json($trendCategories),
        trendSeries: @json($trendSeries),
        categoryData: @json($categoryData),
        periodLabels: @json($periodLabels),
    };

    console.log("INIT DATA:", window.chartData);
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        initCharts();
    });

    document.addEventListener('livewire:init', () => {

        Livewire.on('updateCharts', (data) => {
            console.log("RAW:", data);

            // 🔥 FIX HERE
            window.chartData = Array.isArray(data) ? data[0] : data;

            initCharts();
        });

    });
</script>
<script>
    function initCharts() {

        if (!document.getElementById('perf-trend') || !document.getElementById('perf-bar')) {
            console.warn("Chart containers not found yet");
            return;
        }

        renderTrendChart();
        renderBarChart();
    }
</script>
<script>
    function renderTrendChart() {

        const data = window.chartData;

        if (!data.trendCategories?.length) {
            document.getElementById('perf-trend').innerHTML = "No data available";
            return;
        }

        Highcharts.chart('perf-trend', {
            chart: {
                type: 'areaspline',
                height: 280
            },
            title: {
                text: null
            },
            accessibility: {
                enabled: false
            },
            credits: {
                enabled: false
            },
            exporting: {
                enabled: false
            },

            xAxis: {
                categories: data.trendCategories
            },

            series: data.trendSeries || []
        });
    }
</script>
<script>
    function renderBarChart() {

        const raw = window.chartData.categoryData || [];
        const flat = raw.flatMap(s => s.categories || []);

        if (!flat.length) {
            document.getElementById('perf-bar').innerHTML = "No data available";
            return;
        }

        Highcharts.chart('perf-bar', {
            chart: {
                type: 'bar',
                height: 320
            },
            title: {
                text: null
            },
            credits: {
                enabled: false
            },
            exporting: {
                enabled: false
            },

            xAxis: {
                categories: flat.map(i => i.category)
            },

            series: [{
                    name: window.chartData.periodLabels?.[0] || 'P1',
                    data: flat.map(i => i.p1)
                },
                {
                    name: window.chartData.periodLabels?.[1] || 'P2',
                    data: flat.map(i => i.p2)
                }
            ]
        });
    }
</script>
