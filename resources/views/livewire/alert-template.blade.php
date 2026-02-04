<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')

        <div class="cardBox d-flex justify-content-between align-items-center surveylistFilter mb-3 border-0">
            <h3 class="fs-6 mb-0">Templates</h3>
            <div class="templatefilters d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-secondary">
                    <i class="fas fa-filter"></i> Filters
                </button>
                <button type="button" class="btn orangeBtn" data-bs-toggle="modal" data-bs-target="#createModalBox">
                    Create Template
                </button>
            </div>
        </div>
        {{-- <div class="row g-3">
          
            <div class="col-md-3 mb-3">
                <div class="statCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="StatIcon purple-icon">⚡</div>
                        <span class="pill pill-live">Live</span>
                    </div>
                    <div class="statValue">18</div>
                    <div class="statLabel">Active Templates</div>
                </div>
            </div>

            
            <div class="col-md-3 mb-3">
                <div class="statCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="StatIcon violet-icon">✈️</div>
                        <span class="pill pill-up">+12%</span>
                    </div>
                    <div class="statValue">2,847</div>
                    <div class="statLabel">Messages Sent Today</div>
                </div>
            </div>


            <div class="col-md-3 mb-3">
                <div class="statCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="StatIcon yellow-icon">🕒</div>
                        <span class="pill pill-avg">Avg</span>
                    </div>
                    <div class="statValue">1.2s</div>
                    <div class="statLabel">Response Time</div>
                </div>
            </div>


            <div class="col-md-3 mb-3">
                <div class="statCard">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="StatIcon green-icon">✔</div>
                        <span class="pill pill-success">+8%</span>
                    </div>
                    <div class="statValue">94.3%</div>
                    <div class="statLabel">Delivery Success</div>
                </div>
            </div>


        </div> --}}
        <div class="cardBox mb-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fs-6 mb-0 fw-semibold text-capitalize">
                    Template Lifecycle
                </h5>

                <div class="tableFilter surveyForm d-flex align-items-center gap-2">
                    <input type="text" class="form-control searchInput" placeholder="Search templates...">
                    <select class="form-select">
                        <option>All Channels</option>
                        <option>SMS</option>
                        <option>WhatsApp</option>
                        <option>Email</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive tableDivBox">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-start text-nowrap">Template Name</th>
                            <th class="text-start text-nowrap">Channel</th>
                            <th class="text-start text-nowrap">Priority</th>
                            <th class="text-start text-nowrap">Status</th>
                            <th class="text-start text-nowrap">Usage</th>
                            <th class="text-start text-nowrap">Last Modified</th>
                            <th class="text-start text-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td width="35%">
                                <div class="d-flex gap-3">
                                    <div class="iconBox blue-icon">💬</div>
                                    <div class="msgName">
                                        <div class="fs-7 fw-medium text-black">Welcome Message</div>
                                        <div class="fs-8">Automated greeting for new users</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="channel">📩 SMS</span>
                                <span class="channel">✉ Email</span>
                            </td>
                            <td>
                                <span class="badge-purple">● Standard Priority</span>
                            </td>
                            <td>
                                <span class="badge-resolved">✔ Active & Ready</span>
                            </td>
                            <td>
                                <span class="text-nowrap"><b class="text-black fw-medium">1,284</b> sends</span> <span
                                    class="subtitle"></span>
                            </td>
                            <td>2 hours ago</td>
                            <td>
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="#viewModalBox" data-bs-toggle="modal" class="">
                                                <i class="fas fa-eye me-1"></i> View
                                            </a>
                                        </li>
                                        <li><a href="#editModalBox" data-bs-toggle="modal" class="">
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

                        <!-- Row 2 -->
                        <tr>
                            <td>
                                <div class="d-flex gap-3">
                                    <div class="iconBox purple-icon">🛡</div>
                                    <div class="msgName">
                                        <div class="fs-7 fw-medium text-black">Security Alert</div>
                                        <div class="fs-8">Critical security notifications</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="channel">✉ Email</span>
                            </td>
                            <td>
                                <span class="badge-urgent">● Critical Action Required</span>
                            </td>
                            <td>
                                <span class="badge-resolved">✔ Live Template</span>
                            </td>
                            <td>
                                <span class="text-nowrap"><b class="text-black fw-medium">342</b> sends</span>
                            </td>
                            <td>5 hours ago</td>
                            <td>
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="#viewModalBox" data-bs-toggle="modal" class="">
                                                <i class="fas fa-eye me-1"></i> View
                                            </a>
                                        </li>
                                        <li><a href="#editModalBox" data-bs-toggle="modal" class="">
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

                        <!-- Row 3 -->
                        <tr>
                            <td>
                                <div class="d-flex gap-3">
                                    <div class="iconBox green-icon">✔</div>
                                    <div class="msgName">
                                        <div class="fs-7 fw-medium text-black">Order Confirmation</div>
                                        <div class="fs-8">Purchase success notification</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="channel">📩 SMS</span>
                                <span class="channel">💬 WhatsApp</span>
                            </td>
                            <td>
                                <span class="badge-progress">● High Attention</span>
                            </td>
                            <td>
                                <span class="badge-resolved">✔ Active & Ready</span>
                            </td>
                            <td>
                                <span class="text-nowrap"><b class="text-black fw-medium">892</b> sends</span>
                            </td>
                            <td>1 day ago</td>
                            <td>
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="#viewModalBox" data-bs-toggle="modal" class="">
                                                <i class="fas fa-eye me-1"></i> View
                                            </a>
                                        </li>
                                        <li><a href="#editModalBox" data-bs-toggle="modal" class="">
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

                        <!-- Row 4 -->
                        <tr>
                            <td>
                                <div class="d-flex gap-3">
                                    <div class="iconBox yellow-icon">⚠</div>
                                    <div class="msgName">
                                        <div class="fs-7 fw-medium text-black">Payment Failed</div>
                                        <div class="fs-8">Transaction error notification</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="channel">✉ Email</span>
                            </td>
                            <td>
                                <span class="badge-progress">● High Attention</span>
                            </td>
                            <td>
                                <span class="badge-secondary">⏸ Temporarily Disabled</span>
                            </td>
                            <td>
                                <span class="text-nowrap"><b class="text-black fw-medium">127</b> sends</span>
                            </td>
                            <td>3 days ago</td>
                            <td>
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="#viewModalBox" data-bs-toggle="modal" class="">
                                                <i class="fas fa-eye me-1"></i> View
                                            </a>
                                        </li>
                                        <li><a href="#editModalBox" data-bs-toggle="modal" class="">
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
    <div class="modal fade viewModalBox  createModalBox" id="createModalBox">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fs-5 mb-0">Create Template</h5> <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="surveyForm">
                        <div class="mb-3">
                            <label for="" class="form-label">Template Name</label>
                            <input type="text" class="form-control" placeholder="Template Name">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Template Sub Name</label>
                            <input type="text" class="form-control" placeholder="Template Sub Name">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Channel</label>
                            <select class="form-select js-select2"  multiple="multiple">
                                <option>SMS</option>
                                <option>WhatsApp</option>
                                <option>Email</option>
                                
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Priority</label>
                            <select class="form-select">
                                <option>Select Priority</option>
                                <option> Standard Priority</option>
                                <option>Critical Action Required</option>
                                <option>High Attention</option>
                            </select>
                        </div>
                        <div class="">
                            <button type="button" class="btn orangeBtn"> Create</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div> 

     <div class="modal fade viewModalBox  createModalBox" id="viewModalBox">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fs-5 mb-0">View Template</h5> <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="surveyForm">
                        <div class="mb-3">
                            <label for="" class="form-label">Template Name</label>
                            <input type="text" class="form-control" placeholder="Template Name" value="Welcome Message">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Template Sub Name</label>
                            <input type="text" class="form-control" placeholder="Template Sub Name" value="Automated greeting for new users">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Channel</label>
                            <select class="form-select js-select2"  multiple="multiple">
                                <option selected>SMS</option>
                                <option selected>WhatsApp</option>
                                <option>Email</option>
                                
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Priority</label>
                            <select class="form-select">
                                <option>Select Priority</option>
                                <option selected> Standard Priority</option>
                                <option>Critical Action Required</option>
                                <option>High Attention</option>
                            </select>
                        </div>
                        {{-- <div class="">
                            <button type="button" class="btn orangeBtn"> Create</button>
                        </div> --}}
                    </div>

                </div>
            </div>
        </div>
    </div> 
     <div class="modal fade viewModalBox  createModalBox" id="editModalBox">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fs-5 mb-0">Edit Template</h5> <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="surveyForm">
                        <div class="mb-3">
                            <label for="" class="form-label">Template Name</label>
                            <input type="text" class="form-control" placeholder="Template Name" value="Welcome Message">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Template Sub Name</label>
                            <input type="text" class="form-control" placeholder="Template Sub Name" value="Automated greeting for new users">
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Channel</label>
                            <select class="form-select js-select2"  multiple="multiple">
                                <option selected>SMS</option>
                                <option selected>WhatsApp</option>
                                <option>Email</option>
                                
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Priority</label>
                            <select class="form-select">
                                <option>Select Priority</option>
                                <option selected> Standard Priority</option>
                                <option>Critical Action Required</option>
                                <option>High Attention</option>
                            </select>
                        </div>
                        <div class="">
                            <button type="button" class="btn orangeBtn"> Edit Template</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div> 

</div>