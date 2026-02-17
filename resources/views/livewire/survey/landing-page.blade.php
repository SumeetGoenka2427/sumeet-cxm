    <div class="container">
        @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])
        <div class="dashboardMain mainSection pb-4">
            @include('layouts.survey-nav-header')

            <!-- STATS -->
            <div class="row g-3">

                <div class="col-md-4 mb-3">
                    <div class="ui-card stat-card cardBox d-flex justify-content-between gap-2">
                        <div>
                            <div class="text-muted small">Total Responses</div>
                            <h3 class="fw-semibold">12,450</h3>
                            <div class="text-success small">↗ +12.5%</div>
                        </div>
                        <div class="icon-box">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="ui-card stat-card cardBox d-flex justify-content-between gap-2">
                        <div>
                            <div class="text-muted small">Avg. Completion Rate</div>
                            <h3 class="fw-semibold">86.2%</h3>
                            <div class="text-success small">↗ +4.1%</div>
                        </div>
                        <div class="icon-box">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="ui-card stat-card cardBox d-flex justify-content-between gap-2">
                        <div>
                            <div class="text-muted small">Net Promoter Score</div>
                            <h3 class="fw-semibold">72</h3>
                            <span class="badge bg-light text-dark fw-normal">Stable</span>
                        </div>
                        <div class="icon-box">
                            <i class="bi bi-heart"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- HERO + INSIGHTS -->
            <div class="row g-3">

                <div class="col-lg-8 mb-3">

                    <div class="hero h-100">

                        <span class="badge  text-dark mb-3 px-3 py-2">
                            ⚡ AI-Powered Builder
                        </span>

                        <h3>Create a new survey in seconds</h3>

                        <p class="opacity-75">
                            Describe your goal, and our AI will generate the perfect questions and logic for
                            you.
                        </p>

                        <button class="btn btn-light me-2 fs-7">
                            <i class="bi bi-magic"></i> Generate with AI
                        </button>

                        <button class="btn  btn-outline-dark fs-7">
                            + Start from Scratch
                        </button>

                    </div>

                </div>

                <div class="col-lg-4 mb-3">

                    <div class="ui-card cardBox">

                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="fs-6 mb-0 fw-semibold text-capitalize">💡 AI Insights</h5>
                            <small class="text-muted">Just now</small>
                        </div>

                        <div class="insight-item mb-2">
                            <b>Product Feedback:</b> Users mentioned "pricing" 15% more frequently this week.
                        </div>

                        <div class="insight-item">
                            <b>NPS Trend:</b> Promoters are highlighting "customer support".
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('ai-analysis') }}" class="text-orange">View Full Analysis</a>
                        </div>

                    </div>

                </div>

            </div>

            <!-- RECENT SURVEYS -->
            <!-- RECENT SURVEYS HEADER -->
            <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Recent Surveys
                </h5>
                <div>
                    <button type="button"><i class="bi bi-funnel me-3 text-muted"></i></button>
                    <button type="button"> <i class="bi bi-grid text-muted"></i></button>
                </div>

            </div>


            <div class="row g-3">

                <!-- CARD 1 -->
                <div class="col-md-4 mb-3">

                    <div class="card border-0 shadow-sm rounded-4 p-3">

                        <div class="d-flex justify-content-between align-items-start">

                            <span class="badge-resolved">
                                Active
                            </span>

                            <i class="bi bi-three-dots text-muted"></i>

                        </div>

                        <h6 class="mt-3 fw-semibold">
                            Q3 Customer Satisfaction
                        </h6>

                        <p class="text-muted small mb-3">
                            Quarterly feedback survey sent to all enterprise customers regarding...
                        </p>

                        <div class="d-flex justify-content-between text-muted small">

                            <div>
                                <i class="bi bi-chat-left-text"></i>
                                1,240 responses
                            </div>

                            <div>
                                <i class="bi bi-clock"></i>
                                2d ago
                            </div>

                        </div>

                    </div>

                </div>


                <!-- CARD 2 -->
                <div class="col-md-4 mb-3">

                    <div class="card border-0 shadow-sm rounded-4 p-3">

                        <div class="d-flex justify-content-between align-items-start">

                            <span class="badge-secondary">
                                Draft
                            </span>

                            <i class="bi bi-three-dots text-muted"></i>

                        </div>

                        <h6 class="mt-3 fw-semibold">
                            Product Market Fit
                        </h6>

                        <p class="text-muted small mb-3">
                            Initial research for the upcoming mobile application launch targeting...
                        </p>

                        <div class="text-muted small">

                            <i class="bi bi-pencil"></i>
                            Edited just now

                        </div>

                    </div>

                </div>


                <!-- CARD 3 -->
                <div class="col-md-4 mb-3">

                    <div class="card border-0 shadow-sm rounded-4 p-3">

                        <div class="d-flex justify-content-between align-items-start">

                            <span class="badge-purple">
                                Closed
                            </span>

                            <i class="bi bi-three-dots text-muted"></i>

                        </div>

                        <h6 class="mt-3 fw-semibold">
                            Employee Engagement
                        </h6>

                        <p class="text-muted small mb-3">
                            Annual internal survey to measure team satisfaction and workplace...
                        </p>

                        <div class="d-flex justify-content-between text-muted small">

                            <div>
                                <i class="bi bi-chat-left-text"></i>
                                342 responses
                            </div>

                            <div>
                                <i class="bi bi-calendar"></i>
                                Ended Oct 12
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
