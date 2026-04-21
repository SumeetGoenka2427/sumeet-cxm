<div>
    <style>
        body {
            background: #f5f7fb;
        }

        .dashboard-card {
            border-radius: 14px;
            background: #fff;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            transition: 0.2s;
        }

        .dashboard-card:hover {
            transform: translateY(-2px);
        }

        .metric-title {
            font-size: 12px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .metric-value {
            font-size: 26px;
            font-weight: 700;
        }

        .metric-change {
            font-size: 12px;
            font-weight: 600;
        }

        .positive {
            color: #16a34a;
        }

        .negative {
            color: #dc2626;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
        }

        .highlight-box {
            border-radius: 10px;
            padding: 12px;
            font-size: 13px;
        }

        .highlight-positive {
            background: #ecfdf5;
            color: #065f46;
        }

        .highlight-negative {
            background: #fef2f2;
            color: #7f1d1d;
        }

        .progress-custom {
            height: 6px;
            border-radius: 10px;
            background: #e2e8f0;
        }

        .progress-bar {
            border-radius: 10px;
        }

        .touchpoint-row {
            margin-bottom: 16px;
        }
    </style>

    <div class="container">
        @livewire('survey.survey-sidebar')

        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold">Analytics Overview</h4>
                <div class="d-flex gap-2">
                    <button class="btn btn-light btn-sm">Filter</button>
                    <button class="btn btn-primary btn-sm">Export</button>
                </div>
            </div>

            <!-- SNAPSHOT -->
            <div class="row g-3 mb-4">

                @foreach ([['title' => 'NPS Score', 'value' => $npsScore ?? 71, 'change' => '+4.2%'], ['title' => 'Sentiment', 'value' => $sentiment ?? '64%', 'change' => '+1.8%'], ['title' => 'Open Tickets', 'value' => $openTickets ?? 71, 'change' => '+4.2%']] as $card)
                    <div class="col-md-4">
                        <div class="dashboard-card">
                            <div class="metric-title">{{ $card['title'] }}</div>
                            <div class="metric-value">{{ $card['value'] }}</div>
                            <div class="metric-change positive">↑ {{ $card['change'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row g-3">

                <!-- CHANNEL -->
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <div class="section-title mb-3">Channel Performance</div>

                        <div class="row text-center">
                            @foreach ([['label' => 'Web', 'val' => 74], ['label' => 'Email', 'val' => 68], ['label' => 'App', 'val' => 82]] as $ch)
                                <div class="col">
                                    <div class="metric-value">{{ $ch['val'] }}</div>
                                    <div class="metric-title">{{ $ch['label'] }}</div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            <div class="highlight-box highlight-positive mb-2">
                                🚀 Checkout UX improved conversion
                            </div>
                            <div class="highlight-box highlight-negative">
                                ⚠ Support delay affecting satisfaction
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TOUCHPOINT -->
                <div class="col-md-6">
                    <div class="dashboard-card">
                        <div class="section-title mb-3">Touchpoints</div>

                        @foreach ([['name' => 'Website', 'val' => 84], ['name' => 'Mobile', 'val' => 91], ['name' => 'Checkout', 'val' => 65], ['name' => 'Support', 'val' => 78]] as $tp)
                            <div class="touchpoint-row">
                                <div class="d-flex justify-content-between">
                                    <span>{{ $tp['name'] }}</span>
                                    <span>{{ $tp['val'] }}%</span>
                                </div>
                                <div class="progress progress-custom">
                                    <div class="progress-bar" style="width: {{ $tp['val'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- CHART -->
            <div class="dashboard-card mt-4" wire:ignore>
                <div class="section-title mb-3">Trend (NPS vs CSAT)</div>
                <div id="apexChart"></div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var options = {
                chart: {
                    type: 'line',
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },

                series: [{
                        name: 'NPS',
                        data: [65, 68, 64, 72, 74, 75, 73]
                    },
                    {
                        name: 'CSAT',
                        data: [82, 84, 87, 85, 86, 90, 88]
                    }
                ],

                xaxis: {
                    categories: ['Oct 1', 'Oct 5', 'Oct 10', 'Oct 15', 'Oct 20', 'Oct 25', 'Oct 30']
                },

                stroke: {
                    curve: 'smooth',
                    width: 3
                },

                colors: ['#3b82f6', '#10b981'],

                grid: {
                    borderColor: '#e5e7eb'
                },

                markers: {
                    size: 4
                },

                legend: {
                    position: 'top'
                }
            };

            var chart = new ApexCharts(document.querySelector("#apexChart"), options);
            chart.render();

        });
    </script>
</div>
