<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')

        <div class="row g-3">

            <!-- LEFT CARD -->
            <div class="col-lg-4 mb-3">

                <div class="cardBox h-100">

                    <h5 class="fs-6 mb-3 fw-semibold text-capitalize">
                        Overall NPS Score
                    </h5>

                    <div class="text-center">

                        <div class="nps-score">58</div>

                        <span class="badge bg-primary-subtle text-primary">
                            +12% vs LY
                        </span>

                    </div>

                    <div class="row text-center mt-4">

                        <div class="col">
                            <div class="fs-8">PROMOTERS</div>
                            <div class="text-success fw-semibold">58%</div>
                        </div>

                        <div class="col">
                            <div class="fs-8">PASSIVES</div>
                            <div class="text-warning fw-semibold">32%</div>
                        </div>

                        <div class="col">
                            <div class="fs-8">DETRACTORS</div>
                            <div class="text-danger fw-semibold">10%</div>
                        </div>

                    </div>

                </div>

            </div>


            <!-- RIGHT CARD -->
            <div class="col-lg-8 mb-3">

                <div class="cardBox h-100">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>
                            <h5 class="fs-6 mb-0 fw-semibold text-capitalize">NPS Score Trend</h5>
                            <p class="text-muted small mb-0">Performance over the last 8 weeks</p>
                        </div>

                        <div class="goal-badge">
                            Goal: 65
                        </div>

                    </div>

                    <div id="npsScoreTrend" style="height: 200px"></div>


                </div>

            </div>

        </div>

        <!-- LEFT CARD -->
        <div class="cardBox mb-3">

            <div class="d-flex justify-content-between mb-3">
                <span class="badge-resolved">POSITIVE FEEDBACK</span>
                <div class="rating-text">Ratings 9-10</div>
            </div>

            <h5 class="fs-6 mb-3 fw-semibold text-capitalize">What did you like most about the demo?</h5>

            <div class="row">

                <div class="col-md-6">

                    <div id="positiveChart" style="height:280px"></div>

                </div>

                <div class="col-md-6">
                    <div class="insight-box">
                        ✅ <b>'Excellent Features'</b> leads by a significant margin (38%), suggesting the core
                        product roadmap is hitting its target.
                    </div>
                    <div class="row g-2 mt-3">
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-title">EXCELLENT FEATURES</div>
                                <div class="stat-value">45 <small>(38%)</small></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-title">EASE OF USE</div>
                                <div class="stat-value">32 <small>(27%)</small></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-title">PRESENTATION</div>
                                <div class="stat-value">28 <small>(23%)</small></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-title">SUPPORT</div>
                                <div class="stat-value">15 <small>(12%)</small></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="cardBox mb-3">
            <div class="d-flex justify-content-between mb-3">
                <span class="badge-progress">IMPROVEMENTS</span>
                <div class="rating-text">Ratings 0-8</div>
            </div>
            <h5 class="fs-6 mb-3 fw-semibold text-capitalize">Where would you like to see improvement?</h5>
            <div class="row">
                <div class="col-md-6">
                    <div id="improveChart" style="height:280px"></div>
                </div>

                <div class="col-md-6">
                    <div class="insight-box orange">
                        ⚠️ Detractors primarily point to <b>'Missing Features'</b> (40%). This indicates a
                        mismatch between prospect expectations and demo scope.
                    </div>
                    <div class="row g-2 mt-3">
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-title">MISSING FEATURES</div>
                                <div class="stat-value">18 <small>(40%)</small></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-title">UI COMPLEXITY</div>
                                <div class="stat-value">12 <small>(27%)</small></div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-title">UNCLEAR PITCH</div>
                                <div class="stat-value">9 <small>(20%)</small></div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-title">INSUFF. SUPPORT</div>
                                <div class="stat-value">6 <small>(13%)</small></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Ease of Understanding</h5>
            <p class="text-muted small">
                Distribution of responses regarding product clarity during demo
            </p>

            <!-- Stacked Bar -->
            <div class="stackedBar mb-2">
                <div class="seg seg1" style=" width:45%;">45</div>
                <div class="seg seg2" style=" width:30%;">75</div>
                <div class="seg seg3" style=" width:15%;">90</div>
                <div class="seg seg4" style=" width:7%;">97</div>
                <div class="seg seg5" style=" width:3%;">100</div>
            </div>

            <!-- Legend -->
            <div class="d-flex flex-wrap justify-content-center gap-3 small-label mb-4">
                <span class="fs-8"><span class="legend-dot" style="background:#5A67F2"></span>Very
                    Easy</span>
                <span class="fs-8"><span class="legend-dot" style="background:#E05780"></span>Easy</span>
                <span class="fs-8"><span class="legend-dot" style="background:#2EC4B6"></span>Neutral</span>
                <span class="fs-8"><span class="legend-dot" style="background:#7B61FF"></span>Difficult</span>
                <span class="fs-8"><span class="legend-dot" style="background:#E53935"></span>Very
                    Difficult</span>
            </div>

            <!-- Bottom Percent Row -->
            <div class="row">

                <div class="col percentBox">
                    <div style="color:#5A67F2;" class="fs-5">😊</div>
                    <h6>Very Easy</h6>
                    <p>45%</p>
                </div>

                <div class="col percentBox">
                    <div style="color:#E05780;" class="fs-5">🙂</div>
                    <h6>Easy</h6>
                    <p>30%</p>
                </div>

                <div class="col percentBox">
                    <div style="color:#2EC4B6;" class="fs-5">😐</div>
                    <h6>Neutral</h6>
                    <p>15%</p>
                </div>

                <div class="col percentBox">
                    <div style="color:#7B61FF;" class="fs-5">🙁</div>
                    <h6>Difficult</h6>
                    <p>7%</p>
                </div>

                <div class="col percentBox">
                    <div style="color:#E53935;" class="fs-5">😠</div>
                    <h6>Very Difficult</h6>
                    <p>3%</p>
                </div>

            </div>

        </div>
        <div class="row g-3">

            <!-- LEFT SECTION -->
            <div class="col-lg-8 mb-3">

                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Recommendations & Voice of Customer</h5>
                            <p class="text-muted small">Analysis of raw qualitative feedback</p>
                        </div>
                        <span class="badge-resolved">78% Positive Sentiment</span>
                    </div>

                    <!-- Tags -->
                    <div class="mb-4">
                         <span class="tag text-purple">API Integration</span>
                            <span class="tag text-green">UI Smoothness</span>
                            <span class="tag text-black">Pricing Clarity</span>
                            <span class="tag text-purple">Navigation</span>
                            <span class="tag text-orange">Feature Set</span>
                            <span class="tag">Speed</span>
                            <span class="tag text-danger">Onboarding</span>
                            <span class="tag text-warning">Support Docs</span>
                    </div>

                    <div class="fw-semibold fs-7 mb-3 text-black">Recent Comments</div>

                    <!-- Comment 1 -->
                    <div class="comment-card d-flex">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" class="avatar me-3">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <div class="comment-name">Sarah Jenkins</div>
                                <span class="badge-purple">positive</span>
                            </div>
                            <div class="comment-text">
                                The demo was incredibly smooth. I specifically loved how the automation workflows were
                                presented. Very clear!
                            </div>
                        </div>
                    </div>

                    <!-- Comment 2 -->
                    <div class="comment-card d-flex">
                        <img src="https://randomuser.me/api/portraits/men/46.jpg" class="avatar me-3">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <div class="comment-name">Mark Thompson</div>
                                <span class="badge-secondary">neutral</span>
                            </div>
                            <div class="comment-text">
                                Good presentation, but I wish we spent more time on the API integration part. It felt a
                                bit rushed.
                            </div>
                        </div>
                    </div>

                    <!-- Comment 3 -->
                    <div class="comment-card d-flex">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" class="avatar me-3">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <div class="comment-name">Elena Rodriguez</div>
                                <span class="badge-urgent">negative</span>
                            </div>
                            <div class="comment-text">
                                Struggled to follow the navigation during the dashboard walkthrough. The UI looks a bit
                                cluttered for our needs.
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <a href="#" class="text-orange">More Comments (152 total)</a>
                    </div>

                </div>
            </div>

            <!-- RIGHT SECTION -->
            <div class="col-lg-4 mb-3">

                <div class="cardBox h-100">

                    <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Top Recommendations</h5>
                    <p class="text-muted small mb-3">Recommended follow-ups based on data</p>

                    <div class="rec-card">
                        <h6 class="fw-semibold fs-7">Reach out to Detractors</h6>
                        <p class="fs-8">
                            10% of demo participants gave low scores this week. Schedule recovery calls.
                        </p>
                        <button class="orangeBtn">Send Emails</button>
                    </div>

                    <div class="rec-card">
                        <h6 class="fw-semibold fs-7">Address UI Friction</h6>
                        <p class="fs-8">
                            Navigation concerns appeared in 12 comments. Update the Demo Script.
                        </p>
                        <button class="orangeBtn">Edit Script</button>
                    </div>

                    <div class="rec-card">
                        <h6 class="fw-semibold fs-7">Feature Request Sync</h6>
                        <p class="fs-8">
                            Collect top requested missing features for the Q4 product roadmap sync.
                        </p>
                        <button class="orangeBtn">Compile List</button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="#" class="text-orange">
                            View All 18
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script>
        Highcharts.chart('npsScoreTrend', {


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
                categories: ['Oct 01', 'Oct 08', 'Oct 15', 'Oct 22', 'Oct 29', 'Nov 05', 'Nov 12'],
                lineColor: '#eee',
                tickColor: '#eee'
            },

            yAxis: {
                min: 0,
                max: 100,
                title: {
                    text: null
                },
                gridLineColor: '#eee'
            },

            legend: {
                enabled: false
            },

            tooltip: {
                valueSuffix: ''
            },

            series: [{
                data: [42, 45, 48, 46, 52, 55, 58],
                color: '#5865f2',
                fillOpacity: 0.12,
                lineWidth: 2,
                marker: {
                    enabled: false
                }
            }]

        });
        Highcharts.chart('positiveChart', {

            chart: {
                type: 'bar',
                backgroundColor: 'transparent'
            },

            title: {
                text: null
            },

            credits: {
                enabled: false
            },

            xAxis: {
                categories: ['Excellent Features', 'Ease of Use', 'Presentation', 'Support'],

            },

            yAxis: {
                title: {
                    text: null
                },
                labels: {
                    enabled: false // 👈 X axis labels hide
                },
            },

            legend: {
                enabled: false
            },

            series: [{
                data: [45, 32, 28, 15],
                color: '#5A67F2'
            }]

        });


        /* ===== IMPROVEMENTS ===== */

        Highcharts.chart('improveChart', {

            chart: {
                type: 'bar',
                backgroundColor: 'transparent'
            },

            title: {
                text: null
            },

            credits: {
                enabled: false
            },

            xAxis: {
                categories: ['Missing Features', 'UI Complexity', 'Unclear Pitch', 'Insuff. Support'],

            },

            yAxis: {
                title: {
                    text: null
                },
                labels: {
                    enabled: false // 👈 X axis labels hide
                },
            },

            legend: {
                enabled: false
            },

            series: [{
                data: [18, 12, 9, 6],
                color: '#e53935'
            }]

        });
    </script>
</div>
