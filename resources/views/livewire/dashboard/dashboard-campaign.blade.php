<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <h2 class="fs-5 mb-0">Campaign/Surveys</h2>

            <div class="col-md-auto ms-auto d-flex gap-2 align-items-center">
                <button class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <button class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-calendar"></i> Date Range
                </button>
            </div>
        </div>

        <div class="row px-lg-1">
            <div class="col-lg-4 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-purple">
                            <i class="bi bi-people"></i>
                        </div>
                        <span class="green-badge">+12.5%</span>
                    </div>
                    <p>Total Triggered</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">124,592</b>
                </div>
            </div>
            <div class="col-lg-4 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-green">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <span class="red-badge">-8.1%</span>
                    </div>
                    <p>Total Received</p>
                    <div class="value"></div>
                    <b class="border-end-0  fs-5 text-black fw-bold">142</b>
                </div>
            </div>
            <div class="col-lg-4 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-orange">
                            <i class="bi bi-activity"></i>
                        </div>
                        <span class="green-badge">+4.2%</span>
                    </div>
                    <p>Average Response Rate</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">24.8%</b>
                </div>
            </div>
        </div>

        <!-- TABS -->
        <div class="cardBox mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Active Campaigns</h5>
                <button class="btn btn-sm btn-light border fs-8">
                    <i class="fa fa-download"></i> Export CSV
                </button>
            </div>
            <div class="table-responsive tableDiv2">
                <table class="table align-middle">
                    <thead class="text-muted">
                        <tr>
                            <th>Campaign Name</th>
                            <th>Type</th>
                            <th>Total Triggered</th>
                            <th>Total Response</th>
                            <th>Response Rate</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="text-black"> Q4 Customer Satisfaction Survey</div>
                                <div class="small-text">Last run: 2024-05-20</div>
                            </td>
                            <td><span class="badge-urgent">CSAT</span></td>
                            <td>12,500</td>
                            <td>3,420</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 45%">
                                        </div>
                                    </div>
                                    <small>27.4%</small>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                Snapshot
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="text-black">Post-Purchase Experience NPS</div>
                                <div class="small-text">Last run: 2024-05-18</div>
                            </td>
                            <td><span class="badge-purple">NPS</span></td>
                            <td>8,900</td>
                            <td>2,150</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 45%">
                                        </div>
                                    </div>
                                    <small>24.2%</small>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                Snapshot
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="text-black">Onboarding Journey Feedback</div>
                                <div class="small-text">Last run: 2024-05-21</div>
                            </td>
                            <td><span class="badge-resolved">Journey</span></td>
                            <td>4,200</td>
                            <td>1,890</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 45%">
                                        </div>
                                    </div>
                                    <small>45.0%</small>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                Snapshot
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="text-black">Product Beta Feature Review</div>
                                <div class="small-text">Last run: 2024-05-15</div>
                            </td>
                            <td><span class="badge-urgent">CSAT</span></td>
                            <td>1,200</td>
                            <td>450</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 37.5%">
                                        </div>
                                    </div>
                                    <small>37.5%</small>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                Snapshot
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Showing 1 to 5 of 128 results
                </small>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item"><a class="page-link" href=""><i class="bi bi-chevron-left"></i></a>
                    </li>
                    <li class="page-item active"><a class="page-link">1</a></li>
                    <li class="page-item"><a href="" class="page-link">2</a></li>
                    <li class="page-item"><a href="" class="page-link">3</a></li>
                    <li class="page-item"><a href="" class="page-link"><i class="bi bi-three-dots"></i></a>
                    </li>
                    <li class="page-item"><a href="" class="page-link">8</a></li>
                    <li class="page-item"><a href="" class="page-link">9</a></li>
                    <li class="page-item"><a href="" class="page-link"><i
                                class="bi bi-chevron-right"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
