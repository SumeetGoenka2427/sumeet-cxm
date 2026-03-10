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
            <ul class="cstmCheckbox">
                <li class="mb-2">
                    <input type="checkbox" id="grouping1" wire:model="grouping" value="grouping_id">
                    <label for="grouping1">
                        Group by Grouping ID
                        <span class="d-block fs-8 text-muted">Incidents handled by the same agent will be grouped
                            together</span>
                    </label>
                </li>
                <li class="mb-2">
                    <input type="checkbox" id="grouping2" wire:model="grouping" value="customer_id">
                    <label for="grouping2">
                        Group by Customer ID
                        <span class="d-block fs-8 text-muted">Multiple incidents from the same customer will be
                            consolidated</span>
                    </label>
                </li>
                <li class="mb-2">
                    <input type="checkbox" id="grouping3" wire:model="grouping" value="time_window">
                    <label for="grouping3">
                        Group by Time Window
                        <span class="d-block fs-8 text-muted">Incidents occurring within 24 hours will be
                            grouped</span>
                    </label>
                </li>
            </ul>
        </div>

        {{-- ===================== ACTION DECISION ===================== --}}
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Action Decision</h5>
            <ul class="customRadioGroup actionRadioGroup">
                <li class="mb-3 rounded-3 p-3 border {{ $action === 'reply' ? 'border-primary' : '' }}">
                    <input type="radio" id="actionRadio1" name="actionRadio" class="d-none"
                        wire:model.live="action" value="reply">
                    <label class="pt-0 fw-normal text-black" for="actionRadio1">
                        Send a Reply Only
                        <span class="d-block fs-8 text-muted">Automatically respond to customer without creating a
                            support ticket</span>
                    </label>
                </li>
                <li class="mb-3 rounded-3 p-3 border {{ $action === 'ticket' ? 'border-primary' : '' }}">
                    <input type="radio" id="actionRadio2" name="actionRadio" class="d-none"
                        wire:model.live="action" value="ticket">
                    <label class="pt-0 fw-normal text-black" for="actionRadio2">
                        Create Ticket &amp; Notify
                        <span class="d-block fs-8 text-muted">Create a support ticket and send notifications to team
                            and customer</span>
                    </label>
                </li>
            </ul>
        </div>

        {{-- ===================== NOTIFICATIONS CONFIGURATION ===================== --}}
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Notifications Configuration</h5>

            {{-- ---- REPLY ONLY MODE ---- --}}
            @if ($action === 'reply')
                <div id="replyOnly">
                    <div class="info-box p-3 d-flex align-items-start gap-2 mb-4">
                        <i class="bi bi-info-circle-fill fs-6"></i>
                        <div>
                            <strong class="fw-semibold">Reply Only Mode:</strong>
                            Customer will receive an automated response using the mapped reply template.
                            No support team notifications will be sent.
                        </div>
                    </div>

                    <div class="notify-card p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-envelope fs-6"></i>
                                <h6 class="mb-0 fw-semibold fs-7">Notification to Customer</h6>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input d-none" type="checkbox" id="flipCheck0"
                                    wire:model.live="customerAutoReplyEnabled">
                                <label for="flipCheck0" class="toggleSwitch"></label>
                            </div>
                        </div>

                        @if ($customerAutoReplyEnabled)
                            <div class="cstmCheckbox mb-3">
                                <input class="d-none" id="sendauto" type="checkbox"
                                    wire:model="notifications.customer_auto_reply">
                                <label for="sendauto" class="form-check-label fw-medium">
                                    Send Auto Reply
                                </label>
                            </div>
                            <div class="template-box d-flex align-items-center gap-2 fs-8">
                                <i class="bi bi-link-45deg"></i>
                                Uses mapped reply template from <strong>Template Library</strong>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- ---- TICKET & NOTIFY MODE ---- --}}
            @if ($action === 'ticket')
                <div id="ticketNotify">

                    {{-- Support Team --}}
                    <div class="notify-card p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2 text-black">
                                <i class="fas fa-users"></i>
                                <h6 class="mb-0 fw-semibold fs-7 text-black">Notification to Support Team</h6>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input d-none" type="checkbox" id="supportteamcheck1"
                                    wire:model.live="supportTeamEnabled">
                                <label for="supportteamcheck1" class="toggleSwitch"></label>
                            </div>
                        </div>

                        @if ($supportTeamEnabled)
                            <ul class="cstmCheckbox">
                                <li class="mb-3">
                                    <input class="d-none" id="supportteam1" type="checkbox"
                                        wire:model="notifications.support_initiation">
                                    <label for="supportteam1" class="form-check-label fw-medium">
                                        On Ticket Initiation
                                    </label>
                                </li>
                                <li class="mb-3">
                                    <input class="d-none" id="supportteam2" type="checkbox"
                                        wire:model="notifications.support_closure">
                                    <label for="supportteam2" class="form-check-label fw-medium">
                                        On Ticket Closure
                                    </label>
                                </li>
                            </ul>
                        @endif
                    </div>

                    {{-- Customer --}}
                    <div class="notify-card p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2 text-black">
                                <i class="fas fa-user"></i>
                                <h6 class="mb-0 fw-semibold fs-7 text-black">Notification to Customer</h6>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input d-none" type="checkbox" id="notificationCheck"
                                    wire:model.live="customerNotifyEnabled">
                                <label for="notificationCheck" class="toggleSwitch"></label>
                            </div>
                        </div>

                        @if ($customerNotifyEnabled)
                            <ul class="cstmCheckbox">
                                <li class="mb-3">
                                    <input class="d-none" id="notificationCus1" type="checkbox"
                                        wire:model="notifications.customer_initiation">
                                    <label for="notificationCus1" class="form-check-label fw-medium">
                                        On Ticket Initiation
                                    </label>
                                </li>
                                <li class="mb-3">
                                    <input class="d-none" id="notificationCus2" type="checkbox"
                                        wire:model="notifications.customer_closure">
                                    <label for="notificationCus2" class="form-check-label fw-medium">
                                        On Ticket Closure
                                    </label>
                                </li>
                            </ul>
                        @endif
                    </div>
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
