<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')



        {{-- ===================== WORKFLOW CONTEXT ===================== --}}
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Workflow Context</h5>
            <div class="surveyForm">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Category</label>

                        <div class="chip-container">
                            @foreach ($categories as $category)
                                <span wire:click="toggleCategory({{ $category->id }})"
                                    class="chip {{ in_array($category->id, $category_id) ? 'chip-active' : '' }}">

                                    {{ $category->name }}

                                    @if (in_array($category->id, $category_id))
                                        <span class="chip-x">✕</span>
                                    @endif

                                </span>
                            @endforeach
                        </div>

                        @error('category_id')
                            <span class="text-danger" style="font-size:0.75rem">{{ $message }}</span>
                        @enderror
                    </div>

                    <style>
                        .chip-container {
                            display: flex;
                            flex-wrap: wrap;
                            gap: 6px;
                            padding: 10px 12px;
                            border: 1.5px solid #e2e8f0;
                            border-radius: 10px;
                            background: #f8fafc;
                            max-height: 130px;
                            overflow-y: auto;
                        }

                        .chip-container::-webkit-scrollbar {
                            width: 4px;
                        }

                        .chip-container::-webkit-scrollbar-thumb {
                            background: #cbd5e1;
                            border-radius: 4px;
                        }

                        .chip {
                            display: inline-flex;
                            align-items: center;
                            gap: 5px;
                            padding: 4px 12px;
                            border-radius: 999px;
                            border: 1.5px solid #cbd5e1;
                            background: #ffffff;
                            color: #475569;
                            font-size: 0.78rem;
                            font-weight: 500;
                            cursor: pointer;
                            user-select: none;
                            transition: all 0.15s ease;
                            white-space: nowrap;
                        }

                        .chip:hover {
                            border-color: #3b82f6;
                            color: #3b82f6;
                            background: #eff6ff;
                        }

                        .chip-active {
                            background: #1e40af;
                            border-color: #1e40af;
                            color: #fff;
                        }

                        .chip-active:hover {
                            background: #1e3a8a;
                            border-color: #1e3a8a;
                            color: #fff;
                        }

                        .chip-x {
                            font-size: 0.65rem;
                            opacity: 0.8;
                        }
                    </style>
                    <div class="col-md-4 mb-3">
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
            <ul class=" actionRadioGroup">

                {{-- Priority Based --}}
                <li class="mb-3 rounded-3 p-3 border {{ $rule_type === 'priority' ? 'border-primary' : '' }}">
                    <div class="customRadioGroup">
                        <input type="radio" id="ticketCreation1" name="ticketCreation" class="d-none"
                            wire:model.live="rule_type" value="priority">
                        <label class="pt-0 fw-normal text-black" for="ticketCreation1">
                            Priority Based
                            <span class="d-block fs-8 text-muted">Create tickets based on feedback priority level</span>
                        </label>
                    </div>

                    @if ($rule_type === 'priority')
                        <ul class="cstmCheckbox my-4">
                            @foreach (config('constants.PRIORITY_TYPE') as $key => $priority)
                                <li class="form-check mb-3">
                                    <input class="d-none" id="priorityCheck{{ $loop->index }}" type="checkbox"
                                        name="priority" wire:model="priority" value="{{ $key }}">
                                    <label for="priorityCheck{{ $loop->index }}">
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
                    <div class="customRadioGroup">
                        <input type="radio" id="ticketCreation2" name="ticketCreation" class="d-none"
                            wire:model.live="rule_type" value="incident_count">
                        <label class="pt-0 fw-normal text-black" for="ticketCreation2">
                            Incident Count Based
                            <span class="d-block fs-8 text-muted">Create tickets when incident count reaches
                                threshold</span>
                        </label>
                    </div>

                    @if ($rule_type === 'incident_count')
                        <div class="my-3 d-flex align-items-center gap-2 incidentCount">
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


                        <div class="row no-pseudo-label surveyForm">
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
                    <input class="form-check-input d-none" type="checkbox" role="switch" id="auto_close"
                        wire:model="auto_close">
                    <label class="toggleSwitch" for="auto_close"></label>
                </div>
            </div>
        </div>



        {{-- ===================== ACTION DECISION ===================== --}}
        <div class="cardBox mb-3">
            <h5 class="fs-6 mb-3">Action Decision</h5>

            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Send a Reply Only?</label>

                    <div class="d-flex customRadioGroup gap-3">
                        <div>
                            <input type="radio" id="yesradioLabel" name="reply_only" wire:model.live="reply_only"
                                value="1" class="d-none">
                            <label for="yesradioLabel">
                                Yes
                            </label>
                        </div>
                        <div>
                            <input type="radio" id="noradioLabel" name="reply_only" wire:model.live="reply_only"
                                value="0" class="d-none">
                            <label for="noradioLabel">
                                No
                            </label>
                        </div>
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

            @if (!$reply_only)
                <div class="notify-card surveyForm p-3">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <h6 class="fw-semibold fs-7 mb-3">Notification to Support Team</h6>

                            {{-- Initiation --}}
                            <div class="border rounded p-2 mb-2">
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="support_initiation_check" class="form-check-input m-0"
                                        wire:model.live="notifications.support_initiation">
                                    <label for="support_initiation_check" class="fw-medium fs-8 mb-0">On
                                        Initiation</label>
                                </div>
                                @if ($notifications['support_initiation'])
                                    <select class="form-select mt-3"
                                        wire:model="notifications.support_initiation_template">
                                        <option value="">Select email template</option>
                                        @foreach ($emailTemplate as $template)
                                            <option value="{{ $template->id }}">{{ $template->name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>

                            {{-- Closure --}}
                            <div class="border rounded p-2">
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="support_closure_check" class="form-check-input m-0"
                                        wire:model.live="notifications.support_closure">
                                    <label for="support_closure_check" class="fw-medium fs-8 mb-0">On Closure</label>
                                </div>
                                @if ($notifications['support_closure'])
                                    <select class="form-select mt-3"
                                        wire:model="notifications.support_closure_template">
                                        <option value="">Select email template</option>
                                        @foreach ($emailTemplate as $template)
                                            <option value="{{ $template->id }}">{{ $template->name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>

                            <div class="fs-8 text-muted mt-2">
                                Defines when the support team receives notification.
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6 class="fw-semibold fs-7 mb-3">Notification to Customer</h6>

                            {{-- Initiation --}}
                            <div class="border rounded p-2 mb-2">
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="customer_initiation_check"
                                        class="form-check-input m-0"
                                        wire:model.live="notifications.customer_initiation">
                                    <label for="customer_initiation_check" class="fw-medium fs-8 mb-0">On
                                        Initiation</label>
                                </div>
                                @if ($notifications['customer_initiation'])
                                    <select class="form-select mt-3"
                                        wire:model="notifications.customer_initiation_template">
                                        <option value="">Select email template</option>
                                        @foreach ($emailTemplate as $template)
                                            <option value="{{ $template->id }}">{{ $template->name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>

                            {{-- Closure --}}
                            <div class="border rounded p-2">
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="customer_closure_check" class="form-check-input m-0"
                                        wire:model.live="notifications.customer_closure">
                                    <label for="customer_closure_check" class="fw-medium fs-8 mb-0">On Closure</label>
                                </div>
                                @if ($notifications['customer_closure'])
                                    <select class="form-select mt-3"
                                        wire:model="notifications.customer_closure_template">
                                        <option value="">Select email template</option>
                                        @foreach ($emailTemplate as $template)
                                            <option value="{{ $template->id }}">{{ $template->name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>

                            <div class="fs-8 text-muted mt-2">
                                Defines when the customer receives notification.
                            </div>
                        </div>

                    </div>
                </div>
            @endif

            @if ($reply_only)
                <div class="notify-card surveyForm p-3">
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
