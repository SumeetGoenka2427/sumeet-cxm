<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="fs-5 mb-0">Survey triggering</h2>
                <p class="mb-0 fs-8">Manage and monitor multi-channel survey deployments.</p>
            </div>
            <a href="#newTriggerModal" data-bs-toggle="modal" class="btn orangeBtn p-2 min-w-fit">+ Start New Trigger</a>
        </div>

        <div class="row px-lg-1">
            <div class="col-lg-4 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-purple">
                            <i class="bi bi-people"></i>
                        </div>
                        <span class="growth-badge">↗ 12%</span>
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
                        <span class="growth-badge">↗ 0.4%</span>
                    </div>
                    <p>Delivered</p>
                    <div class="value"></div>
                    <b class="border-end-0  fs-5 text-black fw-bold">97.8%</b>
                </div>
            </div>
            <div class="col-lg-4 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-orange">
                            <i class="bi bi-activity"></i>
                        </div>
                        <span class="small-badge">Active</span>
                    </div>
                    <p>Failed</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">4%</b>
                </div>
            </div>
            {{-- <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-gray">
                            <i class="bi bi-globe"></i>
                        </div>
                        <span class="small-badge">Global</span>
                    </div>
                    <p>Global Reach</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">42 <span
                            style="font-size:14px;color:#7b8794;font-weight:400;">Countries</span></b>
                </div>
            </div> --}}
        </div>

        <!-- TABS -->
        <div class="cardBox mb-3">
            <h5 class="fs-6 fw-semibold text-capitalize mb-3">Trigger History</h5>
            {{-- <ul class="nav cstmTabPane  mb-3">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Trigger History</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Channel Configurations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">API Logs</a>
                </li>
            </ul> --}}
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


    <div class="modal fade newTriggerModal" id="newTriggerModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0">

                <!-- HEADER -->
                <div class="modal-header bg-white">
                    <div>
                        <h5 class="modal-title mb-0">Start New Trigger</h5>
                        <p class="mb-0 fs-8">Configure and deploy your survey campaign.</p>
                    </div>
                    <div class="step-badge">
                        STEP {{ $step }} / 4
                    </div>
                </div>

                <!-- BODY -->
                <div class="modal-body p-4">

                    <!-- STEP PROGRESS -->
                    <div class="stepsDiv mb-4">
                        @foreach ([1 => 'Select', 2 => 'Upload', 3 => 'Validate', 4 => 'Confirm'] as $i => $label)
                            <div class="stepBox {{ $step == $i ? 'active' : '' }}">
                                <div class="stepCircle">{{ $i }}</div>
                                <div class="stepLabel">{{ $label }}</div>
                            </div>
                        @endforeach
                    </div>

                    <!-- STEP 1 -->
                    @if ($step == 1)
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Select Survey</label>
                                <select class="form-select" wire:model="survey_id">
                                    <option value="">Select Survey</option>
                                    @foreach ($surveys as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Select Channel</label>
                                <div class="d-flex gap-2">
                                    <div class="channelCard flex-fill p-3 text-center {{ $channel_type == 'sms' ? 'active border-primary' : '' }}"
                                        wire:click="selectChannel('sms')">
                                        <i class="bi bi-phone"></i>
                                        <div>SMS</div>
                                    </div>

                                    <div class="channelCard flex-fill p-3 text-center {{ $channel_type == 'email' ? 'active border-primary' : '' }}"
                                        wire:click="selectChannel('email')">
                                        <i class="bi bi-envelope"></i>
                                        <div>Email</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- STEP 2 -->
                    @if ($step == 2)

                        <div class="mb-3">
                            <label>Select Template</label>
                            <select class="form-select" wire:model="template_id">
                                <option value="">Select Template</option>
                                @foreach ($templates as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Download Sample -->
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <label class="form-label mb-0">Upload Data</label>

                            <button class="btn btn-sm btn-outline-primary" wire:click="downloadSample">
                                <i class="bi bi-download me-1"></i> Download Sample
                            </button>
                        </div>

                        <!-- File Upload -->
                        <div class="mb-3">
                            <input type="file" class="form-control" wire:model="file" accept=".xlsx,.csv">

                            @error('file')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div wire:loading wire:target="file" class="text-muted">
                            Uploading...
                        </div>

                    @endif

                    <!-- STEP 3 -->
                    @if ($step == 3)

                        <h6>Validation Results</h6>

                        @if (empty($errorsList))
                            <div class="alert alert-success">
                                ✅ No errors found
                            </div>
                        @else
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errorsList as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                    @endif

                    <!-- STEP 4 -->
                    @if ($step == 4)
                        <h6>Confirm Trigger</h6>

                        <div class="card p-3 bg-light">
                            <p><b>Survey:</b> {{ $surveys[$survey_id] ?? '-' }}</p>
                            <p><b>Channel:</b> {{ strtoupper($channel_type) }}</p>
                            <p><b>Template:</b> {{ $templates[$template_id] ?? '-' }}</p>
                            <p><b>File:</b> Uploaded</p>
                        </div>
                    @endif

                </div>

                <!-- FOOTER -->
                <div class="modal-footer justify-content-between">

                    @if ($step > 1)
                        <button class="btn btn-light" wire:click="back">← Back</button>
                    @else
                        <button class="btn btn-link text-muted" data-bs-dismiss="modal">Close</button>
                    @endif

                    @if ($step < 4)
                        <button class="btn orangeBtn" wire:click="next">Next →</button>
                    @else
                        <button type="button" class="btn btn-success" wire:click="startTrigger">
                    @endif

                </div>

            </div>
        </div>
    </div>

</div>
