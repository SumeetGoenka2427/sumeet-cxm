<div class="container">
    @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])

    <div class="dashboardMain mainSection pb-4">
        @include('layouts.survey-nav-header')
        <style>
            .custom-modal-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.45);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
            }

            .custom-modal-box {
                background: #fff;
                width: 600px;
                max-width: 95%;
            }
        </style>

        <div class="profileHeader position-relative top-0 d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="mb-1 fs-5">AI Insights Deep Dive</h1>
                <div class="fs-8">Comprehensive analysis of Q3 Customer Satisfaction Survey</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div>
                    <select class="form-select" style="font-size:14px">
                        <option value="">Select Survey</option>
                        <option value="account_opening">Account Opening Experience</option>
                        <option value="loan_services">Loan Services</option>
                        <option value="net_banking">Net Banking Usability</option>
                        <option value="mobile_app">Mobile App Experience</option>
                        <option value="customer_support">Customer Support</option>
                        <option value="atm_experience">ATM Experience</option>
                        <option value="feedback">General Feedback</option>
                    </select>
                </div>
                <div><input type="date" class="form-control" placeholder="12-2-2020"></div>
                <div><input type="date" class="form-control" placeholder="12-2-2020"></div>
            </div>
        </div>

        {{-- <div class="d-flex justify-content-center text-center">
                <button class="btn btn-primary border btn-sm me-2 justify-content-center">Share</button>
                <button class="btn orangeBtn border btn-sm justify-content-center" wire:click="loadData">
                    Refresh Analysis
                </button>
            </div> --}}

        {{-- ================= TOP SUMMARY CARDS ================= --}}
        <div class="row g-3">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="card-title-small">Overall Sentiment</span>
                        <div class="icon-box bg-soft-green">😊</div>
                    </div>
                    <div class="fs-5 text-black fw-bold">{{ $overallSentimentLabel }}</div>
                    <div class="text-green small">
                        {{ $sentimentPercent['Positive'] }}% favorable
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="card-title-small">Key Themes</span>
                        <div class="icon-box bg-soft-blue">🏷️</div>
                    </div>
                    {{-- <div class="fs-5 text-black fw-bold">8</div> --}}
                    @foreach ($totalThemes as $sentiment => $count)
                        <span class="{{ $sentiment === 'Positive' ? 'text-success' : 'text-danger' }}">
                            {{ $count }} {{ $sentiment }}
                        </span>
                        <br>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="card-title-small">Pain Points</span>
                        <div class="icon-box bg-soft-red">❗</div>
                    </div>
                    <div class="fs-5 text-black fw-bold">{{ $totalPainPoints }}</div>
                    <div class="text-danger small">Critical issues</div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-3">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="card-title-small">Action Items</span>
                        <div class="icon-box bg-soft-purple">✔️</div>
                    </div>
                    <div class="fs-5 text-black fw-bold">{{ $allTickets }}</div>
                    <div class="text-purple small">Recommendations</div>
                </div>
            </div>
        </div>

        {{-- ================= SENTIMENT DISTRIBUTION ================= --}}
        <div class="cardBox mb-3 sentimentDiv">
            <div class="row g-3">
                <div class="col-lg-5 mb-3">

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <div><span class="dot bg-success"></span> Positive</div>
                            <strong>{{ $sentimentPercent['Positive'] }}%</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: {{ $sentimentPercent['Positive'] }}%">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <div><span class="dot bg-secondary"></span> Neutral</div>
                            <strong>{{ $sentimentPercent['Neutral'] }}%</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-secondary" style="width: {{ $sentimentPercent['Neutral'] }}%">
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <div><span class="dot bg-danger"></span> Negative</div>
                            <strong>{{ $sentimentPercent['Negative'] }}%</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-danger" style="width: {{ $sentimentPercent['Negative'] }}%">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-lg-7 mb-3">
                    <div class="trend-box">
                        <h6 class="mb-4 fw-semibold fs-7">Emotion Distribution</h6>

                        {{-- Emotion Row 1 --}}
                        <div class="d-flex align-items-center mb-3">
                            <small class="me-3 text-muted" style="min-width:100px;">
                                {{ $emotionRows[0]['emotion'] ?? '' }}
                            </small>
                            <div class="flex-grow-1 bg-success trend-bar me-2"
                                style="width: {{ $emotionRows[0]['positive'] ?? 0 }}%"></div>
                            <div class="bg-secondary trend-bar me-2"
                                style="width: {{ $emotionRows[0]['neutral'] ?? 0 }}%">
                            </div>
                            <div class="bg-danger trend-bar" style="width: {{ $emotionRows[0]['negative'] ?? 0 }}%">
                            </div>
                        </div>

                        {{-- Emotion Row 2 --}}
                        <div class="d-flex align-items-center mb-3">
                            <small class="me-3 text-muted" style="min-width:100px;">
                                {{ $emotionRows[1]['emotion'] ?? '' }}
                            </small>
                            <div class="flex-grow-1 bg-success trend-bar me-2"
                                style="width: {{ $emotionRows[1]['positive'] ?? 0 }}%"></div>
                            <div class="bg-secondary trend-bar me-2"
                                style="width: {{ $emotionRows[1]['neutral'] ?? 0 }}%">
                            </div>
                            <div class="bg-danger trend-bar" style="width: {{ $emotionRows[1]['negative'] ?? 0 }}%">
                            </div>
                        </div>

                        {{-- Emotion Row 3 --}}
                        <div class="d-flex align-items-center">
                            <small class="me-3 text-muted" style="min-width:100px;">
                                {{ $emotionRows[2]['emotion'] ?? '' }}
                            </small>
                            <div class="flex-grow-1 bg-success trend-bar me-2"
                                style="width: {{ $emotionRows[2]['positive'] ?? 0 }}%"></div>
                            <div class="bg-secondary trend-bar me-2"
                                style="width: {{ $emotionRows[2]['neutral'] ?? 0 }}%">
                            </div>
                            <div class="bg-danger trend-bar" style="width: {{ $emotionRows[2]['negative'] ?? 0 }}%">
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <div class="cardBox mb-3">

            <h6 class="fs-6 mb-0 fw-semibold text-capitalize">Theme</h6>
            <p class="text-muted small">List of all themes and related metrics of this project</p>
            <div class="table-responsive tableDiv2">
                <table class="table theme-table">
                    <thead>
                        <tr>
                            <th class=" w-50">Themes</th>
                            <th>Sentiment</th>
                            <th class="w-25 text-center">Volume</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td class="text-black w-50"><button class="btn btn-link fs-7 p-0 text-black text-start" type="button">▶ Pricing &
                                    Offers</button></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="sentiment-bar">
                                        <div class="bar orange"></div>
                                        <div class="bar red"></div>
                                        <div class="bar green"></div>
                                    </div>
                                    <span>0.6</span>
                                </div>
                            </td>
                            <td class=" text-center">5</td>
                        </tr>

                        <tr>
                            <td class="text-black w-50"><button class="btn btn-link fs-7 p-0 text-black text-start" type="button">▶ Staff
                                    Behavior</button></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="sentiment-bar">
                                        <div class="bar orange"></div>
                                        <div class="bar red"></div>
                                        <div class="bar green"></div>
                                    </div>
                                    <span>0.8</span>
                                </div>
                            </td>
                            <td class=" text-center">9</td>
                        </tr>

                        <tr>
                            <td class="text-black w-50"><button class="btn btn-link fs-7 p-0 text-black text-start" type="button">▶ Store
                                    Layout & Navigation</button></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="sentiment-bar">
                                        <div class="bar orange"></div>
                                        <div class="bar red"></div>
                                        <div class="bar green"></div>
                                    </div>
                                    <span>0.5</span>
                                </div>
                            </td>
                            <td class=" text-center">7</td>
                        </tr>

                        <tr>
                            <td class="text-black w-50"><button class="btn btn-link fs-7 p-0 text-black text-start" type="button">▼ Product
                                    Availability & Variety</button></td>
                            <td>0.9</td>
                            <td class=" text-center">9</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="p-0">

                                <table class="table theme-table mb-0 bg-light">

                                    <tbody>

                                        <tr>
                                            <td class="text-black w-50">Limited Stock</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="sentiment-bar">
                                                        <div class="bar orange"></div>
                                                        <div class="bar red"></div>
                                                        <div class="bar green"></div>
                                                    </div>
                                                    <span>0.8</span>
                                                </div>
                                            </td>
                                            <td class="w-25 text-center">9</td>
                                        </tr>

                                        <tr>
                                            <td class="text-black w-50">Unavailable Essentials</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="sentiment-bar">
                                                        <div class="bar orange"></div>
                                                        <div class="bar red"></div>
                                                        <div class="bar green"></div>
                                                    </div>
                                                    <span>0.6</span>
                                                </div>
                                            </td>
                                            <td class="w-25 text-center">7</td>
                                        </tr>

                                        <tr>
                                            <td class="text-black w-50">Wide Product Range</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="sentiment-bar">
                                                        <div class="bar orange"></div>
                                                        <div class="bar red"></div>
                                                        <div class="bar green"></div>
                                                    </div>
                                                    <span>0.3</span>
                                                </div>
                                            </td>
                                            <td class="w-25 text-center">4</td>
                                        </tr>

                                        <tr>
                                            <td class="text-black w-50">Restocking Delays</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="sentiment-bar">
                                                        <div class="bar orange"></div>
                                                        <div class="bar red"></div>
                                                        <div class="bar green"></div>
                                                    </div>
                                                    <span>0.7</span>
                                                </div>
                                            </td>
                                            <td class="w-25 text-center">1</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </td>

                    </tbody>
                </table>
            </div>
        </div>

        {{-- ================= KEY FEEDBACK THEMES ================= --}}
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="cardBox mb-3">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Key Feedback Themes</h5>
                        <small class="text-muted fs-8">Ranked by frequency</small>
                    </div>

                    {{-- CARD 1 --}}
                    @foreach (array_slice($themeCards, 0, 3) as $index => $theme)
                        @php
                            $rank = $index + 1;
                            $styles = [
                                1 => [
                                    'bg' => 'bg-soft-green',
                                    'badge' => 'badge-green',
                                    'text' => 'text-success',
                                    'tag' => 'tag-green',
                                ],
                                2 => [
                                    'bg' => 'bg-soft-blue',
                                    'badge' => 'badge-blue',
                                    'text' => 'text-primary',
                                    'tag' => 'tag-blue',
                                ],
                                3 => [
                                    'bg' => 'bg-soft-yellow',
                                    'badge' => 'badge-yellow',
                                    'text' => 'text-warning',
                                    'tag' => 'tag-yellow',
                                ],
                            ];

                            $style = $styles[$rank] ?? [
                                'bg' => 'bg-light',
                                'badge' => 'badge-secondary',
                                'text' => 'text-dark',
                                'tag' => 'tag-secondary',
                            ];

                        @endphp

                        <div class="theme-card {{ $style['bg'] }}">
                            <div class="d-flex justify-content-between gap-2">
                                <div class="d-flex">
                                    <div class="rank-badge {{ $style['badge'] }}">{{ $rank }}</div>
                                    <div>
                                        <h6 class="fw-semibold mb-2 fs-7">{{ $theme['category'] }}
                                            ({{ $theme['sentiment'] }})</h6>
                                        <p class="text-muted mb-3 fs-8">
                                            {{ $theme['main_observation'] }}
                                        </p>
                                        @if (!empty($theme['keywords']))
                                            <div class="mt-2 d-flex flex-wrap gap-1">
                                                @foreach (explode(',', $theme['keywords']) as $keyword)
                                                    <span class="tag {{ $style['tag'] }}">
                                                        {{ trim($keyword) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                    </div>
                                </div>
                                <div class="fw-semibold {{ $style['text'] }} text-nowrap">
                                    {{ $theme['mentions'] }} mentions
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="text-center mt-4">
                        <button wire:click="feedBackThemes" class="text-orange">
                            View All {{ count($themeCards) }} Themes →
                        </button>
                    </div>
                    @if ($showThemesModal)
                        <div class="custom-modal-overlay">
                            <div class="custom-modal-box shadow-lg rounded p-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-semibold mb-0">All Feedback Themes</h5>
                                    <button wire:click="closeThemesModal" class="btn btn-sm btn-light">✕</button>
                                </div>

                                <div style="max-height:70vh; overflow-y:auto;">

                                    @foreach ($themeCards as $index => $theme)
                                        @php
                                            $rank = $index + 1;

                                            $styles = [
                                                [
                                                    'bg' => 'bg-soft-green',
                                                    'badge' => 'badge-green',
                                                    'text' => 'text-success',
                                                    'tag' => 'tag-green',
                                                ],
                                                [
                                                    'bg' => 'bg-soft-blue',
                                                    'badge' => 'badge-blue',
                                                    'text' => 'text-primary',
                                                    'tag' => 'tag-blue',
                                                ],
                                                [
                                                    'bg' => 'bg-soft-yellow',
                                                    'badge' => 'badge-yellow',
                                                    'text' => 'text-warning',
                                                    'tag' => 'tag-yellow',
                                                ],
                                            ];

                                            $style = $styles[$index % count($styles)];
                                        @endphp


                                        <div class="theme-card {{ $style['bg'] }} mb-3">
                                            <div class="d-flex justify-content-between gap-2">
                                                <div class="d-flex">
                                                    <div class="rank-badge {{ $style['badge'] }}">{{ $rank }}
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-semibold mb-2 fs-7">{{ $theme['category'] }}
                                                            ({{ $theme['sentiment'] }})
                                                        </h6>
                                                        <p class="text-muted mb-3 fs-8">
                                                            {{ $theme['main_observation'] }}</p>
                                                        @if (!empty($theme['keywords']))
                                                            <div class="mt-2 d-flex flex-wrap gap-1">
                                                                @foreach (explode(',', $theme['keywords']) as $keyword)
                                                                    <span class="tag {{ $style['tag'] }}">
                                                                        {{ trim($keyword) }}
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="fw-semibold {{ $style['text'] }} text-nowrap">
                                                    {{ $theme['mentions'] }} mentions
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    @endif

                </div>

                {{-- ================= PAIN POINTS ================= --}}
                <div class="cardBox mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Critical Pain Points</h5>
                        <div class="badge-urgent">High Priority</div>
                    </div>

                    @foreach (array_slice($painPointCards, 0, 3) as $index => $pain)
                        @php
                            $styles = ['bg-soft-red', 'bg-soft-orange', 'bg-soft-yellow'];
                            $tagStyles = ['tag-red', 'tag-orange', 'tag-yellow'];

                            $bg = $styles[$index % count($styles)];
                            $tagClass = $tagStyles[$index % count($tagStyles)];
                        @endphp


                        <div class="pain-card {{ $bg }}">
                            <h6 class="fw-semibold">{{ $pain['category'] }}</h6>

                            <p class="text-muted mb-2 fs-8">
                                {{ $pain['observation'] }}
                            </p>

                            @if (!empty($pain['keywords']))
                                @php
                                    $keywords = array_filter(array_map('trim', explode(',', $pain['keywords'])));
                                @endphp

                                <div class="d-flex flex-wrap gap-1">
                                    @foreach ($keywords as $keyword)
                                        <span class="tag {{ $tagClass }}">
                                            {{ $keyword }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <div class="text-center mt-3">
                        <button wire:click="openPainPointsModal" class="text-orange">
                            View All {{ count($painPointCards) }} Pain Points →
                        </button>
                    </div>
                    @if ($showPainPointsModal)
                        <div class="custom-modal-overlay">
                            <div class="custom-modal-box shadow-lg rounded p-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-semibold mb-0">All Critical Pain Points</h5>
                                    <button wire:click="closePainPointsModal" class="btn btn-sm btn-light">✕</button>
                                </div>

                                <div style="max-height:70vh; overflow-y:auto;">

                                    @foreach ($painPointCards as $index => $pain)
                                        @php
                                            $styles = ['bg-soft-red', 'bg-soft-orange', 'bg-soft-yellow'];

                                            $bg = $styles[$index % count($styles)];
                                        @endphp

                                        <div class="pain-card {{ $bg }} mb-3">
                                            <h6 class="fw-semibold">{{ $pain['category'] }}</h6>
                                            <p class="text-muted mb-2 fs-8">
                                                {{ $pain['observation'] }}
                                            </p>
                                            @if (!empty($pain['keywords']))
                                                @php
                                                    $keywords = array_filter(
                                                        array_map('trim', explode(',', $pain['keywords'])),
                                                    );
                                                @endphp

                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach ($keywords as $keyword)
                                                        <span class="tag {{ $tagClass }}">
                                                            {{ $keyword }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            {{-- ================= RIGHT SIDEBAR ================= --}}
            <div class="col-lg-4">

                {{-- AI RECOMMENDATIONS --}}
                <div class="cardBox mb-3">
                    <h5 class="fs-6 mb-3 fw-semibold text-capitalize">⚡ AI Recommendations</h5>

                    @foreach (array_slice($recommendationCards, 0, 3) as $index => $rec)
                        <div class="rec-card d-flex align-items-start gap-1">
                            <div class=" d-flex align-items-start gap-1">
                                <div class="num-badge">{{ $index + 1 }}</div>
                                <div>
                                    <h6 class="fw-semibold">{{ $rec['category'] }}</h6>
                                    {{ \Illuminate\Support\Str::limit($rec['main_recommendation'], 83) }}
                                </div>
                            </div>
                        </div>
                    @endforeach


                    <button wire:click="openRecommendationsModal" class="btn orangeBtn w-100 justify-content-center">
                        View All {{ count($recommendationCards) }}
                    </button>
                    @if ($showRecommendationsModal)
                        <div class="custom-modal-overlay">
                            <div class="custom-modal-box shadow-lg rounded p-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-semibold mb-0">All AI Recommendations</h5>
                                    <button wire:click="closeRecommendationsModal"
                                        class="btn btn-sm btn-light">✕</button>
                                </div>

                                <div style="max-height:70vh; overflow-y:auto;">

                                    @foreach ($recommendationCards as $index => $rec)
                                        <div class="rec-card d-flex align-items-start gap-1">
                                            <div class=" d-flex align-items-start gap-1">
                                                <div class="num-badge">{{ $index + 1 }}</div>
                                                <div>
                                                    <h6 class="fw-semibold">{{ $rec['category'] }}</h6>
                                                    <p class="fs-8 mb-0">{{ $rec['main_recommendation'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    @endif


                </div>

                {{-- POSITIVE HIGHLIGHTS --}}
                <div class="cardBox mb-3">
                    <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Positive Highlights</h5>

                    <div class="highlight-card">
                        <div class="quote">"{{ $highlightCards[0]['remark'] ?? '' }}"</div>
                        {{-- <div class="mention">Mentioned {{ $highlightCards[0]['nps'] ?? 0 }} times</div> --}}
                    </div>

                    <div class="highlight-card">
                        <div class="quote">"{{ $highlightCards[1]['remark'] ?? '' }}"</div>
                        {{-- <div class="mention">Mentioned {{ $highlightCards[1]['nps'] ?? 0 }} times</div> --}}
                    </div>

                    <div class="highlight-card">
                        <div class="quote">"{{ $highlightCards[2]['remark'] ?? '' }}"</div>
                        {{-- <div class="mention">Mentioned {{ $highlightCards[2]['nps'] ?? 0 }} times</div> --}}
                    </div>

                    <div class="highlight-card">
                        <div class="quote">"{{ $highlightCards[3]['remark'] ?? '' }}"</div>
                        {{-- <div class="mention">Mentioned {{ $highlightCards[3]['nps'] ?? 0 }} times</div> --}}
                    </div>
                </div>


            </div>
        </div>

    </div>
</div>
