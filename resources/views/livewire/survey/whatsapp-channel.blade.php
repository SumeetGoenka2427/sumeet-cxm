<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')
        <div class="d-sm-flex align-items-center justify-content-between gap-2">
            <div class=" mb-3">
                <h2 class="fs-5 mb-0">WhatsApp Configuration</h2>
                <p class="mb-0 fs-8">Configure your WhatsApp Business API settings, manage templates, and control
                    delivery behavior.</p>
            </div>
            <div class="d-flex align-items-center gap-2 mb-3">
                <a href="" class="btn btn-secondary p-2 text-nowrap min-w-fit">Business Manager</a>
                <a href="" class="btn orangeBtn p-2 text-nowrap min-w-fit"><i class="bi bi-send me-1"></i> Test
                    Send</a>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="fs-6 fw-semibold text-capitalize mb-0">Business Profile Status</h5>
                    <small class="text-muted">Verified WhatsApp Business Account connection.</small>
                </div>
                <span class="badge-resolved min-w-fit"><i class="bi bi-circle-fill me-1"
                        style="font-size: 7px;display:inline-block;vertical-align: middle"></i> Active Connection</span>
            </div>
            <div class="surveyForm">
                <div class="row px-md-1">
                    <div class="col-md-4 px-md-2 mb-3">
                        <label class="form-label">Display Name</label>
                        <div class="position-relative">
                            <input class="form-control pe-5" value="SurveyFlow Global Services">
                            <button class="copyBtn"><i class="bi bi-copy text-body-tertiary"></i></button>
                        </div>
                    </div>
                    <div class="col-md-4 px-md-2 mb-3">
                        <label class="form-label">Phone Number</label>
                        <div class="position-relative">
                            <input class="form-control pe-5" value="+1 (555) 012 3456">
                            <button class="copyBtn"><i class="bi bi-copy text-body-tertiary"></i></button>
                        </div>
                    </div>
                    <div class="col-md-4 px-md-2 mb-3">
                        <label class="form-label">WABA ID</label>
                        <div class="position-relative">
                            <input class="form-control pe-5" value="294857736452109">
                            <button class="copyBtn"><i class="bi bi-copy text-body-tertiary"></i></button>
                        </div>
                    </div>
                    <div class="col-md-4 px-md-2 mb-3">
                        <label class="form-label">Phone Number ID</label>
                        <div class="position-relative">
                            <input class="form-control pe-5" value="1059823746215">
                            <button class="copyBtn"><i class="bi bi-copy text-body-tertiary"></i></button>
                        </div>
                    </div>
                    <div class="col-md-4 px-md-2 mb-3">
                        <label class="form-label">Business Account ID</label>
                        <div class="position-relative">
                            <input class="form-control pe-5" value="32984756321987">
                            <button class="copyBtn"><i class="bi bi-copy text-body-tertiary"></i></button>
                        </div>
                    </div>
                    <div class="col-md-4 px-md-2 mb-3">
                        <label class="form-label">Provider Access Token</label>
                        <div class="position-relative">
                            <input type="password" class="form-control pe-5" value="****************">
                            <div class="d-flex align-items-center copyBtn gap-2">
                                <button class=""><i class="bi bi-eye text-body-tertiary"></i></button>
                                <button class=""><i class="bi bi-copy text-body-tertiary"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="mb-3 d-flex align-items-center justify-content-between">
                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Message Templates</h5>
                <button type="button" class="btn btn-sm btn-link text-muted text-decoration-none p-0">
                    <i class="bi bi-arrow-repeat"></i> Sync Templates
                </button>
            </div>
            <div class="table-responsive tableDiv2">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Template Name</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Last Used</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-black">survey_invitation_v1</td>
                            <td>Marketing</td>
                            <td><span class="badge-resolved">Approved</span></td>
                            <td>2024-05-20</td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <button type="button" class="dropdown-item">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-black">follow_up_standard</td>
                            <td>Utility</td>
                            <td><span class="badge-resolved">Approved</span></td>
                            <td>2024-05-18</td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <button type="button" class="dropdown-item">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-black">nps_feedback_int1</td>
                            <td>Marketing</td>
                            <td><span class="badge-progress">Pending</span></td>
                            <td>-</td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <button type="button" class="dropdown-item">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-black">support_resolution_survey</td>
                            <td>Utility</td>
                            <td><span class="badge-urgent">Rejected</span></td>
                            <td>-</td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <button type="button" class="dropdown-item">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="cardBox mb-3">

            <div class="mb-3">
                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Delivery Strategy</h5>
                <small class="text-muted">
                    Manage how and when messages are sent to ensure compliance and high deliverability.
                </small>
            </div>


            <!-- Validity Period -->

            <div class="settingRow">

                <div>
                    <div class="settingTitle">Validity Period</div>
                    <div class="settingDesc">
                        Length of time the carrier will attempt to deliver the message.
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">

                    <span class="text-black">24 Hours</span>

                    <div>
                        <input class="form-check-input d-none" type="checkbox" id="flipCheck0">
                        <label for="flipCheck0" class="toggleSwitch"></label>
                    </div>

                </div>

            </div>


            <!-- Quiet Hours -->

            <div class="settingRow">

                <div>
                    <div class="settingTitle">Quiet Hours Protection</div>
                    <div class="settingDesc">
                        Pause sending between 10 PM and 8 AM in recipient's timezone.
                    </div>
                </div>

                <div>
                    <input class="form-check-input d-none" type="checkbox" id="flipCheck1">
                    <label for="flipCheck1" class="toggleSwitch"></label>
                </div>

            </div>


            <!-- Send Throttling -->

            <div class="mb-4">

                <div class="d-flex justify-content-between mb-1">
                    <div class="settingTitle">Send Throttling</div>
                    <div class="sliderValue">
                        50 messages / sec
                    </div>
                </div>
                <input type="range" class="form-range" min="1" max="100" value="50">
                <div class="settingDesc">
                    Limit sending speed to comply with carrier rate limits and prevent spam filtering.
                </div>
            </div>


            <!-- Retry Attempts -->

            <div class="settingRow">

                <div>
                    <div class="settingTitle">Retry Attempts</div>
                    <div class="settingDesc">
                        Number of retries if delivery fails initially.
                    </div>
                </div>

                <input type="number" class="form-control" value="3" style="width:120px;">

            </div>

        </div>


        <!-- Footer -->

        <div class="cardBox mb-3 d-flex align-items-center justify-content-between">
            <div class="text-muted">
                <i class="bi bi-clock"></i> Last saved: Today at 2:45 PM
            </div>

            <div>
                <button class="btn btn-outline-secondary fs-8 me-2 py-2 rounded-2">
                    Discard Changes
                </button>
                <button class="btn orangeBtn fs-8 py-2 rounded-2">
                    Save Configuration
                </button>
            </div>

        </div>
    </div>
</div>
