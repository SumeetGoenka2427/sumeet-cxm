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
                        <div class="icon-box bg-soft-green">
                            <img src="{{ asset('dashboard-img/total-responce.svg') }}" alt="" width="20">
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
                            <img src="{{ asset('dashboard-img/responce-rate.svg') }}" alt="" width="20">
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
                        <div class="icon-box bg-soft-purple">
                            <img src="{{ asset('dashboard-img/nps.svg') }}" alt="" width="25">
                        </div>
                    </div>
                </div>

            </div>

            <!-- HERO + INSIGHTS -->
            <div class="row g-3">

                <div class="col-lg-8">

                    <div class="hero h-100">

                        <span class="badge  text-dark mb-3 px-3 py-2">
                            ⚡ AI-Powered Builder
                        </span>

                        <h3>Create a new survey in seconds</h3>

                        <p class="opacity-75">
                            Describe your goal, and our AI will generate the perfect questions and logic for
                            you.
                        </p>

                        <a href="{{ route('survey-ai') }}"
                            class="btn btn-light me-2 fs-7 text-dark text-decoration-none">
                            <i class="bi bi-magic"></i> Generate with AI
                        </a>

                        <button class="btn btn-outline-dark fs-7" wire:click="openTemplateModal">
                            + Start from Scratch
                        </button>
                        @if ($showTemplateModal)
                            <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,.5);">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Create Survey</h5>
                                            <button type="button" class="btn-close"
                                                wire:click="closeTemplateModal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="mb-3">
                                                <label class="form-label">Survey Name</label>
                                                <input type="text" class="form-control"
                                                    placeholder="Enter survey name" wire:model="surveyName">
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-secondary"
                                                wire:click="closeTemplateModal">Cancel</button>
                                            <button class="btn orangebtn" wire:click="saveSurvey">Create Survey</button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>

                </div>

                <div class="col-lg-4">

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
                {{-- <div>
                    <button type="button"><i class="bi bi-funnel me-3 text-muted"></i></button>
                    <button type="button"> <i class="bi bi-grid text-muted"></i></button>
                </div> --}}

            </div>

            <div class="row g-3">
                @foreach ($surveys as $data)
                    <div class="col-md-4">
                        <div class="cardBox h-100">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex align-items-center gap-2">

                                    <span
                                        class="fw-medium {{ $data->is_published ? 'badge-resolved' : 'badge-secondary' }}">
                                        {{ $data->is_published ? 'Active' : 'Draft' }}
                                    </span>

                                    <div class="form-switch m-0 p-0">
                                        <input class="form-check-input fs-5 m-0" type="checkbox"
                                            wire:key="surveys.{{ $loop->index }}.is_published"
                                            wire:change="published({{ $data->id }})"
                                            {{ $data->is_published ? 'checked' : '' }}>

                                    </div>

                                </div>

                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu" data-popper-placement="top-start">
                                        <li> <a href="{{ route('create-survey', ['surveyId' => base64_encode($data->id)]) }}"
                                                class="">
                                                Survey Edit
                                            </a>
                                        </li>
                                        @if ($data->is_published == 1)
                                            <li>
                                                <a class=""
                                                    href="{{ route('survey-qr-code', ['surveyId' => base64_encode($data->id)]) }}">
                                                    QR Code
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>

                            <h6 class="mt-3 fw-semibold fs-7">
                                {{ $data->name }}
                            </h6>
                            {{-- 
                            <p class="text-muted small mb-3">
                                Quarterly feedback survey sent to all enterprise customers regarding...
                            </p> --}}

                            <div class="d-flex justify-content-between text-muted small">

                                <div>
                                    <i class="bi bi-chat-left-text"></i>
                                    1,240 responses
                                </div>

                                <div>
                                    <i class="bi bi-clock"></i>
                                    {{ $data->created_at->diffForHumans() }}
                                </div>


                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

        </div>
    </div>
