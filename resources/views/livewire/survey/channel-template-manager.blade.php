<div class="container">
    @livewire('survey.survey-sidebar')

    <div class="dashboardMain mainSection">

        @include('layouts.survey-nav-header')
        <div class="cardBox surveyForm mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fs-6 fw-semibold text-capitalize">
                    {{ $editId
                        ? 'Edit ' . strtoupper($channel_type) . ' Template'
                        : 'Create ' . strtoupper($channel_type) . ' Template' }}
                </h5>
                <a href="{{ route('channel-configurations') }}" class="btn btn-dark border btn-sm px-3">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            </div>


            <div class="row align-items-end">
                <div class="col-md-4 mb-2">
                    <label class="form-label">Channel</label>
                    <select class="form-select" wire:model.live="channel_type">
                        <option value="sms">SMS</option>
                        <option value="email">Email</option>
                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Provider</label>
                    <select class="form-select" wire:model="provider">

                        <option value="">Select Provider</option>

                        @if ($channel_type === 'sms')
                            @foreach ($smsProviders as $key => $name)
                                <option value="{{ $key }}">{{ $name }}</option>
                            @endforeach
                        @endif

                        @if ($channel_type === 'email')
                            @foreach ($emailProviders as $key => $name)
                                <option value="{{ $key }}">{{ $name }}</option>
                            @endforeach
                        @endif

                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Select Survey</label>
                    <select class="form-select" wire:model="survey_id" wire:change="surveyChanged">
                        <option value="">Select Survey</option>

                        @foreach ($surveys as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if ($survey_id)
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Template Name</label>
                        <input type="text" class="form-control mb-2" placeholder="Template Name"
                            wire:model="template_name">
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label">External Template ID</label>
                        <input type="text" class="form-control mb-2"
                            placeholder="{{ $channel_type === 'sms' ? 'DLT Template ID' : 'SES Template Name / ID' }}"
                            wire:model="external_template_id">
                    </div>

                    <div class="col-md-12 mb-2">
                        <label class="form-label">Message</label>
                        <textarea class="form-control mb-3" placeholder="Hi {name}, your product {ProductCode}" wire:model.live="message"></textarea>
                    </div>
                </div>
                @foreach ($variables as $var)
                    <h5 class="mb-0 fs-6 fw-semibold text-capitalize">Variable Mapping</h5>
                    @continue($var === '{$link}')
                    @php
                        $safeVar = preg_replace('/[^a-zA-Z0-9_]/', '_', $var);
                    @endphp

                    <div class="mb-2" wire:key="var-{{ $safeVar }}">
                        <strong class="text-black fw-medium">{{ $var }}</strong>
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <label class="form-label">Type</label>  
                                <select wire:model.live="variableMapping.{{ $safeVar }}.type"
                                    class="form-select mb-1">

                                    <option value="">Select Type</option>
                                    <option value="meta">Metadata</option>
                                    <option value="static">Static</option>
                                </select>
                            </div>
                            @if (($variableMapping[$safeVar]['type'] ?? '') === 'meta')
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Metadata Field</label>
                                    <select wire:model="variableMapping.{{ $safeVar }}.value" class="form-select">

                                        <option value="">Select Field</option>

                                        @foreach ($metadataFields as $field)
                                            <option value="{{ $field }}">{{ $field }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            @if (($variableMapping[$safeVar]['type'] ?? '') === 'static')
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Static Value</label>
                                    <input type="text" class="form-control"
                                        wire:model="variableMapping.{{ $safeVar }}.value">
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                <button class="btn btn-primary mt-2" wire:click="save">
                    {{ $editId ? 'Update Template' : 'Save Template' }}
                </button>

            @endif
        </div>
        <div class="cardBox mb-3">
            <h5 class="mb-3 fs-6 fw-semibold text-capitalize">Saved Templates</h5>

            <div class="table-responsive tableDiv2">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Channel</th>
                            <th class="text-center">Survey</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Template ID</th>
                            <th class="text-center">Message</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($templates as $template)
                            <tr wire:key="template-{{ $template->id }}">

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <span class="badge bg-info text-white text-uppercase fw-medium">
                                        {{ $template->channel_type }}
                                    </span>
                                </td>

                                <td>{{ $template->survey->name ?? '-' }}</td>

                                <td>{{ $template->template_name }}</td>

                                <td>{{ $template->external_template_id }}</td>

                                <td>{{ \Illuminate\Support\Str::limit($template->message, 50) }}</td>

                                <td>
                                    <div class="dropdown actionDropdown text-center">
                                        <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <button class="dropdown-item" wire:click="edit({{ $template->id }})">
                                                    Edit
                                                </button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item" wire:click="delete({{ $template->id }})"
                                                    onclick="confirm('Are you sure?') || event.stopImmediatePropagation()">
                                                    Delete
                                                </button>
                                            </li>
                                        </ul>
                                    </div>



                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    No templates found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
