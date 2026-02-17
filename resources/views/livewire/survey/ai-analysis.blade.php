    <div class="container">
        @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])
        <div class="dashboardMain mainSection pb-4">
            @include('layouts.survey-nav-header')

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h1 class="mb-1 fs-5">✨ AI Insights Deep Dive</h1>
                    <div class="fs-8">Comprehensive analysis of Q3 Customer Satisfaction Survey</div>
                </div>

                <div class="d-flex justify-content-center text-center">
                    <button class="btn btn-primary border btn-sm me-2 justify-content-center">Share</button>
                    <button class="btn orangeBtn border btn-sm justify-content-center">Refresh Analysis</button>
                </div>

            </div>

            <div class="row g-3">

                <!-- Card 1 -->
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="cardBox">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="card-title-small">Overall Sentiment</span>
                            <div class="icon-box bg-soft-green">😊</div>
                        </div>
                        <div class=" fs-5 text-black fw-bold">Positive</div>
                        <div class="text-green small">72% favorable</div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="cardBox">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="card-title-small">Key Themes</span>
                            <div class="icon-box bg-soft-blue">🏷️</div>
                        </div>
                        <div class=" fs-5 text-black fw-bold">12</div>
                        <div class="small text-muted">Identified topics</div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="cardBox">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="card-title-small">Pain Points</span>
                            <div class="icon-box bg-soft-red">❗</div>
                        </div>
                        <div class=" fs-5 text-black fw-bold">8</div>
                        <div class="text-danger small">Critical issues</div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="cardBox">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="card-title-small">Action Items</span>
                            <div class="icon-box bg-soft-purple">✔️</div>
                        </div>
                        <div class=" fs-5 text-black fw-bold">15</div>
                        <div class="text-purple small">Recommendations</div>
                    </div>
                </div>
            </div>

            <div class="cardBox mb-3 sentimentDiv">

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Sentiment Distribution</h5>
                        <div class="fs-8">Breakdown of emotional tone across all responses</div>
                    </div>

                    <a href="#" class="text-decoration-none text-orange">View Details →</a>
                </div>

                <div class="row g-3">

                    <!-- LEFT SIDE -->
                    <div class="col-lg-5 mb-3">

                        <!-- Positive -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <span class="dot bg-success"></span> Positive
                                </div>
                                <strong class="fw-medium text-black">72%</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width:72%"></div>
                            </div>
                        </div>

                        <!-- Neutral -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <span class="dot bg-secondary"></span> Neutral
                                </div>
                                <strong class="fw-medium text-black">18%</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-secondary" style="width:18%"></div>
                            </div>
                        </div>

                        <!-- Negative -->
                        <div>
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <span class="dot bg-danger"></span> Negative
                                </div>
                                <strong class="fw-medium text-black">10%</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-danger" style="width:10%"></div>
                            </div>
                        </div>

                    </div>

                    <!-- RIGHT SIDE -->
                    <div class="col-lg-7 mb-3">

                        <div class="trend-box">

                            <h6 class="mb-4 fw-semibold fs-7">Sentiment Trend Over Time</h6>

                            <!-- Week 1 -->
                            <div class="d-flex align-items-center mb-3">
                                <small class="me-3 text-muted" style="width:70px;">Week 1</small>
                                <div class="flex-grow-1 bg-success trend-bar me-2" style="width:60%"></div>
                                <div class="bg-secondary trend-bar me-2" style="width:18%"></div>
                                <div class="bg-danger trend-bar" style="width:10%"></div>
                            </div>

                            <!-- Week 2 -->
                            <div class="d-flex align-items-center mb-3">
                                <small class="me-3 text-muted" style="width:70px;">Week 2</small>
                                <div class="flex-grow-1 bg-success trend-bar me-2" style="width:65%"></div>
                                <div class="bg-secondary trend-bar me-2" style="width:15%"></div>
                                <div class="bg-danger trend-bar" style="width:10%"></div>
                            </div>

                            <!-- Week 3 -->
                            <div class="d-flex align-items-center">
                                <small class="me-3 text-muted" style="width:70px;">Week 3</small>
                                <div class="flex-grow-1 bg-success trend-bar me-2" style="width:62%"></div>
                                <div class="bg-secondary trend-bar me-2" style="width:16%"></div>
                                <div class="bg-danger trend-bar" style="width:10%"></div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="row g-3">
                <!-- LEFT SIDE -->
                <div class="col-lg-8">
                    <div class="cardBox mb-3">

                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Key Feedback Themes</h5>
                            <small class="text-muted fs-8">Ranked by frequency</small>
                        </div>

                        <!-- Card 1 -->
                        <div class="theme-card bg-soft-green">
                            <div class="d-flex justify-content-between gap-2">

                                <div class="d-flex">
                                    <div class="rank-badge badge-green">1</div>

                                    <div>
                                        <h6 class="fw-semibold mb-2 fs-7">Customer Support Excellence</h6>
                                        <p class="text-muted mb-3 fs-8">
                                            Users consistently praise the responsiveness and helpfulness of the
                                            support team,
                                            particularly for technical issues.
                                        </p>

                                        <span class="tag tag-green">helpful</span>
                                        <span class="tag tag-green">responsive</span>
                                        <span class="tag tag-green">knowledgeable</span>
                                        <span class="tag tag-green">quick</span>
                                    </div>
                                </div>

                                <div class="fw-semibold text-success text-nowrap">342 mentions</div>

                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="theme-card bg-soft-blue">
                            <div class="d-flex justify-content-between gap-2">

                                <div class="d-flex">
                                    <div class="rank-badge badge-blue">2</div>

                                    <div>
                                        <h6 class="fw-semibold mb-2 fs-7">Product Features & Usability</h6>
                                        <p class="text-muted mb-3 fs-8">
                                            Positive feedback on recent feature updates, especially the new
                                            dashboard and
                                            mobile app improvements.
                                        </p>

                                        <span class="tag tag-blue">intuitive</span>
                                        <span class="tag tag-blue">powerful</span>
                                        <span class="tag tag-blue">easy to use</span>
                                    </div>
                                </div>

                                <div class="fw-semibold text-primary text-nowrap">287 mentions</div>

                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="theme-card bg-soft-yellow">
                            <div class="d-flex justify-content-between gap-2">

                                <div class="d-flex">
                                    <div class="rank-badge badge-yellow">3</div>

                                    <div>
                                        <h6 class="fw-bold mb-2 fs-7">Pricing & Value Perception</h6>
                                        <p class="text-muted mb-3 fs-8">
                                            Mixed sentiment regarding pricing tiers, with requests for more flexible
                                            plans
                                            and clearer value communication.
                                        </p>

                                        <span class="tag tag-yellow">expensive</span>
                                        <span class="tag tag-yellow">value</span>
                                        <span class="tag tag-yellow">pricing</span>
                                    </div>
                                </div>

                                <div class="fw-semibold text-warning text-nowrap">186 mentions</div>

                            </div>
                        </div>

                        <!-- Footer Link -->
                        <div class="text-center mt-4">
                            <a href="#" class="text-orange">
                                View All 12 Themes →
                            </a>
                        </div>

                    </div>

                    <div class="cardBox mb-3">

                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fs-6 mb-0 fw-semibold text-capitalize">Critical Pain Points</h5>
                            <div class="badge-urgent">High Priority</div>
                        </div>

                        <!-- Card 1 -->
                        <div class="pain-card bg-soft-red">
                            <div class="d-flex justify-content-between align-items-end">

                                <div class="d-flex gap-2">
                                    <div class="icon-box icon-red">✖</div>

                                    <div>
                                        <h6 class="fw-semibold">Mobile App Performance Issues</h6>
                                        <p class="text-muted mb-2 fs-8">
                                            Users report frequent crashes and slow loading times on iOS devices,
                                            particularly during peak hours.
                                        </p>

                                        <small class="text-muted">
                                            👥 124 reports &nbsp;&nbsp; 📈 +45% vs last month
                                        </small>
                                    </div>
                                </div>

                                <div class="severity sev-critical">Critical</div>

                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="pain-card bg-soft-orange">
                            <div class="d-flex justify-content-between align-items-end">

                                <div class="d-flex gap-2">
                                    <div class="icon-box icon-orange">!</div>

                                    <div>
                                        <h6 class="fw-semibold">Onboarding Complexity</h6>
                                        <p class="text-muted mb-2 fs-8">
                                            New users find the initial setup process confusing, with too many steps
                                            and unclear instructions.
                                        </p>

                                        <small class="text-muted">
                                            👥 89 reports &nbsp;&nbsp; 📈 +12% vs last month
                                        </small>
                                    </div>
                                </div>

                                <div class="severity sev-high">High</div>

                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="pain-card bg-soft-yellow">
                            <div class="d-flex justify-content-between align-items-end">

                                <div class="d-flex gap-2">
                                    <div class="icon-box icon-yellow">i</div>

                                    <div>
                                        <h6 class="fw-semibold">Limited Integration Options</h6>
                                        <p class="text-muted mb-2 fs-8">
                                            Enterprise customers request more third-party integrations, especially
                                            with CRM and analytics tools.
                                        </p>

                                        <small class="text-muted">
                                            👥 67 reports &nbsp;&nbsp; — Stable
                                        </small>
                                    </div>
                                </div>

                                <div class="severity sev-medium">Medium</div>

                            </div>
                        </div>

                        <!-- Footer Link -->
                        <div class="text-center mt-4">
                            <a href="#" class="text-orange">
                                View All Pain Points →
                            </a>
                        </div>

                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="cardBox mb-3">

                        <!-- Header -->
                        <h5 class="fs-6 mb-0 fw-semibold text-capitalize">
                            Positive Highlights
                        </h5>

                        <!-- Card 1 -->
                        <div class="highlight-card">
                            <div class="d-flex">
                                <div class="icon"><i class="bi bi-hand-thumbs-up"></i></div>
                                <div>
                                    <div class="quote">"Best customer support I've experienced in years!"</div>
                                    <div class="mention">Mentioned 89 times</div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="highlight-card">
                            <div class="d-flex">
                                <div class="icon"><i class="bi bi-hand-thumbs-up"></i></div>
                                <div>
                                    <div class="quote">"The new dashboard is incredibly intuitive and saves me
                                        hours."</div>
                                    <div class="mention">Mentioned 76 times</div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="highlight-card">
                            <div class="d-flex">
                                <div class="icon"><i class="bi bi-hand-thumbs-up"></i></div>
                                <div>
                                    <div class="quote">"Love the mobile app updates - much faster now!"</div>
                                    <div class="mention">Mentioned 54 times</div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 4 -->
                        <div class="highlight-card">
                            <div class="d-flex">
                                <div class="icon"><i class="bi bi-hand-thumbs-up"></i></div>
                                <div>
                                    <div class="quote">"Great value for money compared to competitors."</div>
                                    <div class="mention">Mentioned 42 times</div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="cardBox mb-3">
                        <h5 class="fs-6 mb-3 fw-semibold text-capitalize">#Top Keywords</h5>

                        <div class="keywordGroup">
                            <span class="keyword blue-light">support</span>
                            <span class="keyword blue-light">easy</span>
                            <span class="keyword blue-soft">dashboard</span>

                            <span class="keyword blue-soft">features</span>
                            <span class="keyword green-soft">helpful</span>
                            <span class="keyword green-soft">fast</span>
                            <span class="keyword yellow-soft">pricing</span>

                            <span class="keyword purple-soft">mobile</span>
                            <span class="keyword purple-soft">app</span>
                            <span class="keyword gray-soft">updates</span>
                        </div>

                    </div>
                    <div class="cardBox mb-3">

                        <!-- Header -->
                        <h5 class="fs-6 mb-3 fw-semibold text-capitalize">⚡ AI Recommendations</h5>

                        <!-- Card 1 -->
                        <div class="rec-card">
                            <div class="d-flex align-items-start">
                                <div class="num-badge">1</div>
                                <div>
                                    <h6 class="fw-bold fs-7">Prioritize Mobile App Fixes</h6>
                                    <p class="mb-0  fs-8">
                                        Address iOS performance issues immediately - this is the top pain point
                                        affecting user satisfaction.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="rec-card">
                            <div class="d-flex align-items-start">
                                <div class="num-badge">2</div>
                                <div>
                                    <h6 class="fw-bold fs-7">Simplify Onboarding Flow</h6>
                                    <p class="mb-0  fs-8">
                                        Reduce setup steps and add interactive tutorials to improve new user
                                        experience.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="rec-card">
                            <div class="d-flex align-items-start">
                                <div class="num-badge">3</div>
                                <div>
                                    <h6 class="fw-bold fs-7">Expand Integration Library</h6>
                                    <p class="mb-0  fs-8">
                                        Add CRM and analytics integrations to meet enterprise customer needs.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Button -->
                        <a href="#" class="btn orangeBtn w-100 justify-content-center">
                            View All
                        </a>

                    </div>
                </div>
            </div>
        </div>

    </div>
