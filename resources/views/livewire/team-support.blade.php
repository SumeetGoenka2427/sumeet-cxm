<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Team Identity</h5>
            <div class="row surveyForm">
                <div class="col-md-6">
                    <label class="form-label">Team Name</label>
                    <input type="text" class="form-control " placeholder="Team Name">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Survey</label>
                    <select
                        class="form-select">
                        <option value="">Select Survey</option>
                        <option>Customer Satisfaction Survey</option>
                        <option>Product Feedback Survey</option>
                        <option>Support Experience Survey</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select class="form-select">
                        <option>Technical Support</option>
                        <option>Billing</option>
                    </select>
                </div>

                <div class="col-md-6 d-flex align-items-center gap-2 pt-3">
                    <label class="form-label mb-0">Status</label>
                    <div class="form-check form-switch d-flex align-items-center gap-2 ps-0 mb-0">
                        <input class="form-check-input d-none" type="checkbox" id="flipCheck0">
                        <label for="flipCheck0" class="toggleSwitch"></label>
                        <span class="text-success fs-7 fw-semibold">Active</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                <h5 class="fs-6 mb-0">Member Configuration</h5>
                <ul class="nav nav-tabs memberTabs">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#userTab"
                            type="button">User</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#hierarchyTab"
                            type="button">Hierarchy</button>
                    </li>
                </ul>
            </div>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="userTab">
                    <ul class="memberList my-md-4">
                        <li>
                            <div class="memberBox">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="">
                                <span>Alex Thompson</span>
                                <div class="remove">×</div>
                            </div>
                        </li>
                        <li>
                            <div class="memberBox">
                                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
                                <span>Sarah Mitchell</span>
                                <div class="remove">×</div>
                            </div>
                        </li>
                        <li>
                            <div class="memberBox">
                                <img src="https://randomuser.me/api/portraits/men/76.jpg" alt="">
                                <span>Marcus Chen</span>
                                <div class="remove">×</div>
                            </div>
                        </li>
                        <li>

                            <button type="button" class="add-member">
                                + Add Member
                            </button>
                        </li>
                    </ul>

                </div>
                <div class="tab-pane fade" id="hierarchyTab">
                    <div class="surveyForm">
                        <select class="form-select">
                            <option value="">Select Hierarchy Level</option>
                            <option>Level 1 - Support Agents</option>
                            <option>Level 2 - Team Leads</option>
                            <option>Level 3 - Managers</option>
                        </select>
                    </div>
                    <div class="autoMembersCard mt-4">
                        <div class="d-flex align-items-center gap-2 mb-3 justify-content-between">
                            <h6 class="mb-0 fs-7">Auto-derived Members</h6>
                            <span class="system-tag mute fs-8">System Generated</span>
                        </div>

                        <div class="autoMemberBox">
                            <div class="automember-left">
                                <img class="avatar" src="https://randomuser.me/api/portraits/men/45.jpg" alt="">
                                <div>
                                    <div class="memberName">David Rodriguez</div>
                                    <div class="memberRole">Level 2 - Team Lead</div>
                                </div>
                            </div>
                            <div class="lockDiv"><i class="fas fa-lock"></i></div>
                        </div>

                        <div class="autoMemberBox">
                            <div class="automember-left">
                                <img class="avatar" src="https://randomuser.me/api/portraits/women/65.jpg"
                                    alt="">
                                <div>
                                    <div class="memberName">Emma Watson</div>
                                    <div class="memberRole">Level 2 - Team Lead</div>
                                </div>
                            </div>
                            <div class="lockDiv"><i class="fas fa-lock"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Moderator Configuration</h5>
            <div class="row surveyForm">
                <div class="col-md-6">
                    <label class="form-label">Moderator Hierarchy</label>
                    <select class="form-select">
                        <option value="">Select Hierarchy Level</option>
                        <option>Level 3 - Senior Manager</option>
                        <option>Level 4 - Director</option>
                        <option>Level 5 - VP of Support</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <div class="userCard">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar">JD</div>

                            <div>
                                <span class="text-black d-block fw-medium">John Director</span>
                                <div class="subtitle fs-8">Auto-assigned moderator</div>
                            </div>
                        </div>

                        <div class="shieldDiv"><i class="fas fa-shield-alt"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Escalation Matrix</h5>

            <div class="escalation-card ">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="step-circle">1</div>
                        <h5 class="mb-0 fw-semibold fs-6">Level 1 Escalation</h5>
                    </div>
                    <span class="badge-resolved">Active</span>
                </div>
                <div class="row surveyForm">
                    <div class="col-md-6">
                        <label class="form-label">TAT (Turnaround Time)</label>
                        <div class="position-relative">
                            <input type="text" class="form-control timeInput" value="24">
                            <span class="inputGroupText">Hours</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Escalate To</label>
                        <select class="form-select">
                            <option selected>Team Lead</option>
                            <option>Manager</option>
                            <option>Admin</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Template</label>
                        <select class="form-select">
                            <option selected>Escalation Notice Template</option>
                            <option>Reminder Template</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">CC Recipients</label>
                        <div class="form-control h-auto recipientsInput d-flex align-items-center gap-2">
                            <span class="cc-chip">
                                manager@company.com
                                <span style="cursor:pointer;">✕</span>
                            </span>
                            <input type="text" class="mb-0" placeholder="Add CC">
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Email Subject</label>
                        <input type="text" class="form-control" value="Support Ticket Escalation - Level 1">
                    </div>
                </div>
            </div>
            <div class="escalation-card surveyForm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="step-circle">2</div>
                        <h5 class="mb-0 fw-semibold fs-6">Level 2 Escalation</h5>
                    </div>
                    <span class="badge-resolved">Active</span>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">TAT (Turnaround Time)</label>
                        <div class="position-relative">
                            <input type="text" class="form-control timeInput" value="24">
                            <span class="inputGroupText">Hours</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Escalate To</label>
                        <select class="form-select">
                            <option selected>Team Lead</option>
                            <option>Manager</option>
                            <option>Admin</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Template</label>
                        <select class="form-select">
                            <option selected>Escalation Notice Template</option>
                            <option>Reminder Template</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">CC Recipients</label>
                        <div class="form-control h-auto recipientsInput d-flex align-items-center gap-2">
                            <span class="cc-chip">
                                manager@company.com
                                <span style="cursor:pointer;">✕</span>
                            </span>
                            <input type="text" class="mb-0" placeholder="Add CC">
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Email Subject</label>
                        <input type="text" class="form-control" value="Support Ticket Escalation - Level 1">
                    </div>
                </div>
            </div>
            <button class="mt-4 addEscalationBtn">+ Add Escalation Level</button>
        </div>
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Escalation Levels Summary</h5>
            <div class="table-responsive ">
                <table class="table tableDivBox">
                    <thead>
                        <tr>
                            <th>Level</th>
                            <th>TAT</th>
                            <th>Escalate To</th>
                            <th>Template</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Level 1</td>
                            <td>24 Hours</td>
                            <td>Team Lead</td>
                            <td>Escalation Notice</td>
                            <td><span class="badge-resolved">Active</span></td>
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
                            <td>Level 2</td>
                            <td>24 Hours</td>
                            <td>Team Lead</td>
                            <td>Escalation Notice</td>
                            <td><span class="badge-resolved">Active</span></td>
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
</div>
