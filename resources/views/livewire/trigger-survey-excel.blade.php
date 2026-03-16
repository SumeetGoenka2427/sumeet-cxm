<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')

        <div class="mb-3 d-flex align-items-center justify-content-between gap-2">
            <h5 class="fs-5 fw-semibold text-capitalize mb-0">Trigger History</h5>
            <div class="">
                <input type="file" class="d-none" name="" id="uploadDoc">
                <label for="uploadDoc" class="btn btn-secondary py-2 fs-8 rounded-2 ">
                    <i class="bi bi-upload"></i> Upload Document
                </label >
            </div>
        </div>
        <div class="cardBox mb-3">

            <div class="row g-2 align-items-center tableFilter mb-3">
                <div class="col-md-5">
                    <input type="text" class="form-control fs-7"
                        placeholder="Search triggers, IDs, or recipients...">
                </div>
                <div class="col-md-auto ms-auto d-flex gap-2 align-items-center">
                    <button class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <button class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-calendar"></i> Date Range
                    </button>
                    <button class="btn btn-outline-secondary btn-sm px-3">
                        <i class="bi bi-download"></i> Export
                    </button>
                </div>
            </div>
            <div class="table-responsive tableDiv2">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Channel</th>
                            <th>Transaction Date</th>
                            <th>Recipients</th>
                            <th>Success Rate</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="d-flex align-items-center gap-3">
                                <div class="channelIcon bg-primary-subtle text-primary">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div>
                                    <div class="text-black">Email Campaign</div>
                                    <small class="text-muted">ID: #TRX-8921</small>
                                </div>
                            </td>
                            <td>
                                Oct 24, 2023<br>
                                <small class="text-muted">ID: #TRX-8921</small>
                            </td>
                            <td>45,231</td>
                            <td>
                                <span class="text-success">98.5%</span>
                            </td>
                            <td>
                                <span class="badge-resolved">Completed</span>
                            </td>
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
                            <td class="d-flex align-items-center gap-3">
                                <div class="channelIcon bg-success-subtle text-success">
                                    <i class="bi bi-whatsapp"></i>
                                </div>
                                <div>
                                    <div class="text-black">WhatsApp Blast</div>
                                    <small class="text-muted">ID: #TRX-8922</small>
                                </div>
                            </td>
                            <td>Oct 24, 2023</td>
                            <td>12,405</td>
                            <td>--</td>
                            <td>
                                <span class="badge-progress">In Progress</span>
                            </td>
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
                            <td class="d-flex align-items-center gap-3">
                                <div class="channelIcon bg-danger-subtle text-danger">
                                    <i class="bi bi-chat"></i>
                                </div>
                                <div>
                                    <div class="text-black">SMS Notification</div>
                                    <small class="text-muted">ID: #TRX-8915</small>
                                </div>
                            </td>
                            <td>Oct 23, 2023</td>
                            <td>8,992</td>
                            <td>
                                <span class="text-danger">42.1%</span>
                            </td>
                            <td>
                                <span class="badge-urgent">Failed</span>
                            </td>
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
                            <td class="d-flex align-items-center gap-3">
                                <div class="channelIcon bg-warning-subtle text-warning">
                                    <i class="bi bi-qr-code"></i>
                                </div>
                                <div>
                                    <div class="text-black">Store QR Code</div>
                                    <small class="text-muted">ID: #TRX-8898</small>
                                </div>
                            </td>
                            <td>Oct 22, 2023</td>
                            <td>1,205</td>
                            <td>
                                <span class="text-success">99.1%</span>
                            </td>
                            <td>
                                <span class="badge-resolved">Completed</span>
                            </td>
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
