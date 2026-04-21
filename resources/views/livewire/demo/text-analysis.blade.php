<div>
    <style>
        .dashboard-card {
            border-radius: 14px;
            background: #fff;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .metric-title {
            font-size: 12px;
            color: #94a3b8;
            text-transform: uppercase;
        }

        .metric-value {
            font-size: 22px;
            font-weight: 700;
        }

        .metric-change {
            font-size: 12px;
            font-weight: 600;
            color: #16a34a;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
        }

        .theme-row {
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .insight-box {
            border-radius: 12px;
            padding: 14px;
            font-size: 13px;
        }

        .insight-positive {
            background: #eef2ff;
            color: #3730a3;
        }

        .insight-negative {
            background: #fef2f2;
            color: #7f1d1d;
        }
    </style>

    <div class="container">
        @livewire('survey.survey-sidebar')

        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')

            <!-- HEADER -->
            <h4 class="fw-bold mb-4">Sentiment Analysis</h4>

            <!-- METRICS -->
            <div class="row g-3 mb-4">
                @foreach ([['title' => 'Avg Sentiment', 'value' => '7.8/10', 'change' => '+4.2%'], ['title' => 'Positive Ratio', 'value' => '64%', 'change' => '+2.3%'], ['title' => 'Neutral Ratio', 'value' => '22%', 'change' => '-1.5%'], ['title' => 'Negative Ratio', 'value' => '14%', 'change' => '-0.8%']] as $m)
                    <div class="col-md-3">
                        <div class="dashboard-card">
                            <div class="metric-title">{{ $m['title'] }}</div>
                            <div class="metric-value">{{ $m['value'] }}</div>
                            <div class="metric-change">{{ $m['change'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- CHART -->
            <div class="dashboard-card mb-4" wire:ignore>
                <div class="section-title mb-3">Sentiments by Channel</div>
                <div id="sentimentChart"></div>
            </div>

            <!-- KEY THEMES -->
            <div class="dashboard-card mb-4">
                <div class="d-flex justify-content-between mb-3">
                    <div class="section-title">Sentiment by Key Themes</div>
                    <select class="form-select form-select-sm w-auto">
                        <option>All Channels</option>
                    </select>
                </div>

                @foreach ([['name' => 'Seamless Login', 'positive' => 78, 'negative' => 22], ['name' => 'Intuitive UI', 'positive' => 70, 'negative' => 30], ['name' => 'Fast Checkout', 'positive' => 75, 'negative' => 25], ['name' => 'Helpful Staff', 'positive' => 80, 'negative' => 20], ['name' => 'Reliable Sync', 'positive' => 68, 'negative' => 32], ['name' => 'Clear Pricing', 'positive' => 65, 'negative' => 35]] as $theme)
                    <div class="theme-row">
                        <div class="d-flex justify-content-between mb-1">
                            <strong>{{ $theme['name'] }}</strong>
                            <div>
                                <span class="text-success small me-2">▲ {{ $theme['positive'] }}%</span>
                                <span class="text-danger small">▼ {{ $theme['negative'] }}%</span>
                            </div>
                        </div>

                        <!-- stacked bar -->
                        <div class="d-flex" style="height:6px; border-radius:10px; overflow:hidden;">
                            <div style="width: {{ $theme['positive'] }}%; background:#10b981;"></div>
                            <div style="width: {{ $theme['negative'] }}%; background:#ef4444;"></div>
                        </div>

                        <small class="text-muted">Based on {{ rand(200, 1200) }} mentions</small>
                    </div>
                @endforeach
            </div>

            <!-- INSIGHTS -->
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="insight-box insight-positive">
                        <strong>Insight: Mobile Sentiment Boost</strong><br>
                        Mobile app sentiment improved significantly after recent UI updates.<br>
                        Users highlighted faster navigation and smoother checkout experience.<br>
                        This resulted in a 12% increase in overall customer satisfaction.
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="insight-box insight-negative">
                        <strong>Alert: Support Wait Times</strong><br>
                        Negative sentiment increased due to delayed response times in support.<br>
                        Users reported frustration with slow issue resolution.<br>
                        Reducing response time can improve satisfaction and retention.
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- APEXCHART -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var options = {
                chart: {
                    type: 'bar',
                    stacked: true,
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },

                series: [{
                        name: 'Positive',
                        data: [60, 55, 50]
                    },
                    {
                        name: 'Neutral',
                        data: [25, 30, 35]
                    },
                    {
                        name: 'Negative',
                        data: [15, 15, 15]
                    }
                ],

                xaxis: {
                    categories: ['Mobile App', 'Web Portal', 'In-Store']
                },

                colors: ['#10b981', '#94a3b8', '#ef4444'],

                plotOptions: {
                    bar: {
                        horizontal: true,
                        borderRadius: 6
                    }
                },

                legend: {
                    position: 'top'
                },

                grid: {
                    borderColor: '#e5e7eb'
                }
            };

            var chart = new ApexCharts(document.querySelector("#sentimentChart"), options);
            chart.render();
        });
    </script>
</div>
