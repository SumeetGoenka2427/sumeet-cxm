<div class="container">
    {{-- @livewire('survey.survey-sidebar', ['campaignId' => $campaignId]) --}}
    @livewire('dashboard.filters',['campaignId' => $campaignId])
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
                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Segment Breakdown</h5>
                <small class="text-muted small">
                    Detailed period-over-period scoring by business segment
                </small>
            </div>
            <div class="table-responsive tableDiv">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Segment / Group</th>
                            <th>Period 1 (Aug)</th>
                            <th>Period 2 (Sept)</th>
                            <th>Performance Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-black">Enterprise - West</td>
                            <td>82%</td>
                            <td>89%</td>
                            <td><span class="badge-progress">improved</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="#" class="seg-link">View Data</a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-black">SMB - Central</td>
                            <td>74%</td>
                            <td>71%</td>
                            <td><span class="badge-urgent">declined</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="#" class="seg-link">View Data</a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-black">Public Sector</td>
                            <td>91%</td>
                            <td>93%</td>
                            <td><span class="badge-secondary">stable</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="#" class="seg-link">View Data</a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-black">Individual - Global</td>
                            <td>65%</td>
                            <td>78%</td>
                            <td><span class="badge-progress">improved</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="#" class="seg-link">View Data</a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-black">Education - East</td>
                            <td>88%</td>
                            <td>86%</td>
                            <td><span class="badge-secondary">stable</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="#" class="seg-link">View Data</a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="mb-3">
                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Key Comparison Insights</h5>
                <small class="text-muted small">
                    AI-Generated Analysis & Observation Summary
                </small>
            </div>
            <div class="row px-lg-1">
                <div class="col-lg-6 px-lg-2 mb-3 mb-lg-0">
                    <div class="kci-item">
                        <div class="kci-bullet kci-green">
                            <i class="bi bi-arrow-up"></i>
                        </div>
                        <div>
                            <div class="kci-head">Significant Gainer: Individual Segment</div>
                            <div class="kci-text">
                                Individual - Global segment showed a massive 13% improvement in Period 2.
                                This correlates with the UI Design update launched in early September
                                which specifically targeted non-technical users.
                            </div>
                        </div>
                    </div>
                    <div class="kci-item">
                        <div class="kci-bullet kci-blue">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <div>
                            <div class="kci-head">Touchpoint Analysis: Mobile Dominance</div>
                            <div class="kci-text">
                                Mobile app feedback volume increased by 22% compared to baseline.
                                Despite the volume surge, CSAT scores remained stable,
                                indicating high scalability of support workflows.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 px-lg-2">
                    <div class="kci-item">
                        <div class="kci-bullet kci-red">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>
                        <div>
                            <div class="kci-head">Area for Concern: Pricing Sentiment</div>
                            <div class="kci-text">
                                Pricing attribute scores dropped from 91% to 85%.
                                Qualitative feedback suggests confusion regarding the new
                                Enterprise tier bundling. Recommend a review of billing communication strategy.
                            </div>
                        </div>
                    </div>
                    <div class="kci-item">
                        <div class="kci-bullet kci-pink">
                            <i class="bi bi-bar-chart"></i>
                        </div>
                        <div>
                            <div class="kci-head">Actionable Recommendation</div>
                            <div class="kci-text kci-quote">
                                “Focus on the SMB - Central segment for the next sprint.
                                The 3% decline in scores, while small, is consistent across all attributes,
                                suggesting a localized service disruption.”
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
