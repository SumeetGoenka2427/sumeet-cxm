<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')



        {{-- ===================== WORKFLOW CONTEXT ===================== --}}
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Workflow Context</h5>
            <div class="surveyForm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" wire:model.live="category_id" wire:change="loadSurvey">
                            <option value="">Select category...</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="text-danger fs-8">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Survey</label>
                        <select class="form-select" wire:model.live="survey_id">
                            <option value="">Select survey...</option>
                            @foreach ($surveys as $id => $survey)
                                <option value="{{ $id }}">{{ $survey }}</option>
                            @endforeach
                        </select>
                        @error('survey_id')
                            <span class="text-danger fs-8">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6 d-flex align-items-center gap-2 pt-3">
                        <label class="form-label mb-0">Status</label>
                        <div class="form-check form-switch d-flex align-items-center gap-2 ps-0 mb-0">
                            <input class="form-check-input d-none" type="checkbox" id="flipCheck0" wire:model="status">
                            <label for="flipCheck0" class="toggleSwitch"></label>
                            <span class="fs-7 fw-semibold {{ $status ? 'text-success' : 'text-danger' }}">
                                {{ $status ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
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

                            <span class="fs-8 text-muted">
                                incidents within the selected grouping
                            </span>
                        </div>

                        @error('incident_count')
                            <span class="text-danger fs-8">{{ $message }}</span>
                        @enderror


                        <div class="row no-pseudo-label">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Period</label>

                                <select class="form-select" wire:model="period">
                                    <option value="">Select period</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="quarterly">Quarterly</option>
                                </select>

                                <span class="d-block fs-8 text-muted mt-1">
                                    Defines the time window used to evaluate incident thresholds.
                                </span>
                            </div>
                            @error('period')
                                <span class="text-danger fs-8">{{ $message }}</span>
                            @enderror
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Grouping</label>

                                <select class="form-select" wire:model="grouping">
                                    <option value="">Select grouping</option>
                                    <option value="agent">Agent</option>
                                    <option value="category">Category</option>
                                </select>

                                <span class="d-block fs-8 text-muted mt-1">
                                    Incidents will be grouped based on the selected option before ticket creation.
                                </span>
                            </div>

                            @error('grouping')
                                <span class="text-danger fs-8">{{ $message }}</span>
                            @enderror


                        </div>
                    @endif
                </li>
            </ul>
        </div>

        {{-- ===================== INCIDENT GROUPING ===================== --}}


        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Incident Grouping</h5>

            <div class="d-flex align-items-center justify-content-between border rounded-3 p-3">

                <div>
                    <div class="fw-medium text-black">
                        Auto Close Tickets
                    </div>

                    <div class="fs-8 text-muted">
                        Automatically close tickets after resolution conditions are met.
                    </div>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="auto_close"
                        wire:model="auto_close">
                    <label class="form-check-label" for="auto_close"></label>
                </div>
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
                            <input type="radio" name="reply_only" wire:model.live="reply_only" value="1">
                            Yes
                        </label>
                        <label>
                            <input type="radio" name="reply_only" wire:model.live="reply_only" value="0">
                            No
                        </label>
                    </div>

                    <div class="fs-8 text-muted mt-1">
                        "Yes" skips full ticket creation and only triggers automated response.
                    </div>
                </div>
            </div>
        </div>

        {{-- ===================== NOTIFICATIONS CONFIGURATION ===================== --}}
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Notifications Configuration</h5>

            {{-- ---- Send Reply Only = NO → Show Support Team + Customer (Initiation/Closure) ---- --}}
            @if (!$reply_only)
                <div class="row  notify-card p-3">

                    <div class="col-md-6 mb-3">
                        <h6 class="fw-semibold fs-7 mb-3">Notification to Support Team</h6>

                        <select class="form-select" wire:model="notifications.support_event">
                            <option value="">Select notification timing</option>
                            <option value="initiation">On Initiation</option>
                            <option value="closure">On Closure</option>
                            <option value="both">On Initiation & Closure</option>
                        </select>

                        <div class="fs-8 text-muted mt-2">
                            Defines when the support team receives notification.
                        </div>
                    </div>


                    <div class="col-md-6 mb-3 ">
                        <h6 class="fw-semibold fs-7 mb-3">Notification to Customer</h6>

                        <select class="form-select" wire:model="notifications.customer_event">
                            <option value="">Select notification timing</option>
                            <option value="initiation">On Initiation</option>
                            <option value="closure">On Closure</option>
                            <option value="both">On Initiation & Closure</option>
                        </select>

                        <div class="fs-8 text-muted mt-2">
                            Defines when the customer receives notification.
                        </div>
                    </div>

                </div>
            @endif


            {{-- ---- Send Reply Only = YES → Show Customer Auto Reply only ---- --}}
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
