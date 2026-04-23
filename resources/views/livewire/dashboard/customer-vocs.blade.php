<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <h2 class="fs-5 mb-1">VOC Deep Dive</h2>
            <div class="col-md-auto ms-auto d-flex gap-2 align-items-center">
                <button class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <button class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-calendar"></i> Date Range
                </button>
            </div>
        </div>

        <div class="row px-md-1">
            <div class="col-md-4 px-md-2">
                <div class="cardBox mb-3 themeCardSticy">
                    <div class="thm-title">THEMES & SUB-THEMES</div>
                    <div class="accordion thm-accordion" id="themeAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#pq">
                                    Product Quality <span class="thm-count">42</span>
                                </button>
                            </h2>
                            <div id="pq" class="accordion-collapse collapse show"
                                data-bs-parent="#themeAccordion">
                                <div class="accordion-body p-0">
                                    <div class="thm-list">
                                        <div class="thm-item active">
                                            Durability <span class="thm-num">18</span>
                                        </div>
                                        <div class="thm-item">
                                            Packaging <span class="thm-num">12</span>
                                        </div>
                                        <div class="thm-item">
                                            Materials <span class="thm-num">12</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- User Interface -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                    data-bs-target="#ui">
                                    User Interface <span class="thm-count">28</span>
                                </button>
                            </h2>
                            <div id="ui" class="accordion-collapse collapse" data-bs-parent="#themeAccordion">
                                <div class="accordion-body p-0">
                                    <div class="thm-list">
                                        <div class="thm-item">Navigation <span class="thm-num">10</span></div>
                                        <div class="thm-item">Design <span class="thm-num">9</span></div>
                                        <div class="thm-item">Speed <span class="thm-num">9</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Support -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                    data-bs-target="#cs">
                                    Customer Support <span class="thm-count">15</span>
                                </button>
                            </h2>
                            <div id="cs" class="accordion-collapse collapse" data-bs-parent="#themeAccordion">
                                <div class="accordion-body p-0">
                                    <div class="thm-list">
                                        <div class="thm-item">Response Time <span class="thm-num">6</span></div>
                                        <div class="thm-item">Agent Behavior <span class="thm-num">5</span></div>
                                        <div class="thm-item">Resolution <span class="thm-num">4</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Divider -->
                    <div class="thm-divider"></div>

                    <!-- Saved Filters -->
                    <div class="thm-saved">SAVED SEGMENT FILTERS</div>

                    <div class="thm-saved-item">
                        <i class="bi bi-clock"></i> Recent High Priority
                    </div>

                    <div class="thm-saved-item">
                        <i class="bi bi-chat-left-text"></i> Negative Packaging Feedback
                    </div>

                </div>
            </div>
            <div class="col-md-8 px-md-2">
                <div class="cardBox mb-3">
                    <div class="d-md-flex align-items-center justify-content-between gap-2">
                        <div class="mb-3">
                            <h5 class="fs-6 fw-semibold text-capitalize mb-0">Review Snippets</h5>
                            <small class="text-muted small">
                                Showing 2 items for Durability
                            </small>
                        </div>

                        <div class="d-flex gap-2 rev-filter mb-3">
                            <select class="form-select">
                                <option>Sort: Newest</option>
                            </select>
                            <select class="form-select">
                                <option>Sentiment: All</option>
                            </select>
                        </div>
                    </div>

                    <!-- Card 1 -->
                    <div class="rev-card rev-negative">

                        <div class="rev-top">
                            <div class="rev-user">
                                <img src="https://i.pravatar.cc/40?img=1" class="rev-avatar">
                                <div>
                                    <div class="rev-name">Alex Thompson</div>
                                    <div class="rev-meta">2024-05-12 • Durability</div>
                                </div>
                            </div>

                            <div class="badge-urgent">negative</div>
                        </div>

                        <div class="rev-text">
                            The product feels a bit flimsy compared to the previous version. After only two weeks of
                            use,
                            the hinge started squeaking. I'm worried it won't last more than a few months of daily
                            usage.
                        </div>

                        <div class="rev-tags">
                            <span class="rev-tag">#flimsy</span>
                            <span class="rev-tag">#squeaking</span>
                            <span class="rev-tag">#hinge</span>
                            <span class="rev-tag">#durability</span>
                        </div>

                        <div class="rev-footer">
                            <a href="#" class="rev-action">Select for Action →</a>
                        </div>

                    </div>

                    <!-- Card 2 -->
                    <div class="rev-card rev-neutral">

                        <div class="rev-top">
                            <div class="rev-user">
                                <img src="https://i.pravatar.cc/40?img=2" class="rev-avatar">
                                <div>
                                    <div class="rev-name">Michael Chen</div>
                                    <div class="rev-meta">2024-05-10 • Durability</div>
                                </div>
                            </div>

                            <div class="badge-urgent">negative</div>
                        </div>

                        <div class="rev-text">
                            The screen cracked within three days of normal use. I didn't even drop it!
                            This is unacceptable for a device at this price point. I hope customer service can help.
                        </div>

                        <div class="rev-tags">
                            <span class="rev-tag">#screen cracked</span>
                            <span class="rev-tag">#unacceptable</span>
                            <span class="rev-tag">#price point</span>
                        </div>

                        <div class="rev-footer">
                            <a href="#" class="rev-action">Select for Action →</a>
                        </div>

                    </div>

                    <!-- Load more -->
                    <div class="rev-load">
                        Load more reviews...
                    </div>
                </div>

                <div class="cardBox mb-3">
                    <div class="d-sm-flex align-items-center justify-content-between">
                        <div class="mb-3">
                            <h5 class="fs-6 fw-semibold text-capitalize mb-0">Operational Action</h5>
                            <small class="text-muted small">
                                Addressing VOC from Alex Thompson
                            </small>
                        </div>
                        <div class="tp-toggle d-flex gap-2 align-items-center mb-3">
                            <button type="button" class="active">
                                <i class="bi bi-funnel"></i> Create Task
                            </button>
                            <button type="button">
                                <i class="bi bi-calendar"></i> Send Email
                            </button>
                        </div>
                    </div>
                    <div class="surveyForm">
                        <!-- Assignee -->
                        <div class="mb-3">
                            <label class="form-label">Internal Assignee</label>
                            <input type="text" class="form-control" placeholder="">
                        </div>

                        <!-- Row -->
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Priority</label>
                                <input type="text" class="form-control">
                            </div>

                            <div class="col-6 mb-3">
                                <label class="form-label">Due Date</label>
                                <input type="text" class="form-control" value="2024-05-20">
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-3">
                            <label class="form-label">Instructions / Notes</label>
                            <textarea class="form-control" placeholder="Describe the issue and required resolution..."></textarea>
                        </div>
                        <div class="text-center">
                            <button type="button" class="btn btn-primary mb-2 d-block mx-auto px-5">
                                <i class="bi bi-check-circle me-1"></i> Assign Task
                            </button>
                            <div class="text-muted small">
                                Assignment will link back to VOC #REV-001
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
