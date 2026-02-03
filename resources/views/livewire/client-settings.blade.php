<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')


        <div class="cardBox survey-card-header surveylistFilter mb-3 border-0">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <select class="form-select w-100">
                        <option>All Surveys</option>
                        <option>Customer Satisfaction</option>
                        <option>Product Feedback</option>
                        <option>Support Experience</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3"> <select class="form-select w-100">
                        <option>All Categories</option>
                        <option>Billing</option>
                        <option>Technical Support</option>
                        <option>Feature Request</option>
                        <option>General Inquiry</option>
                    </select></div>
                <div class="col-md-3 mb-3"> <select class="form-select w-100">
                        <option>All Channels</option>
                        <option>Email</option>
                        <option>SMS</option>
                        <option>WhatsApp</option>
                        <option>Live Chat</option>
                    </select></div>
                <div class="col-md-3 mb-3"> <input type="text" placeholder="Select date range"
                        class="form-control w-100 dateInput">
                </div>
                <div class="col-md-3 mb-3"> <input type="text" placeholder="Enter customer name"
                        class="form-control w-100">
                </div>
                <div class="col-md-3 mb-3"> <input type="text" placeholder="Enter agent name"
                        class="form-control w-100 ">
                </div>

                <div class="col-md-6 mb-3 d-flex align-items-center gap-2">
                    <button type="button" class="btn orangeBtn w-100">
                        Apply Filters
                    </button>
                    <button type="button" class="btn btn-secondary  w-100">
                        Reset
                    </button>
                </div>
            </div>
        </div>
        <div class="cardBox ticket-card mb-2">
            <div class="mail-icon">✉️</div>
            <div class="flex-grow-1">
                <div class="d-flex align-items-center">
                    <span class="senderName">Sarah Mitchell</span>
                    <span class="emailDiv">→ support@company.com</span>
                </div>
                <div class="preview-text">
                    Thank you for the quick response regarding my billing inquiry...
                </div>
            </div>
            <div class="d-flex align-items-center">
                <span class="badge-resolved">Resolved</span>
                <span class="msgtime">2 hours ago</span>
            </div>
            <div class="agent-box">
                <div class="text-uppercase text-muted small mb-1">Agent</div>
                <div class="agent-avatar">JD</div>
            </div>
            <button type="button" class="arrow-btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#viewModalBox"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="cardBox ticket-card mb-2">
            <div class="mail-icon">✉️</div>
            <div class="flex-grow-1">
                <div class="d-flex align-items-center">
                    <span class="senderName">Sarah Mitchell</span>
                    <span class="emailDiv">→ support@company.com</span>
                </div>
                <div class="preview-text">
                    Thank you for the quick response regarding my billing inquiry...
                </div>
            </div>
            <div class="d-flex align-items-center">
                <span class="badge-progress">In Progress</span>
                <span class="msgtime">2 hours ago</span>
            </div>
            <div class="agent-box">
                <div class="text-uppercase text-muted small mb-1">Agent</div>
                <div class="agent-avatar">JD</div>
            </div>
            <button type="button" class="arrow-btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#viewModalBox"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="cardBox ticket-card mb-2">
            <div class="mail-icon">✉️</div>
            <div class="flex-grow-1">
                <div class="d-flex align-items-center">
                    <span class="senderName">Sarah Mitchell</span>
                    <span class="emailDiv">→ support@company.com</span>
                </div>
                <div class="preview-text">
                    Thank you for the quick response regarding my billing inquiry...
                </div>
            </div>
            <div class="d-flex align-items-center">
                <span class="badge-urgent">Urgent</span>
                <span class="msgtime">2 hours ago</span>
            </div>
            <div class="agent-box">
                <div class="text-uppercase text-muted small mb-1">Agent</div>
                <div class="agent-avatar">JD</div>
            </div>
            <button type="button" class="arrow-btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#viewModalBox"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade viewModalBox modalDesign" id="viewModalBox">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="mail-icon">✉️</div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="senderName fs-6">Sarah Mitchell</span>
                                    <span class="badge-purple">Read-only </span>
                                </div>
                                <div class="emailDiv ms-0">To: support@company.com &nbsp;&nbsp;•&nbsp;&nbsp; 2 hours ago
                                </div>
                            </div>
                        </div>


                       <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>


                    <!-- Initial Message -->
                    <div class="mb-4">
                        <div class="labelDiv">INITIAL MESSAGE</div>
                        <div class="messageBox">
                            "Thank you for the quick response regarding my billing inquiry. I really appreciate how the
                            support team handled my concern about the subscription renewal. The explanation was clear
                            and
                            the resolution was exactly what I needed."
                        </div>
                    </div>


                    <!-- Agent Response -->
                    <div class="mb-5">
                        <div class="labelDiv">AGENT RESPONSE</div>
                        <div class="messageBox">
                            "We're glad we could help resolve your billing concern promptly. Your subscription has been
                            successfully updated, and you should see the changes reflected in your account within the
                            next
                            24 hours. Please don't hesitate to reach out if you have any other questions."
                        </div>
                    </div>


                    <!-- Bottom Cards -->
                    <div class="row g-2">
                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="labelDiv mb-2">CHANNEL</div>
                                <strong class="mb-0">Email Support</strong>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="labelDiv mb-2">ASSIGNED AGENT</div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="agent-avatar">JD</div>
                                    <strong>John Doe</strong>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="labelDiv mb-2">STATUS</div>
                                <span class="badge-resolved">Resolved</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
