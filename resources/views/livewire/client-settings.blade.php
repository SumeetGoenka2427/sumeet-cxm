<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')


        <div class="cardBox survey-card-header surveylistFilter mb-3 border-0">
            <div class="row">

                <!-- Survey Type -->
                <div class="col-md-3 mb-3">
                    <select class="form-select w-100" wire:model.defer="surveyType">
                        <option value="">All Surveys</option>
                        <option value="Delivery">Delivery Satisfaction</option>
                        <option value="Product Feedback">Product Feedback</option>
                        <option value="Support Experience">Support Experience</option>
                    </select>
                </div>

                <!-- Category -->
                <div class="col-md-3 mb-3">
                    <select class="form-select w-100" wire:model.defer="category">
                        <option value="">All Categories</option>
                        <option value="Agent Behaviour">Agent Behaviour</option>
                        <option value="Technical Support">Technical Support</option>
                        <option value="Feature Request">Feature Request</option>
                        <option value="General Inquiry">General Inquiry</option>
                    </select>
                </div>

                <!-- Channel -->
                <div class="col-md-3 mb-3">
                    <select class="form-select w-100" wire:model.defer="channel">
                        <option value="">All Channels</option>
                        <option value="Email">Email</option>
                        <option value="SMS">SMS</option>
                        <option value="WhatsApp">WhatsApp</option>
                        <option value="Live Chat">Live Chat</option>
                    </select>
                </div>

                <!-- Date Range -->
                <div class="col-md-3 mb-3">
                    <input type="text" placeholder="Select date range" class="form-control w-100 dateInput"
                        wire:model.defer="dateRange">
                </div>

                <!-- Customer -->
                <div class="col-md-3 mb-3">
                    <input type="text" placeholder="Enter customer Id" class="form-control w-100"
                        wire:model.defer="customerId">
                </div>

                <!-- Agent -->
                <div class="col-md-3 mb-3">
                    <input type="text" placeholder="Enter agent name" class="form-control w-100"
                        wire:model.defer="agentName">
                </div>

                <!-- Buttons -->
                <div class="col-md-6 mb-3 d-flex align-items-center gap-2">
                    <button type="button" class="btn orangeBtn w-100" wire:click="applyFilters">
                        Apply Filters
                    </button>
                    <button type="button" class="btn btn-secondary w-100" wire:click="resetFilters">
                        Reset
                    </button>
                </div>

            </div>
        </div>

        @forelse ($vocData as $voc)
            <div class="cardBox ticket-card mb-2">
                <div class="mail-icon">✉️</div>

                <div class="flex-grow-1">
                    <div class="d-flex align-items-center">
                        <span class="senderName">
                            Customer ID : {{ $voc->customer->cust_acc_no ?? 'Customer' }}
                        </span>
                        <span class="emailDiv">
                            NPS Score→ {{ $voc->nps_score ?? '-' }}
                        </span>
                    </div>

                    <div class="preview-text">
                        {{ \Illuminate\Support\Str::limit($voc->translated_lang ?? $voc->customer_verbatim, 100) }}
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    @php
                        $status = $voc->tracker->action_status ?? 'PENDING';
                    @endphp

                    {{-- @if ($status === 'CLOSED' || $status === 'COMPLETED')
                        <span class="badge-resolved">Resolved</span>
                    @elseif($status === 'IN_PROGRESS')
                        <span class="badge-progress">In Progress</span>
                    @elseif($status === 'OPEN')
                        <span class="badge-urgent">Open</span>
                    @else
                        <span class="badge-secondary">{{ $status }}</span>
                    @endif --}}

                    <span class="badge-resolved">Resolved</span>

                    <span class="msgtime">
                        {{ $voc->created_at?->diffForHumans() }}
                    </span>
                </div>

                <div class="agent-box">
                    <div class="text-uppercase text-muted small mb-1">Agent</div>
                    <div class="agent-avatar">
                        {{ \Illuminate\Support\Str::of($voc->employees->emp_name ?? 'NA')->substr(0, 2)->upper() }}
                    </div>
                </div>

                <button type="button" class="arrow-btn btn-primary" wire:click="selectVoc({{ $voc->id }})">
                    <i class="fas fa-chevron-right"></i>
                </button>

            </div>
        @empty
            <div class="cardBox p-5 text-center">
                <div class="text-muted mb-2">
                    No VOC records found
                </div>
                <small class="text-muted">
                    Try adjusting your filters or check back later.
                </small>
            </div>
        @endforelse
        {{-- <div wire:loading.flex class="justify-content-center p-4">
            Loading...
        </div> --}}

        <div class="mt-3">
            {{ $vocData->links() }}
        </div>


    </div>

    @if ($showModal && $selectedVoc)
        <div class="modal fade show d-block viewModalBox modalDesign" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="d-flex justify-content-between mb-4">
                            <div class="d-flex align-items-start gap-3 py-2">
                                <div class="mail-icon fs-4">✉️</div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="text-muted small">Agent:</span>
                                        <span class="senderName fw-semibold fs-6">
                                            {{ $selectedVoc->employees->emp_name ?? '-' }}
                                        </span>
                                        ({{ $selectedVoc->employees->emp_id ?? '-' }})
                                        <span class="badge badge-purple px-2 py-1">
                                            Read-only
                                        </span>
                                    </div>

                                    <div class="emailDiv text-muted small d-flex flex-wrap gap-2">
                                        <span>
                                            <strong>Customer ID:</strong>
                                            {{ $selectedVoc->customer->cust_acc_no ?? '-' }}
                                        </span>

                                        <span class="mx-1">•</span>

                                        <span>
                                            <strong>Received:</strong>
                                            {{ $selectedVoc->created_at?->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn-close" wire:click="closeModal"></button>
                        </div>

                        <div class="mb-4">
                            <div class="labelDiv">Feedback</div>
                            <div class="messageBox">
                                {{ $selectedVoc->tranlated_lang ?? ($selectedVoc->customer_verbatim ?? '-') }}
                            </div>
                        </div>

                        <div class="mb-5">
                            <div class="labelDiv">SYSTEM RESPONSE</div>
                            <div class="messageBox">
                                @php
                                    // $tracker = $selectedVoc->tracker ?? null;
                                    $smsId = 'ccc';
                                    $smsTemplates = config('constants.SMS_TEMPLATES');
                                @endphp

                                {{ $smsTemplates[$smsId] ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="row g-2">

                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="labelDiv mb-2">CHANNEL</div>
                                <strong class="mb-0">
                                    {{ $selectedVoc->touchpoint ?? '-' }}
                                </strong>
                            </div>
                        </div>

                        {{-- <div class="col-md-4">
                            <div class="info-card">
                                <div class="labelDiv mb-2">ASSIGNED AGENT</div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="agent-avatar">
                                        {{ \Illuminate\Support\Str::of($selectedVoc->employees->emp_name ?? 'NA')->substr(0, 2)->upper() }}
                                    </div>
                                    <strong>
                                        {{ $tracker->assgined_to ?? 'Not Assigned' }}
                                    </strong>
                                </div>
                            </div>
                        </div> --}}

                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="labelDiv mb-2">STATUS</div>

                                {{-- @php
                                    $status = $tracker->action_status ?? 'PENDING';
                                @endphp

                                @if ($status === 'CLOSED' || $status === 'COMPLETED')

                                @elseif($status === 'IN_PROGRESS')
                                    <span class="badge-progress">In Progress</span>
                                @elseif($status === 'OPEN')
                                    <span class="badge-urgent">Open</span>
                                @else
                                    <span class="badge-secondary">{{ $status }}</span>
                                @endif --}}
                                <span class="badge-resolved">Resolved</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
