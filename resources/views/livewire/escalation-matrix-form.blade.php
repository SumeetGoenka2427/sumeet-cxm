<div>
    <div class="container">
        @livewire('survey.survey-sidebar')

        ```
        <div class="dashboardMain mainSection">

            @include('layouts.survey-nav-header')

            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="cardBox mb-3">

                <h5 class="fs-6 mb-3">Escalation Matrix</h5>

                @foreach ($escalations as $i => $esc)
                    <div class="escalation-card mb-4">

                        <div class="d-flex justify-content-between mb-4">

                            <div class="d-flex align-items-center gap-3">
                                <div class="step-circle">{{ $esc['level_number'] ?? $i + 1 }}</div>
                                <h5 class="mb-0">
                                    {{ $esc['name'] ?: '' }} Escalation
                                </h5>
                            </div>

                            <div>

                                <span class="badge {{ $esc['status'] ? 'bg-success' : 'bg-secondary' }} me-2">
                                    {{ $esc['status'] ? 'Active' : 'Inactive' }}
                                </span>

                                @if (count($escalations) > 1)
                                    <button wire:click="removeEscalation({{ $i }})"
                                        class="btn btn-sm btn-outline-danger">
                                        Remove
                                    </button>
                                @endif

                            </div>

                        </div>

                        <div class="row surveyForm">
                            <div class="col-6">

                                <label>Esclation Name</label>

                                <input type="text" class="form-control"
                                    wire:model.live="escalations.{{ $i }}.name">

                            </div>

                            <div class="col-md-6">

                                <label>TAT (Hours) <span class="text-danger">*</span></label>

                                <input type="number"
                                    class="form-control @error('escalations.' . $i . '.tat') is-invalid @enderror"
                                    wire:model="escalations.{{ $i }}.tat" min="1">

                                @error('escalations.' . $i . '.tat')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror

                            </div>


                            <div class="col-md-6">

                                <label>Escalate To <span class="text-danger">*</span></label>

                                <select
                                    class="form-select @error('escalations.' . $i . '.escalate_to') is-invalid @enderror"
                                    wire:model="escalations.{{ $i }}.escalate_to">

                                    <option value="">Select User</option>

                                    @foreach ($users as $userId => $userName)
                                        <option value="{{ $userId }}">{{ $userName }}</option>
                                    @endforeach

                                </select>
                                @error('escalations.' . $i . '.escalate_to')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror

                            </div>


                            <div class="col-md-6">

                                <label>Email Template</label>

                                <select class="form-select" wire:model="escalations.{{ $i }}.template">

                                    <option value="">Select Template</option>

                                    @foreach ($alertTemplate as $templateId => $templateName)
                                        <option value="{{ $templateId }}">{{ $templateName }}</option>
                                    @endforeach

                                </select>

                            </div>

                            <div class="col-md-12">

                                <label>CC Recipients</label>

                                <div class="form-control h-auto recipientsInput d-flex flex-wrap gap-2"
                                    style="min-height:38px;">

                                    @foreach ($esc['cc'] as $ccIndex => $email)
                                        <span class="cc-chip">

                                            {{ $email }}

                                            <span style="cursor:pointer"
                                                wire:click="removeCc({{ $i }}, {{ $ccIndex }})">
                                                ✕
                                            </span>

                                        </span>
                                    @endforeach

                                    <input type="email" class="border-0 flex-grow-1"
                                        style="outline:none; min-width:150px" placeholder="Add CC"
                                        wire:model="escalations.{{ $i }}.cc_input"
                                        wire:keydown.enter="addCc({{ $i }})">

                                </div>

                                <small class="text-muted">
                                    Press Enter to add email
                                </small>

                            </div>



                        </div>

                    </div>
                @endforeach


                <button wire:click="addEscalation" class="mt-2 addEscalationBtn" type="button">

                    + Add Escalation Level

                </button>


                <div class="text-end mt-3">

                    <button wire:click="save" class="btn orangeBtn">

                        Save

                    </button>

                </div>

            </div>

        </div>
    </div>

</div>
