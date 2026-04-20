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

        <div>

            <!-- ===================== -->
            <!-- STATS -->
            <!-- ===================== -->

            <div class="row px-lg-1">

                <div class="col-lg-4 mb-3 px-lg-2">
                    <div class="cardBox">
                        <p>Total Triggered</p>
                        <b class="fs-5 text-black fw-bold">
                            {{ number_format($triggers->sum('total_records')) }}
                        </b>
                    </div>
                </div>

                <div class="col-lg-4 mb-3 px-lg-2">
                    <div class="cardBox">
                        <p>Completed</p>
                        <b class="fs-5 text-black fw-bold">
                            {{ $triggers->where('status', 'completed')->count() }}
                        </b>
                    </div>
                </div>

                <div class="col-lg-4 mb-3 px-lg-2">
                    <div class="cardBox">
                        <p>Failed</p>
                        <b class="fs-5 text-black fw-bold">
                            {{ $triggers->where('status', 'failed')->count() }}
                        </b>
                    </div>
                </div>

            </div>

            <!-- ===================== -->
            <!-- TABLE -->
            <!-- ===================== -->

            <div class="cardBox mb-3">

                <h5 class="mb-3">Trigger History</h5>

                <div class="table-responsive tableDiv p-1 border-0">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Channel</th>
                                <th>Date</th>
                                <th>Records</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($triggers as $trigger)
                                <tr wire:key="trigger-{{ $trigger->id }}">

                                    <td>ID: #{{ $trigger->id }}</td>
                                    <td>{{ strtoupper($trigger->channel_type) }}</td>
                                    <td>
                                        {{ $trigger->created_at->format('d M Y') }}
                                        <br>
                                        <small>{{ $trigger->created_at->format('h:i A') }}</small>
                                    </td>

                                    <td>{{ number_format($trigger->total_records) }}</td>

                                    <td>
                                        @if ($trigger->status == 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($trigger->status == 'processing')
                                            <span class="badge bg-warning">Processing</span>
                                        @elseif($trigger->status == 'failed')
                                            <span class="badge bg-danger">Failed</span>
                                        @else
                                            <span class="badge bg-secondary">Pending</span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        No triggers found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="mt-3">
                    {{ $triggers->links() }}
                </div>

            </div>

        </div>
    </div>


    <div class="modal fade newTriggerModal" id="newTriggerModal" wire:ignore.self>
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0">
                <div wire:key="trigger-survey-root">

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
                    <div class="modal-footer justify-content-between" wire:key="modal-footer-{{ $step }}">

                        <!-- LEFT BUTTON -->
                        @if ($step > 1)
                            <button type="button" class="btn btn-light" wire:click="back" wire:loading.attr="disabled">
                                ← Back
                            </button>
                        @else
                            <button type="button" class="btn btn-link text-muted" data-bs-dismiss="modal">
                                Close
                            </button>
                        @endif

                        <!-- RIGHT BUTTON -->
                        @if ($step < 4)
                            <button type="button" class="btn orangeBtn" wire:click="next" wire:loading.attr="disabled"
                                wire:key="next-btn-{{ $step }}">
                                Next →
                            </button>
                        @else
                            <button type="button" class="btn btn-success" wire:click="startTrigger"
                                wire:loading.attr="disabled" wire:key="start-btn">
                                Start Trigger
                            </button>
                        @endif

                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
