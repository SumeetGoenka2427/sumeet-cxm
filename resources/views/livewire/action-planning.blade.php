<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')

        {{-- Success / Error Alerts --}}
        @if ($successMessage)
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ $successMessage }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if ($errorMessage)
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ $errorMessage }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ===================== WORKFLOW CONTEXT ===================== --}}
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Workflow Context</h5>
            <div class="surveyForm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Survey</label>
                        <select class="form-select" wire:model.live="survey_type">
                            <option value="">Select survey...</option>
                            @foreach (config('constants.SURVEY_TYPE') as $key => $survey)
                                <option value="{{ $key }}">{{ $survey }}</option>
                            @endforeach
                        </select>
                        @error('survey_type')
                            <span class="text-danger fs-8">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" wire:model.live="category_id">
                            <option value="">Select category...</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="text-danger fs-8">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- ===================== TICKET CREATION RULE ===================== --}}
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Ticket Creation Rule</h5>
            <ul class="customRadioGroup actionRadioGroup">

                {{-- Priority Based --}}
                <li class="mb-3 rounded-3 p-3 border {{ $rule_type === 'priority' ? 'border-primary' : '' }}">
                    <input type="radio" id="ticketCreation1" name="ticketCreation" class="d-none"
                        wire:model.live="rule_type" value="priority">
                    <label class="pt-0 fw-normal text-black" for="ticketCreation1">
                        Priority Based
                        <span class="d-block fs-8 text-muted">Create tickets based on feedback priority level</span>
                    </label>

                    @if ($rule_type === 'priority')
                        <ul class="priority-box mt-4">
                            @foreach (config('constants.PRIORITY_TYPE') as $key => $priority)
                                <li class="form-check mb-3">
                                    <input class="d-none" id="priorityRadio{{ $loop->index }}" type="radio"
                                        name="priority" wire:model="priority" value="{{ $key }}">
                                    <label for="priorityRadio{{ $loop->index }}">
                                        <span class="{{ $priority['class'] }}">{{ $priority['label'] }}</span>
                                        {{ $priority['desc'] }}
                                    </label>
                                </li>
                            @endforeach
                        </ul>

                        @error('priority')
                            <span class="text-danger fs-8">{{ $message }}</span>
                        @enderror
                    @endif
                </li>

                {{-- Incident Count Based --}}
                <li class="mb-3 rounded-3 p-3 border {{ $rule_type === 'incident_count' ? 'border-primary' : '' }}">
                    <input type="radio" id="ticketCreation2" name="ticketCreation" class="d-none"
                        wire:model.live="rule_type" value="incident_count">
                    <label class="pt-0 fw-normal text-black" for="ticketCreation2">
                        Incident Count Based
                        <span class="d-block fs-8 text-muted">Create tickets when incident count reaches
                            threshold</span>
                    </label>

                    @if ($rule_type === 'incident_count')
                        <div class="mt-4 d-flex align-items-center gap-2 incidentCount">
                            <strong class="fs-8 fw-medium text-black">Threshold Count:</strong>
                            <input type="number" class="form-control" wire:model="incident_count" min="1"
                                style="width:100px">
                            <span class="fs-8 text-muted">incidents within the same category</span>
                        </div>
                        @error('incident_count')
                            <span class="text-danger fs-8">{{ $message }}</span>
                        @enderror
                    @endif
                </li>
            </ul>
        </div>

        {{-- ===================== INCIDENT GROUPING ===================== --}}
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Incident Grouping</h5>

            <div class="cstmCheckbox">
                <input type="checkbox" id="group_agent" wire:model="group_by_agent">
                <label for="group_agent">
                    Agent ID
                    <span class="d-block fs-8 text-muted">
                        Used to group incidents for ticket creation. If unchecked, each incident creates a unique
                        ticket.
                    </span>
                </label>
            </div>

        </div>

        {{-- ===================== ACTION DECISION ===================== --}}
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Action Decision</h5>

            <div class="row">

                <div class="col-md-6">
                    <label class="form-label">Send a Reply Only?</label>

                    <div class="d-flex gap-3">

                        <label>
                            <input type="radio" wire:model="reply_only" value="1">
                            Yes
                        </label>

                        <label>
                            <input type="radio" wire:model="reply_only" value="0">
                            No
                        </label>

                    </div>

                    <div class="fs-8 text-muted mt-1">
                        "Yes" skips full ticket creation and only triggers automated response.
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="d-flex justify-content-between align-items-center">

                        <label class="form-label">Auto Close</label>

                        <div class="form-check form-switch">
                            <input type="checkbox" wire:model="auto_close" class="form-check-input">
                        </div>

                    </div>

                    <div class="fs-8 text-muted">
                        Automatically resolve ticket after successful action.
                    </div>

                </div>

            </div>

        </div>

        {{-- ===================== NOTIFICATIONS CONFIGURATION ===================== --}}
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Notifications Configuration</h5>

            {{-- ---- REPLY ONLY MODE ---- --}}
            @if ($reply_only)
                <div class="notify-card p-3">
                    <h6 class="fw-semibold fs-7 mb-3">Notification to Customer</h6>

                    <ul class="cstmCheckbox">
                        <li class="mb-3">
                            <input type="checkbox" id="auto_reply" wire:model="notifications.customer_auto_reply">
                            <label for="auto_reply" class="form-check-label fw-medium">
                                Send Auto Reply
                            </label>
                        </li>
                    </ul>

                    <div class="template-box d-flex align-items-center gap-2 fs-8">
                        <i class="bi bi-link-45deg"></i>
                        Uses mapped reply template from <strong>Template Library</strong>
                    </div>
                </div>
            @endif
            {{-- ---- TICKET & NOTIFY MODE ---- --}}
            @if (!$reply_only)
                <div class="notify-card p-3 mb-3">
                    <h6 class="fw-semibold fs-7 mb-3">Notification to Support Team</h6>

                    <ul class="cstmCheckbox">
                        <li class="mb-3">
                            <input type="checkbox" wire:model="notifications.support_initiation" id="support_init">
                            <label for="support_init">On Initiation</label>
                        </li>

                        <li class="mb-3">
                            <input type="checkbox" wire:model="notifications.support_closure" id="support_close">
                            <label for="support_close">On Closure</label>
                        </li>
                    </ul>
                </div>

                <div class="notify-card p-3">
                    <h6 class="fw-semibold fs-7 mb-3">Notification to Customer</h6>

                    <ul class="cstmCheckbox">
                        <li class="mb-3">
                            <input type="checkbox" wire:model="notifications.customer_initiation" id="customer_init">
                            <label for="customer_init">On Initiation</label>
                        </li>

                        <li class="mb-3">
                            <input type="checkbox" wire:model="notifications.customer_closure" id="customer_close">
                            <label for="customer_close">On Closure</label>
                        </li>
                    </ul>
                </div>
            @endif
        </div>

        {{-- ===================== SAVE BUTTON ===================== --}}
        <div class="d-flex justify-content-end mb-4">
            <button class="btn btn-primary px-4" wire:click="save" wire:loading.attr="disabled">
                <span wire:loading wire:target="save" class="spinner-border spinner-border-sm me-1"></span>
                Save Rule
            </button>
        </div>

    </div>
</div>
