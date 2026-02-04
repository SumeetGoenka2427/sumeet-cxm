<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        <div class="row px-md-2">
            <div class="col-md-8 px-md-2">
                <div class="cardBox mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fs-6 mb-0">Ticket Overview</h5>
                        <div class="d-flex align-items-center gap-2 ticketBtn">
                            <input type="file" id="attachFile" class="d-none">
                            <label for="attachFile" class="btn btn-outline-secondary"><i class="fas fa-paperclip"></i>
                                Attach Files</label>
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal"
                                data-bs-target="#assignModalBox"><i class="fas fa-user-plus"></i>
                                Assign ⌘A</button>
                            <button type="button" class="btn btn-outline-danger"><i class="fas fa-times-circle"></i>
                                Close Ticket</button>
                        </div>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="label-small mb-1">ASSIGNED TO</div>
                            <div class="d-flex align-items-center gap-2 select-box">
                                <div class="agent-avatar">
                                    {{ strtoupper(substr(trim($vocTracker->assigned_to ?? 'U'), 0, 1)) }}
                                </div>
                                <strong>{{ $vocTracker->assigned_to ?? 'Unassigned' }}</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="label-small mb-1">STATUS</div>
                            <div
                                class="d-flex align-items-center justify-content-center select-box badge-progress gap-2">
                                ● <strong>{{ $vocTracker->action_status ?? '-' }}</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="label-small mb-1">SURVEY TYPE</div>
                            <div
                                class="d-flex align-items-center justify-content-center select-box badge-soft-primary gap-2">
                                <strong>NPS</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="label-small mb-2">CATEGORY</div>
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="badge badge-soft-primary px-3 py-2 rounded-pill">{{ $vocTracker->category ?? 'Uncategorized' }}</span>
                                {{-- <span class="badge badge-soft-purple px-3 py-2 rounded-pill">Billing</span> --}}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="label-small mb-1">LINE OF BUSINESS</div>
                            <div class="d-flex align-items-center justify-content-center select-box gap-2">
                                🏢 <strong>Enterprise Sales</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="label-small mb-1">PRIORITY</div>
                            <div class="badge-urgent d-flex align-items-center justify-content-center select-box gap-2">
                                ❗ <strong>High</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="cardBox mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="fs-6 mb-0">Conversations</h5>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#replyModalBox"
                            class="btn orangeBtn py-2"><i class="fas fa-reply"></i> Reply</button>
                    </div>
                    <div class="chat-wrapper">
                        <div class="chat-item">
                            <div class="avatarImage user">S</div>
                            <div class="bubbleBox user">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div>
                                        <strong class="fw-semibold text-black">Sarah Mitchell</strong>
                                        <span class="tagDiv customer ms-2">CUSTOMER</span>
                                    </div>
                                    <div class="timeDiv">2 hours ago</div>
                                </div>
                                <p class="mb-0">
                                    I've been experiencing issues with the billing system. My last three invoices show
                                    incorrect amounts, and I need this resolved urgently before the end of the quarter.
                                </p>
                            </div>
                        </div>
                        <div class="chat-item">
                            <div class="avatarImage system"><i class="fa-solid fa-robot"></i></div>
                            <div class="bubbleBox">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div>
                                        <strong class="fw-semibold text-black">System</strong>
                                        <span class="tagDiv system ms-2">AUTOMATED</span>
                                    </div>
                                    <div class="timeDiv">30 minutes ago</div>
                                </div>
                                <p class="mb-0 fst-italic">
                                    System assigned ticket to Sam Anderson

                                </p>
                            </div>
                        </div>
                        <div class="chat-item">
                            <div class="avatarImage agent">A</div>
                            <div class="bubbleBox agent">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div>
                                        <strong class="fw-semibold text-black">Alex Thompson</strong>
                                        <span class="tagDiv agent ms-2">AGENT</span>
                                    </div>
                                    <div class="timeDiv">1 hour ago</div>
                                </div>
                                <p class="mb-0">
                                    Thank you for reaching out, Sarah. I've reviewed your account and I can see the
                                    discrepancies you mentioned. I'm escalating this to our billing team right away. You
                                    should
                                    receive a corrected invoice within 24 hours.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-4 px-md-2">
                <div class="cardBox mb-3">
                    <h5 class="fs-6 mb-3">Customer Id</h5>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class=""><img class="agent-avatar rounded-pill"
                                src="{{ asset('dashboard-img/profile.png') }}" alt=""></div>
                        <div class="fs-7 fw-semibold text-black">#223345</div>
                    </div>
                    <div class="infoParent">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="iconBox">✉️</div>
                            <a href="mailto:sarah.mitchell@company.com" class="emailTxt">sarah.mitchell@company.com</a>
                        </div>
                    </div>
                </div>
                <div class="cardBox mb-3">
                    <h5 class="fs-6 mb-3">Agent Details</h5>

                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class=""><img class="agent-avatar rounded-pill"
                                src="{{ asset('dashboard-img/profile.png') }}" alt=""></div>
                        <div>
                            <div class="fs-7 fw-semibold text-black">Alex Thompson</div>
                            <div class="fs-8">Senior Support Agent</div>
                        </div>
                    </div>

                    <div class="infoParent">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="iconBox">✉️</div>
                            <a href="mailto:alex.t@support.com" class="emailTxt">alex.t@support.com</a>
                        </div>
                    </div>
                </div>
                <div class="cardBox mb-3">
                    <h5 class="fs-6 mb-3">Ticket Metadata</h5>

                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2 fs-8">
                        <div class="label">Created</div>
                        <div class="value text-black">Jan 15, 2024 09:23 AM</div>
                    </div>


                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2 fs-8">
                        <div class="label">Last Updated</div>
                        <div class="value text-black">2 hours ago</div>
                    </div>


                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2 fs-8">
                        <div class="label">SLA Deadline</div>
                        <div class="text-orange warning text-black">22 hours remaining</div>
                    </div>


                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2 fs-8">
                        <div class="label">Resolution Time</div>
                        <div class="value text-black">Pending</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade viewModalBox replyModalBox" id="replyModalBox">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="mail-icon">✉️</div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="senderName fs-6">Sarah Mitchell</span>
                                </div>
                                <div class="emailDiv ms-0">To: alex.t@support.com
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <!-- Initial Message -->
                    <div class="mb-4 surveyForm">
                        <label class="form-label"> MESSAGE</label>
                        <textarea class="form-control fs-7" rows="5" readonly>I've been experiencing issues with the billing system. My last three invoices show</textarea>
                        <button type="button" class="btn orangeBtn mt-3"><i class="fas fa-paper-plane"></i> Send
                            Reply</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade viewModalBox assignModalBox" id="assignModalBox">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fs-5 mb-0">Ticket Assign</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <!-- Initial Message -->
                    <ul class="cstmCheckbox assignList">
                        <li class="mb-2">
                            <input type="checkbox" id="agent1" name="agent1">
                            <label for="agent1">Sarah Mitchell</label>
                        </li>
                        <li class="mb-2">
                            <input type="checkbox" id="agent2" name="agent1">
                            <label for="agent2">Alex Thompson</label>
                        </li>
                        <li class="mb-2">
                            <input type="checkbox" id="agent3" name="agent1">
                            <label for="agent3">Sarah Mitchell</label>
                        </li>
                        <li class="mb-2">
                            <input type="checkbox" id="agent4" name="agent1">
                            <label for="agent4">Alex Thompson</label>
                        </li>
                        <li class="mb-2">
                            <input type="checkbox" id="agent1" name="agent1">
                            <label for="agent1">Sarah Mitchell</label>
                        </li>
                        <li class="mb-2">
                            <input type="checkbox" id="agent2" name="agent1">
                            <label for="agent2">Alex Thompson</label>
                        </li>
                        <li class="mb-2">
                            <input type="checkbox" id="agent3" name="agent1">
                            <label for="agent3">Sarah Mitchell</label>
                        </li>
                        <li class="mb-2">
                            <input type="checkbox" id="agent4" name="agent1">
                            <label for="agent4">Alex Thompson</label>
                        </li>
                    </ul>
                    <hr>
                    <button type="button" class="btn orangeBtn">Assign</button>
                </div>
            </div>
        </div>
    </div>
</div>
