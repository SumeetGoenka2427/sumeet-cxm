<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Workflow Context</h5>
            <div class="surveyForm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Current Situation</label>
                        <select class="form-select">
                            <option>Select survey type...</option>
                            <option>CSAT - Customer Satisfaction</option>
                            <option>NPS - Net Promoter Score</option>
                            <option>CES - Customer Effort Score</option>
                            <option>Post-Purchase Survey</option>
                        </select>

                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="" class="form-label">Category</label>
                        <select class="form-select">
                            <option>Select category...</option>
                            <option>Billing &amp; Payments</option>
                            <option>Technical Support</option>
                            <option>Product Features</option>
                            <option>Account Management</option>
                            <option>General Inquiry</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Ticket Creation Rule</h5>

            <ul class="customRadioGroup actionRadioGroup">
                <li class="mb-3 rounded-3 p-3 border">
                    <input type="radio" id="ticketCreation1" name="ticketCreation" class="d-none">
                    <label class="pt-0 fw-normal text-black" for="ticketCreation1">Priority Based <span
                            class="d-block fs-8 text-muted">Create tickets based on feedback priority level
                        </span> </label>
                    <div id="priorityData" style="display:none;">
                        <ul class="priority-box mt-4">
                            <li class="form-check mb-3">
                                <input class="d-none" id="priorityRadio1" type="radio" name="priority">
                                <label for="priorityRadio1">
                                    <span class="badge-urgent">High Priority</span>
                                    Critical issues requiring immediate attention
                                </label>
                            </li>

                            <li class="form-check mb-3">
                                <input class="d-none" id="priorityRadio2" type="radio" name="priority">
                                <label for="priorityRadio2">
                                    <span class="badge-progress">Medium Priority</span>
                                    Important issues needing timely resolution
                                </label>
                            </li>

                            <li class="form-check">
                                <input class="d-none" id="priorityRadio3" type="radio" name="priority">
                                <label for="priorityRadio3">
                                    <span class="badge-resolved">Low Priority</span>
                                    General feedback and minor issues
                                </label>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="mb-3 rounded-3 p-3 border">
                    <input type="radio" id="ticketCreation2" name="ticketCreation" class="d-none">
                    <label class="pt-0 fw-normal text-black" for="ticketCreation2">Incident Count Based <span
                            class="d-block fs-8 text-muted">Create tickets when incident count reaches threshold
                        </span></label>

                    <div style="display:none;" id="incidentCount">
                        <div class="mt-4 d-flex align-items-center gap-2 incidentCount">
                            <strong class="fs-8 fw-medium text-black">Threshold Count:</strong>
                            <input type="number" class="form-control" value="3">
                            <span class="fs-8 text-muted">incidents within the same category</span>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Incident Grouping</h5>
            <ul class="cstmCheckbox ">
                <li class="mb-2">
                    <input type="checkbox" id="grouping1" name="grouping1">
                    <label for="grouping1">Group by grouping ID <span class="d-block fs-8 text-muted">Incidents handled
                            by the same
                            agent will be
                            grouped together
                        </span> </label>
                </li>
                <li class="mb-2">
                    <input type="checkbox" id="grouping2" name="grouping1">
                    <label for="grouping2">Group by Customer ID <span class="d-block fs-8 text-muted">Multiple incidents
                            from the same customer will be consolidated
                        </span></label>
                </li>
                <li class="mb-2">
                    <input type="checkbox" id="grouping3" name="grouping1">
                    <label for="grouping3">Group by Time Window <span class="d-block fs-8 text-muted">Incidents
                            occurring within 24 hours will be grouped
                        </span></label>
                </li>

            </ul>
        </div>
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Action Decision</h5>
            <ul class="customRadioGroup actionRadioGroup">
                <li class="mb-3 rounded-3 p-3 border">
                    <input type="radio" id="actionRadio1" name="actionRadio" class="d-none" checked>
                    <label class="pt-0 fw-normal text-black" for="actionRadio1">Send a Reply Only <span
                            class="d-block fs-8 text-muted">Automatically respond to customer without creating a support
                            ticket
                        </span> </label>
                </li>
                <li class="mb-3 rounded-3 p-3 border">
                    <input type="radio" id="actionRadio2" name="actionRadio" class="d-none">
                    <label class="pt-0 fw-normal text-black" for="actionRadio2">Create Ticket & Notify <span
                            class="d-block fs-8 text-muted">Create a support ticket and send notifications to team and
                            customer
                        </span></label>
                </li>
            </ul>
        </div>

        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Notifications Configuration</h5>
            <div id="replyOnly" style="display: block">
                <div class="info-box p-3 d-flex align-items-start gap-2 mb-4">
                    <i class="bi bi-info-circle-fill fs-6"></i>
                    <div>
                        <strong class="fw-semibold">Reply Only Mode:</strong>
                        Customer will receive an automated response using the mapped reply template.
                        No support team notifications will be sent.
                    </div>
                </div>

                <!-- Notification Card -->
                <div class="notify-card p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-envelope fs-6"></i>
                            <h6 class="mb-0 fw-semibold fs-7">Notification to Customer</h6>
                        </div>

                        <!-- Toggle -->
                        <div class="form-check form-switch">
                            <input class="form-check-input d-none" type="checkbox" id="flipCheck0">
                            <label for="flipCheck0" class="toggleSwitch"></label>
                        </div>
                    </div>

                    <!-- Send Auto Reply -->
                    <div class="cstmCheckbox mb-3">
                        <input class="d-none" id="sendauto" type="checkbox">
                        <label for="sendauto" class="form-check-label fw-medium">
                            Send Auto Reply
                        </label>
                    </div>

                    <!-- Template Info -->
                    <div class="template-box d-flex align-items-center gap-2 fs-8">
                        <i class="bi bi-link-45deg"></i>
                        Uses mapped reply template from
                        <strong>Template Library</strong>
                    </div>
                </div>
            </div>
            <div id="ticketNotify" style="display: none">

                <div class="notify-card p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-2 text-black">
                            <i class="fas fa-users"></i>
                            <h6 class="mb-0 fw-semibold fs-7 text-black">Notification to Support Team</h6>
                        </div>

                        <!-- Toggle -->
                        <div class="form-check form-switch">
                            <input class="form-check-input d-none" type="checkbox" id="supportteamcheck1">
                            <label for="supportteamcheck1" class="toggleSwitch"></label>
                        </div>
                    </div>

                    <!-- Send Auto Reply -->
                    <ul class="cstmCheckbox">
                        <li class="mb-3">
                            <input class="d-none" id="supportteam1" type="checkbox">
                            <label for="supportteam1" class="form-check-label fw-medium">
                                On Ticket Initiation
                            </label>
                        </li>
                        <li class="mb-3">
                            <input class="d-none" id="supportteam2" type="checkbox">
                            <label for="supportteam2" class="form-check-label fw-medium">
                                On Ticket Closure
                            </label>
                        </li>
                    </ul>
                </div>
                <div class="notify-card p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-2 text-black">
                            <i class="fas fa-user"></i>
                            <h6 class="mb-0 fw-semibold fs-7 text-black">Notification to Customer</h6>
                        </div>

                        <!-- Toggle -->
                        <div class="form-check form-switch">
                            <input class="form-check-input d-none" type="checkbox" id="notificationCheck">
                            <label for="notificationCheck" class="toggleSwitch"></label>
                        </div>
                    </div>

                    <!-- Send Auto Reply -->
                    <ul class="cstmCheckbox">
                        <li class="mb-3">
                            <input class="d-none" id="notificationCus1" type="checkbox">
                            <label for="notificationCus1" class="form-check-label fw-medium">
                                On Ticket Initiation
                            </label>
                        </li>
                        <li class="mb-3">
                            <input class="d-none" id="notificationCus2" type="checkbox">
                            <label for="notificationCus2" class="form-check-label fw-medium">
                                On Ticket Closure
                            </label>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Existing Workflow Rules</h5>
            <div class="table-responsive align-middle tableDivBox">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Survey</th>
                            <th>Category</th>
                            <th>Rule Type</th>
                            <th>Reply Only</th>
                            <th>Priority</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>CSAT</td>
                            <td>Billing & Payments</td>
                            <td>Priority Based</td>
                            <td><span class="badge-resolved">Yes</span></td>
                            <td><span class="badge-progress">Medium</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="" class="">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </a>
                                        </li>
                                        <li><a href="" class="">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>NPS</td>
                            <td>Technical Support</td>
                            <td>Incident Count</td>
                            <td><span class="badge-urgent">No</span></td>
                            <td><span class="badge-urgent">High</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="" class="">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </a>
                                        </li>
                                        <li><a href="" class="">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>CES</td>
                            <td>Product Features</td>
                            <td>Priority Based</td>
                            <td><span class="badge-urgent">No</span></td>
                            <td><span class="badge-resolved">Low</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="" class="">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </a>
                                        </li>
                                        <li><a href="" class="">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>CSAT</td>
                            <td>Account Management</td>
                            <td>Priority Based</td>
                            <td><span class="badge-resolved">Yes</span></td>
                            <td><span class="badge-resolved">Low</span></td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="" class="">
                                                <i class="far fa-edit me-1"></i> Edit
                                            </a>
                                        </li>
                                        <li><a href="" class="">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('input[name="ticketCreation"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('priorityData').style.display = 'none';
                document.getElementById('incidentCount').style.display = 'none';

                if (this.id === 'ticketCreation1') {
                    document.getElementById('priorityData').style.display = 'block';
                }

                if (this.id === 'ticketCreation2') {
                    document.getElementById('incidentCount').style.display = 'flex';
                }
            });
        });


        document.querySelectorAll('input[name="actionRadio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('replyOnly').style.display = 'none';
                document.getElementById('ticketNotify').style.display = 'none';

                if (this.id === 'actionRadio1') {
                    document.getElementById('replyOnly').style.display = 'block';
                }

                if (this.id === 'actionRadio2') {
                    document.getElementById('ticketNotify').style.display = 'block';
                }
            });
        });
    </script>
</div>
