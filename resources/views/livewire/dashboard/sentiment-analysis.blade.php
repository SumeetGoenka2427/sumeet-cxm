<div class="container">
    @livewire('survey.survey-sidebar', ['campaignId' => $campaignId])
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')

        <div class="mb-3">
            <h2 class="fs-5 mb-0">Sentiment Analysis</h2>
            <p>Detailed thematic analysis and keyword extraction across channels and touchpoints.</p>
        </div>
        {{-- @livewire('filters') --}}

        <div class="row px-lg-1">
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between ">
                        <div>
                            <p class="mb-0">AVG Sentiment Score</p>
                            <b class="border-end-0  fs-5 text-black fw-bold">7.8/10</b>
                            <div class="small text-green">↗ +4.2% vs last month</div>
                        </div>
                        <div class="cardIcon icon-purple">
                            <i class="bi bi-emoji-smile"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0">Positive Ratio</p>
                            <b class="border-end-0  fs-5 text-black fw-bold">64%</b>
                            <div class="small text-green">↗ +2.1% vs last month</div>
                        </div>
                        <div class="cardIcon icon-green">
                            <i class="bi bi-emoji-smile"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0">Neutral Ratio</p>
                            <b class="border-end-0  fs-5 text-black fw-bold">22%</b>
                            <div class="small text-red">↗ -1.5% vs last month</div>
                        </div>
                        <div class="cardIcon icon-orange">
                            <i class="bi bi-emoji-neutral"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0">Negative Ratio</p>
                            <b class="border-end-0  fs-5 text-black fw-bold">14%</b>
                            <div class="small text-red">↗ -0.6% vs last month</div>
                        </div>
                        <div class="cardIcon icon-danger">
                            <i class="bi bi-emoji-frown"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="row">
                <div class="col-md-4">
                    <h4 class="fs-7">Sentiments by Channel</h4>
                    <div id="channelChart"></div>
                </div>
                <div class="col-md-4">
                    <h4 class="fs-7">Sentiments by Touchpoint</h4>
                    <div id="touchpointChart"></div>
                </div>
                <div class="col-md-4">
                    <h4 class="fs-7">Sentiments by Product</h4>
                    <div id="productChart"></div>
                </div>
            </div>
        </div>



        <div class="cardBox mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="mb-3">
                    <h5 class="fs-6 fw-semibold text-capitalize mb-0">Sentiment by Key Themes</h5>
                    <small class="text-muted small">
                        Deep dive into semantic drivers of customer satisfaction
                    </small>
                </div>

                <div class="d-flex gap-2 align-items-center mb-3">
                    <div class="tp-toggle">
                        <button class="active">Positive</button>
                        <button>Negative</button>
                    </div>

                    <div class="theme-filters d-flex gap-2">
                        <select class="form-select">
                            <option>All Channels</option>
                        </select>
                        <select class="form-select">
                            <option># All Products</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="table-responsive tableDiv">
                <table class="table align-middle mb-0">
                    <tr>
                        <td width="50">
                            <div class="theme-rank">#1</div>
                        </td>
                        <td>
                            <div class="theme-name">Seamless Login</div>
                            <div class="theme-meta">
                                <span class="theme-tag">Tech</span> <i class="bi bi-chat"></i> 1240 mentions
                            </div>
                        </td>
                        <td width="250">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="theme-impact-label">REL. IMPACT</div>
                                <div class="theme-percent">+12.4%</div>
                            </div>
                            <div class="theme-bar">
                                <div class="theme-fill" style="width:85%"></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="theme-rank">#2</div>
                        </td>
                        <td>
                            <div class="theme-name">Intuitive UI</div>
                            <div class="theme-meta">
                                <span class="theme-tag">Design</span> <i class="bi bi-chat"></i> 980 mentions
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="theme-impact-label">REL. IMPACT</div>
                                <div class="theme-percent">+8.1%</div>
                            </div>
                            <div class="theme-bar">
                                <div class="theme-fill" style="width:70%"></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="theme-rank">#3</div>
                        </td>
                        <td>
                            <div class="theme-name">Fast Checkout</div>
                            <div class="theme-meta">
                                <span class="theme-tag">Process</span> <i class="bi bi-chat"></i> 850 mentions
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="theme-impact-label">REL. IMPACT</div>
                                <div class="theme-percent">+6.2%</div>
                            </div>
                            <div class="theme-bar">
                                <div class="theme-fill" style="width:60%"></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="theme-rank">#4</div>
                        </td>
                        <td>
                            <div class="theme-name">Helpful Staff</div>
                            <div class="theme-meta">
                                <span class="theme-tag">Support</span> <i class="bi bi-chat"></i> 720 mentions
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="theme-impact-label">REL. IMPACT</div>
                                <div class="theme-percent">+5.5%</div>
                            </div>
                            <div class="theme-bar">
                                <div class="theme-fill" style="width:65%"></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="theme-rank">#5</div>
                        </td>
                        <td>
                            <div class="theme-name">Reliable Sync</div>
                            <div class="theme-meta">
                                <span class="theme-tag">Tech</span> <i class="bi bi-chat"></i> 640 mentions
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="theme-impact-label">REL. IMPACT</div>
                                <div class="theme-percent">+4.9%</div>
                            </div>
                            <div class="theme-bar">
                                <div class="theme-fill" style="width:62%"></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="theme-rank">#6</div>
                        </td>
                        <td>
                            <div class="theme-name">Clear Pricing</div>
                            <div class="theme-meta">
                                <span class="theme-tag">Billing</span> <i class="bi bi-chat"></i> 590 mentions
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="theme-impact-label">REL. IMPACT</div>
                                <div class="theme-percent">+3.8%</div>
                            </div>
                            <div class="theme-bar">
                                <div class="theme-fill" style="width:68%"></div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Showing 1 to 5 of 128 results
                </small>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item"><a class="page-link" href=""><i class="bi bi-chevron-left"></i></a>
                    </li>
                    <li class="page-item active"><a class="page-link">1</a></li>
                    <li class="page-item"><a href="" class="page-link">2</a></li>
                    <li class="page-item"><a href="" class="page-link">3</a></li>
                    <li class="page-item"><a href="" class="page-link"><i class="bi bi-three-dots"></i></a>
                    </li>
                    <li class="page-item"><a href="" class="page-link">8</a></li>
                    <li class="page-item"><a href="" class="page-link">9</a></li>
                    <li class="page-item"><a href="" class="page-link"><i
                                class="bi bi-chevron-right"></i></a></li>
                </ul>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="row px-md-1">
                <div class="col-md-6 px-md-2 mb-3 mb-md-0">
                    <div class="ins-card ins-info">

                        <div class="ins-header">
                            <i class="bi bi-graph-up-arrow ins-icon-info"></i>
                            Insight: Mobile Sentiment Boost
                        </div>

                        <div class="ins-text">
                            Mobile App positive sentiment has increased by <strong>12%</strong> following the v4.2
                            update.
                            "Biometric Login" and "Instant Push Alerts" are the top drivers for this improvement.
                            Users on the Enterprise tier report the highest satisfaction with mobile synchronization.
                        </div>

                    </div>
                </div>
                <div class="col-md-6 px-md-2">
                    <div class="ins-card ins-alert">
                        <div class="ins-header">
                            <i class="bi bi-exclamation-circle ins-icon-alert"></i>
                            Alert: Support Wait Times
                        </div>
                        <div class="ins-text">
                            Negative sentiment related to "Wait Times" has spiked in the Web Portal channel.
                            This correlates with a <strong>15% increase</strong> in ticket volume.
                            Recommend immediate capacity review for technical support agents assigned to the web portal
                            queue.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/11.4.0/highcharts.js"></script>
