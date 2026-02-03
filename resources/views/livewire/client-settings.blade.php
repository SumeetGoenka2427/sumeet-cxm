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
        @forelse ($vocData as $voc)
            <div class="cardBox ticket-card mb-2">
                <div class="mail-icon">✉️</div>

                <div class="flex-grow-1">
                    <div class="d-flex align-items-center">
                        <span class="senderName">
                            {{ $voc->cust_id ?? 'Customer' }}
                        </span>
                        <span class="emailDiv">
                            → {{ $voc->cust_acc_no ?? '-' }}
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

                    @if ($status === 'CLOSED' || $status === 'COMPLETED')
                        <span class="badge-resolved">Resolved</span>
                    @elseif($status === 'IN_PROGRESS')
                        <span class="badge-progress">In Progress</span>
                    @elseif($status === 'OPEN')
                        <span class="badge-urgent">Open</span>
                    @else
                        <span class="badge-secondary">{{ $status }}</span>
                    @endif

                    <span class="msgtime">
                        {{ $voc->created_at?->diffForHumans() }}
                    </span>
                </div>

                <div class="agent-box">
                    <div class="text-uppercase text-muted small mb-1">Agent</div>
                    <div class="agent-avatar">
                        {{ \Illuminate\Support\Str::of($voc->tracker->assgined_to ?? 'NA')->substr(0, 2)->upper() }}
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
        <div wire:loading.flex class="justify-content-center p-4">
            Loading...
        </div>

        <div class="mt-3">
            {{ $vocData->links() }}
        </div>


    </div>
    @if ($showModal && $selectedVoc)
        <div class="modal fade show d-block viewModalBox modalDesign" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">

                        {{-- Header --}}
                        <div class="d-flex justify-content-between mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="mail-icon">✉️</div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="senderName fs-6">
                                            {{ $selectedVoc->emp_name ?? '-' }}
                                        </span>
                                        <span class="badge-purple">Read-only</span>
                                    </div>
                                    <div class="emailDiv ms-0">
                                        To: {{ $selectedVoc->cust_acc_no ?? '-' }}
                                        &nbsp;&nbsp;•&nbsp;&nbsp;
                                        {{ $selectedVoc->created_at?->diffForHumans() }}
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn-close" wire:click="closeModal"></button>
                        </div>

                        {{-- Initial Message --}}
                        <div class="mb-4">
                            <div class="labelDiv">INITIAL MESSAGE</div>
                            <div class="messageBox">
                                @php
                                    $tracker = $selectedVoc->tracker ?? null;
                                    $smsId = $tracker->sms_id ?? null;
                                    $smsTemplates = config('constants.SMS_VOC');
                                @endphp

                                {{ $smsTemplates[$smsId] ?? ($selectedVoc->customer_verbatim ?? '-') }}
                            </div>
                        </div>

                        {{-- Agent Response --}}
                        <div class="mb-5">
                            <div class="labelDiv">AGENT RESPONSE</div>
                            <div class="messageBox">
                                {{ $selectedVoc->observations ?? ($selectedVoc->recommendations ?? '-') }}
                            </div>
                        </div>

                        {{-- Bottom Info Cards --}}
                        <div class="row g-2">

                            {{-- Channel --}}
                            <div class="col-md-4">
                                <div class="info-card">
                                    <div class="labelDiv mb-2">CHANNEL</div>
                                    <strong class="mb-0">
                                        {{ $selectedVoc->touchpoint ?? '-' }}
                                    </strong>
                                </div>
                            </div>

                            {{-- Assigned Agent --}}
                            <div class="col-md-4">
                                <div class="info-card">
                                    <div class="labelDiv mb-2">ASSIGNED AGENT</div>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="agent-avatar">
                                            {{ \Illuminate\Support\Str::of($tracker->assgined_to ?? 'NA')->substr(0, 2)->upper() }}
                                        </div>
                                        <strong>
                                            {{ $tracker->assgined_to ?? 'Not Assigned' }}
                                        </strong>
                                    </div>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="col-md-4">
                                <div class="info-card">
                                    <div class="labelDiv mb-2">STATUS</div>

                                    @php
                                        $status = $tracker->action_status ?? 'PENDING';
                                    @endphp

                                    @if ($status === 'CLOSED' || $status === 'COMPLETED')
                                        <span class="badge-resolved">Resolved</span>
                                    @elseif($status === 'IN_PROGRESS')
                                        <span class="badge-progress">In Progress</span>
                                    @elseif($status === 'OPEN')
                                        <span class="badge-urgent">Open</span>
                                    @else
                                        <span class="badge-secondary">{{ $status }}</span>
                                    @endif

                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
