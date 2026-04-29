<div class="container">
    @livewire('survey.survey-sidebar', ['campaignId' => $campaignId])
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')

        <div class="row px-lg-1">

            {{-- AVG SENTIMENT SCORE --}}
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0">Sentiment Score</p>
                            <b class="fs-5 text-black fw-bold">
                                {{ $sentimentIndex }}
                            </b>
                        </div>
                        <div class="cardIcon icon-purple">
                            <i class="bi bi-emoji-smile"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- POSITIVE --}}
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0">Positive %</p>
                            <b class="fs-5 text-black fw-bold">
                                {{ $sentimentScore['positive'] }}%
                            </b>
                        </div>
                        <div class="cardIcon icon-green">
                            <i class="bi bi-emoji-smile"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- NEUTRAL --}}
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0">Neutral %</p>
                            <b class="fs-5 text-black fw-bold">
                                {{ $sentimentScore['neutral'] }}%
                            </b>
                        </div>
                        <div class="cardIcon icon-orange">
                            <i class="bi bi-emoji-neutral"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- NEGATIVE --}}
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0">Negative %</p>
                            <b class="fs-5 text-black fw-bold">
                                {{ $sentimentScore['negative'] }}%
                            </b>
                        </div>
                        <div class="cardIcon icon-danger">
                            <i class="bi bi-emoji-frown"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="cardBox mb-3">
            <div class="row" wire:ignore>
                {{-- <div class="col-md-4">
                    <h4 class="fs-7">Sentiments by Journey</h4>
                    <div id="touchpointChart"></div>
                </div> --}}
                <div class="col-md-6">
                    <h4 class="fs-7">Sentiments by Category</h4>
                    <div id="channelChart"></div>
                </div>
                <div class="col-md-6">
                    <h4 class="fs-7">Sentiments by Emotions</h4>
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
<<<<<<< HEAD
                         <button class="{{ $selectedSentiment == 'Positive' ? 'active' : '' }}" wire:click="setSentiment('Positive')"> Positive </button>
=======
                         <button
        class="{{ $selectedSentiment == 'Positive' ? 'active' : '' }}"
        wire:click="setSentiment('Positive')">
        Positive
    </button>
>>>>>>> bc4b04b828063d52927d38ac52c4a51fe38e6ef2

    <button
        class="{{ $selectedSentiment == 'Negative' ? 'active' : '' }}"
        wire:click="setSentiment('Negative')">
        Negative
    </button>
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

                    @foreach ($categoryDataAll as $index => $item)
                        <tr>
                            {{-- RANK --}}
                            <td width="50">
                                <div class="theme-rank">#{{ $index + 1 }}</div>
                            </td>

                            {{-- NAME --}}
                            <td>
                                <div class="theme-name">{{ $item['name'] }}</div>

                                <div class="theme-meta">
                                    <span class="theme-tag">
                                        {{ $item['negative'] > $item['positive'] ? 'Issue' : 'Positive' }}
                                    </span>

                                    <i class="bi bi-chat"></i>
                                    {{ $item['mentions'] ?? 0 }} mentions
                                </div>
                            </td>

                            {{-- IMPACT --}}
                            <td width="250">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div class="theme-impact-label">REL. IMPACT</div>

                                    <div
                                        class="theme-percent
                            {{ $item['score'] >= 0 ? 'text-green' : 'text-danger' }}">

                                        {{ $item['score'] >= 0 ? '+' : '' }}{{ $item['score'] }}
                                    </div>
                                </div>

                                <div class="theme-bar">
                                    <div class="theme-fill" style="width: {{ abs($item['score']) * 20 }}%">
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                </table>
            </div>
        </div>

        <div class="cardBox mb-3">
            <div class="row px-md-1">

                {{-- POSITIVE INSIGHT --}}
                <div class="col-md-6 px-md-2 mb-3 mb-md-0">
                    <div class="ins-card ins-info">

                        <div class="ins-header">
                            <i class="bi bi-graph-up-arrow ins-icon-info"></i>
                            Insight: Strong Customer Experience Drivers
                        </div>

                        <div class="ins-text">
                            Positive sentiment is largely driven by <strong>Pricing & Interest Rate</strong> and
                            <strong>Payment/Billing Experience</strong>, each contributing over
                            <strong>240+ mentions</strong> with impact scores up to <strong>+0.9</strong>.

                            Customers appreciate transparent pricing, competitive interest rates, and smooth repayment
                            processes.

                            Additionally, <strong>General Experience</strong> and <strong>Communication</strong>
                            continue to show
                            consistent satisfaction levels, indicating stable service delivery across touchpoints.
                        </div>

                    </div>
                </div>

                {{-- ALERT --}}
                <div class="col-md-6 px-md-2">
                    <div class="ins-card ins-alert">

                        <div class="ins-header">
                            <i class="bi bi-exclamation-circle ins-icon-alert"></i>
                            Alert: Opportunity in Product Expectations
                        </div>

                        <div class="ins-text">
                            Despite strong positive sentiment, categories like
                            <strong>Product/Feature Request</strong> show high engagement
                            (<strong>237 mentions</strong>) with elevated impact (<strong>+0.9</strong>).

                            This indicates growing customer demand for enhanced loan features, flexibility,
                            and digital capabilities.

                            Addressing these expectations proactively can significantly improve retention
                            and competitive positioning in the NBFC segment.
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/11.4.0/highcharts.js"></script>
<script>
    const surveyData = @json($surveyData);
    const emotionData = @json($emotionData);
    const categoryData = @json($categoryData);
</script>

<script>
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
            categories: surveyData.map(i => i.name),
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
                pointWidth: 30,
                borderRadius: 2
            }
        },

        colors: ['#2fb7a4', '#6b7280', '#e23b3b'],

        series: [{
                name: 'Positive',
                data: surveyData.map(i => i.positive)
            },
            {
                name: 'Neutral',
                data: surveyData.map(i => i.neutral)
            },
            {
                name: 'Negative',
                data: surveyData.map(i => i.negative)
            }
        ]
    });
</script>
<script>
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
            categories: emotionData.map(i => i.name || 'Unknown'),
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
                pointWidth: 30,
                borderRadius: 2
            }
        },

        colors: ['#2fb7a4', '#6b7280', '#e23b3b'],

        series: [{
                name: 'Positive',
                data: emotionData.map(i => i.positive)
            },
            {
                name: 'Neutral',
                data: emotionData.map(i => i.neutral)
            },
            {
                name: 'Negative',
                data: emotionData.map(i => i.negative)
            }
        ]
    });
</script>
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
            categories: categoryData.map(i => i.name || 'Unknown'),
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
                pointWidth: 30,
                borderRadius: 2
            }
        },

        colors: ['#2fb7a4', '#6b7280', '#e23b3b'],

        series: [{
                name: 'Positive',
                data: categoryData.map(i => i.positive)
            },
            {
                name: 'Neutral',
                data: categoryData.map(i => i.neutral)
            },
            {
                name: 'Negative',
                data: categoryData.map(i => i.negative)
            }
        ]
    });
</script>