<script>
    Highcharts.chart('channelChart', {
        chart: {
            type: 'bar',
            height: 180,
            spacing: [0, 0, 0, 0]
        },
        title: {
            text: ''
        },
        credits: {
            enabled: false
        },

        xAxis: {
            categories: ['Mobile App', 'Web Portal', 'In-Store', ''],
            lineWidth: 0,
            tickWidth: 0
        },

        yAxis: {
            visible: false,
            max: 100
        },
        legend: {
            enabled: false
        },

        plotOptions: {
            series: {
                stacking: 'percent',
                borderWidth: 0,
                groupPadding: 0.05,
                pointPadding: 0.05,
                pointWidth: 30,
                borderRadius: 2
            }
        },

        colors: ['#2fb7a4', '#6b7280', '#e23b3b'],

        series: [{
                name: 'Positive',
                data: [70, 65, 75, 55]
            },
            {
                name: 'Neutral',
                data: [20, 25, 15, 30]
            },
            {
                name: 'Negative',
                data: [10, 10, 10, 15]
            }
        ]
    });



    Highcharts.chart('touchpointChart', {
        chart: {
            type: 'bar',
            height: 180,
            spacing: [0, 0, 0, 0]
        },
        title: {
            text: ''
        },
        credits: {
            enabled: false
        },

        xAxis: {
            categories: ['Onboarding', 'Checkout', 'Post-Purchase', ''],
            lineWidth: 0,
            tickWidth: 0
        },

        yAxis: {
            visible: false,
            max: 100
        },
        legend: {
            enabled: false
        },

        plotOptions: {
            series: {
                stacking: 'percent',
                borderWidth: 0,
                groupPadding: 0.05,
                pointPadding: 0.05,
                pointWidth: 30,
                borderRadius: 2
            }
        },

        colors: ['#2fb7a4', '#6b7280', '#e23b3b'],

        series: [{
                name: 'Positive',
                data: [80, 60, 55, 70]
            },
            {
                name: 'Neutral',
                data: [10, 25, 25, 20]
            },
            {
                name: 'Negative',
                data: [10, 15, 20, 10]
            }
        ]
    });



    Highcharts.chart('productChart', {
        chart: {
            type: 'bar',
            height: 180,
            spacing: [0, 0, 0, 0]
        },
        title: {
            text: ''
        },
        credits: {
            enabled: false
        },

        xAxis: {
            categories: ['Pro Plan', 'Basic Plan', 'Enterprise', 'Legacy'],
            lineWidth: 0,
            tickWidth: 0
        },

        yAxis: {
            visible: false,
            max: 100
        },
        legend: {
            enabled: false
        },

        plotOptions: {
            series: {
                stacking: 'percent',
                borderWidth: 0,
                groupPadding: 0.05,
                pointPadding: 0.05,
                pointWidth: 30,
                borderRadius: 2
            }
        },

        colors: ['#2fb7a4', '#6b7280', '#e23b3b'],

        series: [{
                name: 'Positive',
                data: [75, 60, 85, 40]
            },
            {
                name: 'Neutral',
                data: [15, 25, 10, 35]
            },
            {
                name: 'Negative',
                data: [10, 15, 5, 25]
            }
        ]
    });
</script>
