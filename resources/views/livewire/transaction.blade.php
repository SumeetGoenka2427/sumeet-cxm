<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')
        <div class="d-flex">
            <ul class="navtabs">
                <li class="tabitem">
                    <a class="{{ request()->routeIs('whatsapp-channel') ? 'active' : '' }}"
                        href="{{ route('whatsapp-channel') }}">Whatsapp</a>
                </li>
                <li class="tabitem">
                    <a class="{{ request()->routeIs('email-channel') ? 'active' : '' }}"
                        href="{{ route('email-channel') }}">Email Channel</a>
                </li>
                <li class="tabitem">
                    <a class="{{ request()->routeIs('transaction') ? 'active' : '' }}"
                        href="{{ route('transaction') }}">Transaction</a>
                </li>
            </ul>
        </div>
        <div class="d-md-flex align-items-center justify-content-between">
            <div class="mb-3">
                <h2 class="fs-5 mb-0">
                    TX-902341
                    <span class="badge-purple align-middle">Email Campaign</span>
                </h2>
                <p class="text-muted small mb-0">
                    Triggered on Oct 24, 2024, 09:15 AM • Survey:
                    <b>Q4 Customer Satisfaction</b>
                </p>
            </div>

            <div class="mb-3 d-flex align-items-center gap-2">
                <button class="btn btn-secondary py-2 fs-8 rounded-2">
                    <i class="bi bi-download" style="line-height: 0"></i> Export Report
                </button>
                <button class="btn orangeBtn py-2 fs-8 rounded-2">
                    Retry Failed (8)
                </button>
            </div>
        </div>


        <!-- STAT CARDS -->

        <div class="row px-md-1">
            <div class="col-md-3 px-md-2 mb-3">
                <div class="cardBox countResponase h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p>Sent</p>
                        <div class="icon-box bg-soft-red">
                            <i class="bi bi-envelope"></i>
                        </div>
                    </div>
                    <b class="border-end-0  fs-5 text-black fw-bold">1,250</b>
                </div>
            </div>
            <div class="col-md-3 px-md-2 mb-3">
                <div class="cardBox countResponase h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p>Delivered</p>
                        <div class="icon-box bg-soft-green">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                    <b class="border-end-0  fs-5 text-black fw-bold">1,242</b>
                </div>
            </div>

            <div class="col-md-3 px-md-2 mb-3">
                <div class="cardBox countResponase h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p>Opened</p>
                        <div class="icon-box">
                            <i class="bi bi-eye"></i>
                        </div>
                    </div>
                    <b class="border-end-0  fs-5 text-black fw-bold">890</b>
                </div>
            </div>

            <div class="col-md-3 px-md-2 mb-3">
                <div class="cardBox countResponase h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p>Failed</p>
                        <div class="icon-box bg-soft-purple">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>
                    </div>
                    <b class="border-end-0  fs-5 text-black fw-bold">8</b>
                </div>
            </div>

        </div>


        <!-- RECIPIENT TABLE -->

        <div class="cardBox mb-3">
            <div class="d-md-flex justify-content-between align-items-center">
                <div class="mb-3">
                    <h5 class="fs-6 fw-semibold text-capitalize mb-0">Recipient Breakdown</h5>
                    <small class="text-muted">
                        Detailed logs of individual recipient interactions for this trigger.
                    </small>
                </div>
                <div class="d-flex gap-2 tableFilter surveyForm mb-3">
                    <input class="form-control form-control-sm mb-0" placeholder="Search by email..."
                        style="width:220px">
                    <button class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
            </div>
            <div class="table-responsive tableDiv2">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Recipient</th>
                            <th>Status</th>
                            <th>Last Activity</th>
                            <th>Attempts</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-black">john.d***@gmail.com</td>
                            <td><span class="badge-resolved">Delivered</span></td>
                            <td>09:15:02 AM</td>
                            <td>1</td>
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
                                        <li>
                                            <a href="#" class="dropdown-item text-danger">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-black">sarah.m***@company.com</td>
                            <td><span class="badge-purple">Opened</span></td>
                            <td>09:22:15 AM</td>
                            <td>1</td>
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
                                        <li>
                                            <a href="#" class="dropdown-item text-danger">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-black">alex.w***@outlook.com</td>
                            <td><span class="badge-urgent">Failed</span></td>
                            <td>09:15:10 AM</td>
                            <td>3</td>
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
                                        <li>
                                            <a href="#" class="dropdown-item text-danger">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-black">emily.b***@edu.org</td>
                            <td><span class="badge-resolved">Delivered</span></td>
                            <td>09:16:45 AM</td>
                            <td>1</td>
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
                                        <li>
                                            <a href="#" class="dropdown-item text-danger">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-black">mike.k***@service.net</td>
                            <td><span class="badge-secondary">Sent</span></td>
                            <td>09:15:00 AM</td>
                            <td>1</td>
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
                                        <li>
                                            <a href="#" class="dropdown-item text-danger">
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
            <div class="d-md-flex justify-content-between align-items-center mt-2">
                <small class="text-muted mb-2 d-block">
                    Showing 1 to 5 of 128 results
                </small>
                <ul class="pagination pagination-sm mb-2">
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
                                class="bi bi-chevron-right"></i></a>
                    </li>
                </ul>
            </div>
        </div>


        <div class="row px-md-1">
            <div class="col-lg-6 px-md-2 mb-3">
                <div class="cardBox h-100">
                    <h5 class="fs-6 fw-semibold text-capitalize mb-3">
                        Trigger Configuration
                    </h5>
                    <div class="metaRow">
                        <div class="metaLabel">Sender Profile</div>
                        <div class="metaValue">Marketing Official (SES)</div>
                    </div>
                    <div class="metaRow">
                        <div class="metaLabel">Retry Policy</div>
                        <div class="metaValue">3 attempts, Exponential Backoff</div>
                    </div>
                    <div class="metaRow">
                        <div class="metaLabel">Link Tracking</div>
                        <span class="badge-secondary">Enabled</span>
                    </div>
                    <div class="metaRow">
                        <div class="metaLabel">Region</div>
                        <div class="metaValue">US-East (Virginia)</div>
                    </div>
                </div>
            </div>


            <!-- Survey Metadata -->

            <div class="col-lg-6 px-lg-2 mb-3">
                <div class="cardBox h-100">
                    <h5 class="fs-6 fw-semibold text-capitalize mb-3">
                        Survey Metadata
                    </h5>
                    <div class="metaRow">
                        <div class="metaLabel">Survey Template ID</div>
                        <div class="metaValue">tpl_9921_q4_csat</div>
                    </div>
                    <div class="metaRow">
                        <div class="metaLabel">Language</div>
                        <div class="metaValue">English (United States)</div>
                    </div>
                    <div class="metaRow">
                        <div class="metaLabel">Public Access Link</div>
                        <a href="#" class="text-orange">
                            survey.flow/q4-csat ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
