<div class="container">
    @livewire('survey.survey-sidebar')

    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')

        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="fs-5 mb-0">Channel Settings</h2>
                <p class="mb-0 fs-8">
                    Configure SMS and Email delivery providers, credentials, and sender identity.
                </p>
            </div>
        </div>

        <div class="d-flex mb-3">
            <button class="btn btn-sm justify-content-center {{ $activeTab == 'sms' ? 'btn-primary' : 'btn-light' }}"
                wire:click="$set('activeTab','sms')">
                SMS
            </button>

            <button
                class="btn btn-sm justify-content-center ms-2 {{ $activeTab == 'email' ? 'btn-primary' : 'btn-light' }}"
                wire:click="$set('activeTab','email')">
                Email
            </button>
            <button
                class="btn btn-sm justify-content-center ms-2 {{ $activeTab == 'whatsapp' ? 'btn-primary' : 'btn-light' }}"
                wire:click="$set('activeTab','whatsapp')">
                WhatsApp
            </button>
        </div>

        <div class="row px-lg-1">
            <div class="col-lg-8 px-lg-2 surveyForm mb-3">

                @if ($activeTab === 'sms')
                    <div>

                        <div class="cardBox mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fs-6 fw-semibold text-capitalize mb-0">SMS Provider Configuration</h5>

                                <a href="{{ route('template-configurations') }}" class="btn btn-sm btn-primary">
                                    Manage Templates
                                </a>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">SMS Provider</label>

                                <select class="form-select" wire:model.live="sms_provider">
                                    <option value="">Select Provider</option>

                                    @foreach ($smsProviders as $key => $name)
                                        <option value="{{ $key }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            @foreach ($this->getSmsFields() as $field)
                                <div class="mb-2">
                                    <label class="form-label text-capitalize">
                                        {{ str_replace('_', ' ', $field) }}
                                    </label>

                                    <input type="text" class="form-control"
                                        wire:model="sms_credentials.{{ $field }}">
                                </div>
                            @endforeach
                        </div>

                        <div class="cardBox mb-3">
                            <h5 class="fs-6 fw-semibold text-capitalize mb-3">Sender Identity</h5>

                            <div class="mb-3">
                                <label class="form-label">Sender ID</label>
                                <input type="text" maxlength="6" class="form-control" wire:model="sender_id">
                                <small class="text-muted">Max 6 characters (India DLT)</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">DLT Entity ID</label>
                                <input type="text" class="form-control" wire:model="dlt_entity_id">
                            </div>
                        </div>

                    </div>
                @endif

                @if ($activeTab === 'email')
                    <div>

                        <div class="cardBox mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Email Provider Configuration</h5>

                                <a href="{{ route('template-configurations') }}" class="btn btn-sm btn-primary">
                                    Manage Templates
                                </a>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email Provider</label>

                                <select class="form-select" wire:model.live="email_provider">
                                    <option value="">Select Provider</option>

                                    @foreach ($emailProviders as $key => $name)
                                        <option value="{{ $key }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            @foreach ($this->getEmailFields() as $field)
                                <div class="mb-2">
                                    <label class="form-label text-capitalize">
                                        {{ str_replace('_', ' ', $field) }}
                                    </label>

                                    <input type="text" class="form-control"
                                        wire:model="email_credentials.{{ $field }}">
                                </div>
                            @endforeach
                        </div>

                        <div class="cardBox mb-3">
                            <h5 class="fs-6 fw-semibold text-capitalize mb-3">Email Identity</h5>

                            <div class="mb-3">
                                <label class="form-label">From Email</label>
                                <input type="email" class="form-control" wire:model="from_email">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">From Name</label>
                                <input type="text" class="form-control" wire:model="from_name">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">AWS Region</label>
                                <input type="text" class="form-control" wire:model="region" placeholder="ap-south-1">
                            </div>
                        </div>

                    </div>
                @endif
                @if ($activeTab === 'whatsapp')
                    <div>

                        <div class="cardBox mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fs-6 fw-semibold text-capitalize mb-0">WhatsApp Provider Configuration</h5>

                                <a href="{{ route('template-configurations') }}" class="btn btn-sm btn-primary">
                                    Manage Templates
                                </a>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">WhatsApp Provider</label>

                                <select class="form-select" wire:model.live="whatsapp_provider">
                                    <option value="">Select Provider</option>

                                    @foreach ($whatsappProviders as $key => $name)
                                        <option value="{{ $key }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            @foreach ($this->getWhatsAppFields() as $field)
                                <div class="mb-2">
                                    <label class="form-label text-capitalize">
                                        {{ str_replace('_', ' ', $field) }}
                                    </label>

                                    <input type="text" class="form-control"
                                        wire:model="whatsapp_credentials.{{ $field }}">
                                </div>
                            @endforeach
                        </div>

                        <div class="cardBox mb-3">
                            <h5 class="fs-6 fw-semibold text-capitalize mb-3">WhatsApp Identity</h5>

                            <div class="mb-3">
                                <label class="form-label">From WhatsApp</label>
                                <input type="email" class="form-control" wire:model="from_email">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">From Name</label>
                                <input type="text" class="form-control" wire:model="from_name">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">AWS Region</label>
                                <input type="text" class="form-control" wire:model="region"
                                    placeholder="ap-south-1">
                            </div>
                        </div>

                    </div>
                @endif
                <div class="text-center">
                    <button class="btn btn-primary mx-auto" wire:click="save">
                        Save Settings
                    </button>
                </div>

                @if (session()->has('success'))
                    <div class="alert alert-success mt-2">
                        {{ session('success') }}
                    </div>
                @endif

            </div>

            <div class="col-lg-4 px-lg-2">
                <div class="cardBox mb-3">
                    <div class="mb-3">
                        <h6 class="fs-6 fw-semibold mb-0">Quick Compliance Tips</h6>
                        <small class="text-muted">Best practices for SMS delivery</small>
                    </div>

                    <div class="card-body">
                        <div class="tipItem">
                            <div class="checkIcon"><i class="bi bi-check"></i></div>
                            <div>Sender ID must match your DLT registration exactly.</div>
                        </div>
                        <div class="tipItem">
                            <div class="checkIcon"><i class="bi bi-check"></i></div>
                            <div>Template must be pre-approved on the DLT portal.</div>
                        </div>
                        <div class="tipItem">
                            <div class="checkIcon"><i class="bi bi-check"></i></div>
                            <div>Include opt-out like <b>STOP</b>.</div>
                        </div>
                        <div class="tipItem">
                            <div class="checkIcon"><i class="bi bi-check"></i></div>
                            <div>Avoid 9 PM – 9 AM sending.</div>
                        </div>
                        <div class="tipItem">
                            <div class="warningIcon"><i class="bi bi-exclamation-triangle"></i></div>
                            <div>Promotional SMS restricted on holidays.</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
