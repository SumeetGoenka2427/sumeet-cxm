<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')


        <div class="cardBox survey-card-header surveylistFilter mb-3 border-0">
            <div class="row">

                <!-- Survey Type -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Survey</label>
                    <select class="form-select w-100" wire:model.defer="surveyType">
                        <option value="">Select</option>
                        @foreach ($surveys as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Category -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Category</label>
                    <select class="form-select w-100" wire:model.defer="category">
                        <option value="">Select</option>
                        @foreach ($categories as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Channel -->
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Sub Category</label>
                    <select class="form-select w-100" wire:model.defer="subCategory">
                        <option value="">Select</option>
                        @foreach ($subCategories as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">

                    <!-- Start Date -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date" class="form-control" wire:model.live="startDate">
                    </div>

                    <!-- End Date -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date" class="form-control" wire:model.live="endDate">
                    </div>

                    <!-- Buttons -->
                    <div class="col-md-6 mb-3 d-flex align-items-end gap-2">

                        <button type="button" class="btn orangeBtn w-100" wire:click="applyFilters"
                            wire:loading.attr="disabled" wire:target="applyFilters">

                            <span wire:loading.remove wire:target="applyFilters">
                                Apply Filters
                            </span>

                            <span wire:loading wire:target="applyFilters">
                                <span class="spinner-border spinner-border-sm me-1"></span>
                                Loading...
                            </span>

                        </button>

                        <button type="button" class="btn btn-secondary w-100" wire:click="resetFilters"
                            wire:loading.attr="disabled" wire:target="resetFilters">

                            <span wire:loading.remove wire:target="resetFilters">
                                Reset
                            </span>

                            <span wire:loading wire:target="resetFilters">
                                <span class="spinner-border spinner-border-sm me-1"></span>
                                Resetting...
                            </span>

                        </button>
                    </div>

                </div>

            </div>
        </div>

        <ul class="nav nav-tabs mb-3" role="tablist">

            <li class="nav-item">
                <button class="nav-link {{ $activeTab == 'customer' ? 'active' : '' }}"
                    wire:click="$set('activeTab','customer')" type="button">

                    Customer
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link {{ $activeTab == 'support' ? 'active' : '' }}"
                    wire:click="$set('activeTab','support')" type="button">

                    Internal
                </button>
            </li>

        </ul>
        <div class="tab-content">

            @forelse ($vocData as $voc)
                <div class="cardBox ticket-card mb-2">

                    <div class="mail-icon">
                        {{ $activeTab == 'customer' ? '✉️' : '📌' }}
                    </div>

                    <div class="flex-grow-1">

                        <div class="d-flex align-items-center">

                            <span class="senderName">
                                Customer ID : {{ $voc->cust_id ?? 'Customer' }}
                            </span>

                            <span class="emailDiv">
                                NPS Score → {{ $voc->score ?? '-' }}
                            </span>

                        </div>

                        <div class="preview-text">
                            {{ \Illuminate\Support\Str::limit($voc->translated_lang ?? $voc->customer_verbatim, 100) }}
                        </div>

                    </div>

                    <div class="d-flex align-items-center">

                        <span class="{{ $activeTab == 'customer' ? 'badge-resolved' : 'badge-progress' }}">
                            {{ $activeTab == 'customer' ? 'Customer' : 'Internal' }}
                        </span>

                        <span class="msgtime">
                            {{ $voc->created_at?->diffForHumans() }}
                        </span>

                    </div>

                    <button type="button" class="arrow-btn btn-primary" wire:click="selectVoc({{ $voc->id }})">

                        <i class="fas fa-chevron-right"></i>

                    </button>

                </div>

            @empty

                <div class="cardBox p-5 text-center">
                    <div class="text-muted">
                        No records found
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-3">
            {{ $vocData->links() }}
        </div>
    </div>

    @if ($showModal && $selectedVoc)
        <div class="modal fade show d-block viewModalBox modalDesign" style="background: rgba(0,0,0,0.5);">

            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-body">

                        <div class="d-flex justify-content-between mb-4">

                            <div class="d-flex align-items-start gap-3 py-2">

                                <div class="mail-icon fs-4">
                                    ✉️
                                </div>

                                <div class="flex-grow-1">

                                    <div class="d-flex align-items-center gap-2 mb-1">

                                        <span class="text-muted small">
                                            Agent ID:
                                        </span>

                                        {{ $selectedVoc->emp_id ?? '-' }}

                                        <span class="badge badge-purple px-2 py-1">
                                            Read-only
                                        </span>

                                    </div>

                                    <div class="emailDiv text-muted small d-flex flex-wrap gap-2">

                                        <span>
                                            <strong>Customer ID:</strong>
                                            {{ $selectedVoc->cust_id ?? '-' }}
                                        </span>

                                        <span class="mx-1">•</span>

                                        <span>
                                            <strong>Received:</strong>
                                            {{ $selectedVoc->created_at?->diffForHumans() }}
                                        </span>

                                    </div>

                                </div>

                            </div>

                            <button type="button" class="btn-close" wire:click="closeModal">
                            </button>

                        </div>

                        <div class="mb-4">

                            <div class="labelDiv">
                                Feedback
                            </div>

                            <div class="messageBox">
                                {{ $selectedVoc->tranlated_lang ?? ($selectedVoc->customer_verbatim ?? '-') }}
                            </div>

                        </div>

                        @php
                            $systemResponse = $selectedVoc->notificationLogs
                                ->where('notification_type', 'sms')
                                ->where('recipient_type', 'customer')
                                ->first();
                        @endphp

                        {{-- <div class="mb-5">

                            <div class="labelDiv">
                                SYSTEM RESPONSE
                            </div>

                            <div class="messageBox">
                                {{ $systemResponse->message ?? 'No SMS response found' }}
                            </div>

                            @if ($systemResponse)

                                <div class="mt-2 small text-muted">

                                    @if ($systemResponse->template_name)
                                        <div>
                                            <strong>Template:</strong>
                                            {{ $systemResponse->template_name }}
                                        </div>
                                    @endif

                                    @if ($systemResponse->sent_at)
                                        <div>
                                            <strong>Sent:</strong>
                                            {{ \Carbon\Carbon::parse($systemResponse->sent_at)->diffForHumans() }}
                                        </div>
                                    @endif

                                </div>

                            @endif

                        </div> --}}

                        <div class="row g-2 mb-4">

                            <div class="col-md-4">

                                <div class="info-card">

                                    <div class="labelDiv mb-2">
                                        CHANNEL
                                    </div>

                                    <strong class="mb-0">
                                        {{ $selectedVoc->touchpoint ?? '-' }}
                                    </strong>

                                </div>

                            </div>

                            <div class="col-md-4">

                                <div class="info-card">

                                    <div class="labelDiv mb-2">
                                        Category
                                    </div>

                                    <strong>
                                        {{ $selectedVoc->category ?? 'Not Assigned' }}
                                    </strong>

                                </div>

                            </div>

                            <div class="col-md-4">

                                <div class="info-card">

                                    <div class="labelDiv mb-2">
                                        STATUS
                                    </div>

                                    <span class="badge-resolved">
                                        Resolved
                                    </span>

                                </div>

                            </div>

                        </div>

                        <div class="mb-3">

                            <div class="labelDiv mb-3">
                                Notification History
                            </div>

                            @php
                                $logs = $selectedVoc->notificationLogs->where('recipient_type', $activeTab);
                            @endphp

                            @forelse($logs as $log)
                                <div class="border rounded p-3 mb-3">

                                    <div class="d-flex justify-content-between align-items-center mb-2">

                                        <div class="d-flex align-items-center gap-2 flex-wrap">

                                            <span class="badge bg-primary">
                                                {{ strtoupper($log->notification_type) }}
                                            </span>

                                            <span class="badge bg-info">
                                                {{ ucfirst($log->recipient_type) }}
                                            </span>

                                            <span
                                                class="badge {{ $log->status == 'sent' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($log->status) }}
                                            </span>

                                        </div>

                                        <small class="text-muted">
                                            {{ $log->sent_at ? \Carbon\Carbon::parse($log->sent_at)->diffForHumans() : '-' }}
                                        </small>

                                    </div>


                                    @if ($log->recipient_email)
                                        <div class="mb-1">
                                            <strong>To:</strong>
                                            {{ $log->recipient_email }}
                                        </div>
                                    @endif
                                    @if ($log->cc_mail)
                                        <div class="mb-1">
                                            <strong>CC:</strong>
                                            {{ $log->cc_mail }}
                                        </div>
                                    @endif
                                    @if ($log->subject)
                                        <div class="mb-1">
                                            <strong>Subject:</strong>
                                            {{ $log->subject }}
                                        </div>
                                    @endif

                                    @if ($log->message)
                                        <div class="messageBox mt-2">
                                            {!! nl2br(e(strip_tags($log->message))) !!}
                                        </div>
                                    @endif

                                </div>

                            @empty

                                <div class="text-muted">
                                    No {{ $activeTab }} communication found
                                </div>
                            @endforelse

                        </div>

                    </div>

                </div>
            </div>
        </div>
    @endif
</div>
