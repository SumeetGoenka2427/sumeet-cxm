<div class="container">
    @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])

    <div class="dashboardMain mainSection pb-4">
        @include('layouts.survey-nav-header')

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
                    <div class="fs-5 text-black fw-bold">{{ $totalThemes }}</div>
                    <div class="small text-muted">Identified topics</div>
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
                    <div class="fs-5 text-black fw-bold">{{ $totalRecommendations }}</div>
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

        {{-- ================= KEY FEEDBACK THEMES ================= --}}
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="cardBox mb-3">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Key Feedback Themes</h5>
                        <small class="text-muted fs-8">Ranked by frequency</small>
                    </div>

                    {{-- CARD 1 --}}
                    <div class="theme-card bg-soft-green">
                        <div class="d-flex justify-content-between gap-2">
                            <div class="d-flex">
                                <div class="rank-badge badge-green">1</div>
                                <div>
                                    <h6 class="fw-semibold mb-2 fs-7">
                                        {{ $themeCards[0]['category'] ?? '' }}
                                    </h6>
                                    <p class="text-muted mb-3 fs-8">
                                        {{ $themeCards[0]['main_observation'] ?? '' }}
                                    </p>
                                </div>
                            </div>
                            <div class="fw-semibold text-success text-nowrap">
                                {{ $themeCards[0]['mentions'] ?? 0 }} mentions
                            </div>
                        </div>
                    </div>

                    {{-- CARD 2 --}}
                    <div class="theme-card bg-soft-blue">
                        <div class="d-flex justify-content-between gap-2">
                            <div class="d-flex">
                                <div class="rank-badge badge-blue">2</div>
                                <div>
                                    <h6 class="fw-semibold mb-2 fs-7">
                                        {{ $themeCards[1]['category'] ?? '' }}
                                    </h6>
                                    <p class="text-muted mb-3 fs-8">
                                        {{ $themeCards[1]['main_observation'] ?? '' }}
                                    </p>
                                </div>
                            </div>
                            <div class="fw-semibold text-primary text-nowrap">
                                {{ $themeCards[1]['mentions'] ?? 0 }} mentions
                            </div>
                        </div>
                    </div>

                    {{-- CARD 3 --}}
                    <div class="theme-card bg-soft-yellow">
                        <div class="d-flex justify-content-between gap-2">
                            <div class="d-flex">
                                <div class="rank-badge badge-yellow">3</div>
                                <div>
                                    <h6 class="fw-bold mb-2 fs-7">
                                        {{ $themeCards[2]['category'] ?? '' }}
                                    </h6>
                                    <p class="text-muted mb-3 fs-8">
                                        {{ $themeCards[2]['main_observation'] ?? '' }}
                                    </p>
                                </div>
                            </div>
                            <div class="fw-semibold text-warning text-nowrap">
                                {{ $themeCards[2]['mentions'] ?? 0 }} mentions
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="#" class="text-orange">
                            View All 12 Themes →
                        </a>
                    </div>

                </div>

                {{-- ================= PAIN POINTS ================= --}}
                <div class="cardBox mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Critical Pain Points</h5>
                        <div class="badge-urgent">High Priority</div>
                    </div>

                    {{-- PAIN 1 --}}
                    <div class="pain-card bg-soft-red">
                        <h6 class="fw-semibold">{{ $painPointCards[0]['category'] ?? '' }}</h6>
                        <p class="text-muted mb-2 fs-8">
                            {{ $painPointCards[0]['observation'] ?? '' }}
                        </p>
                    </div>

                    {{-- PAIN 2 --}}
                    <div class="pain-card bg-soft-orange">
                        <h6 class="fw-semibold">{{ $painPointCards[1]['category'] ?? '' }}</h6>
                        <p class="text-muted mb-2 fs-8">
                            {{ $painPointCards[1]['observation'] ?? '' }}
                        </p>
                    </div>

                    {{-- PAIN 3 --}}
                    <div class="pain-card bg-soft-yellow">
                        <h6 class="fw-semibold">{{ $painPointCards[2]['category'] ?? '' }}</h6>
                        <p class="text-muted mb-2 fs-8">
                            {{ $painPointCards[2]['observation'] ?? '' }}
                        </p>
                    </div>
                    <div class="text-center mt-3">
                        <a href="#" class="text-orange">
                            View All Pain Points →
                        </a>
                    </div>
                </div>
            </div>

            {{-- ================= RIGHT SIDEBAR ================= --}}
            <div class="col-lg-4">

                {{-- POSITIVE HIGHLIGHTS --}}
                <div class="cardBox mb-3">
                    <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Positive Highlights</h5>

                    <div class="highlight-card">
                        <div class="quote">"{{ $highlightCards[0]['remark'] ?? '' }}"</div>
                        <div class="mention">Mentioned {{ $highlightCards[0]['nps'] ?? 0 }} times</div>
                    </div>

                    <div class="highlight-card">
                        <div class="quote">"{{ $highlightCards[1]['remark'] ?? '' }}"</div>
                        <div class="mention">Mentioned {{ $highlightCards[1]['nps'] ?? 0 }} times</div>
                    </div>

                    <div class="highlight-card">
                        <div class="quote">"{{ $highlightCards[2]['remark'] ?? '' }}"</div>
                        <div class="mention">Mentioned {{ $highlightCards[2]['nps'] ?? 0 }} times</div>
                    </div>

                    <div class="highlight-card">
                        <div class="quote">"{{ $highlightCards[3]['remark'] ?? '' }}"</div>
                        <div class="mention">Mentioned {{ $highlightCards[3]['nps'] ?? 0 }} times</div>
                    </div>
                </div>

                {{-- AI RECOMMENDATIONS --}}
                <div class="cardBox mb-3">
                    <h5 class="fs-6 mb-3 fw-semibold text-capitalize">⚡ AI Recommendations</h5>

                    <div class="rec-card d-flex align-items-start gap-1">
                        <div class="num-badge">1</div>
                        <p class="fs-8 mb-0">{{ $recommendationCards[0]['main_recommendation'] ?? '' }}</p>
                    </div>

                    <div class="rec-card d-flex align-items-start gap-1">
                        <div class="num-badge">2</div>
                        <p class="fs-8 mb-0">{{ $recommendationCards[1]['main_recommendation'] ?? '' }}</p>
                    </div>

                    <div class="rec-card d-flex align-items-start gap-1">
                        <div class="num-badge">3</div>
                        <p class="fs-8 mb-0">{{ $recommendationCards[2]['main_recommendation'] ?? '' }}</p>
                    </div>

                    <a href="#" class="btn orangeBtn w-100 justify-content-center">
                        View All
                    </a>

                </div>
            </div>
        </div>

    </div>
</div>
