<div class="container">

    @livewire('survey.survey-sidebar')

    <div class="dashboardMain mainSection">

        @include('layouts.survey-nav-header')

        <h5>
            {{ $editId
                ? 'Edit ' . strtoupper($channel_type) . ' Template'
                : 'Create ' . strtoupper($channel_type) . ' Template' }}
        </h5>


        <div class="row mb-3 align-items-end">

            <!-- Channel Type -->
            <div class="col-md-2">
                <label class="form-label">Channel</label>
                <select class="form-select" wire:model.live="channel_type">
                    <option value="sms">SMS</option>
                    <option value="email">Email</option>
                </select>
            </div>

            <!-- Provider -->
            <div class="col-md-3">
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

            <!-- Survey -->
            <div class="col-md-5">
                <label class="form-label">Select Survey</label>
                <select class="form-select" wire:model="survey_id" wire:change="surveyChanged">
                    <option value="">Select Survey</option>

                    @foreach ($surveys as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Back Button -->
            <div class="col-md-2 text-end">
                <a href="{{ route('channel-configurations') }}" class="btn btn-dark border">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            </div>

        </div>

        @if ($survey_id)

            <input type="text" class="form-control mb-2" placeholder="Template Name" wire:model="template_name">

            <input type="text" class="form-control mb-2"
                placeholder="{{ $channel_type === 'sms' ? 'DLT Template ID' : 'SES Template Name / ID' }}"
                wire:model="external_template_id">
            <textarea class="form-control mb-3" placeholder="Hi {name}, your product {ProductCode}" wire:model.live="message"></textarea>

            <h6>Variable Mapping</h6>
            @foreach ($variables as $var)
                @continue($var === '{$link}')
                @php
                    $safeVar = preg_replace('/[^a-zA-Z0-9_]/', '_', $var);
                @endphp

                <div class="border p-2 mb-2" wire:key="var-{{ $safeVar }}">
                    <strong>{{ $var }}</strong>

                    <select wire:model.live="variableMapping.{{ $safeVar }}.type" class="form-select mb-1">

                        <option value="">Select Type</option>
                        <option value="meta">Metadata</option>
                        <option value="static">Static</option>
                    </select>

                    @if (($variableMapping[$safeVar]['type'] ?? '') === 'meta')
                        <select wire:model="variableMapping.{{ $safeVar }}.value" class="form-select">

                            <option value="">Select Field</option>

                            @foreach ($metadataFields as $field)
                                <option value="{{ $field }}">{{ $field }}</option>
                            @endforeach
                        </select>
                    @endif

                    @if (($variableMapping[$safeVar]['type'] ?? '') === 'static')
                        <input type="text" class="form-control"
                            wire:model="variableMapping.{{ $safeVar }}.value">
                    @endif

                </div>
            @endforeach

            <button class="btn btn-primary mt-2" wire:click="save">
                {{ $editId ? 'Update Template' : 'Save Template' }}
            </button>

        @endif

        <hr>

        <h5>Saved Templates</h5>

        <div class="table-responsive tableDiv2">
            <table class="table theme-table">
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Channel</th>
                    <th class="text-center">Survey</th>
                    <th class="text-center">Name</th>
                    <th class="text-center">Template ID</th>
                    <th class="text-center">Message</th>
                    <th class="text-center" width="150">Action</th>
                </tr>
                </thead>

                <tbody>
                    @forelse ($templates as $template)
                        <tr wire:key="template-{{ $template->id }}">

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="badge bg-info text-dark text-uppercase">
                                    {{ $template->channel_type }}
                                </span>
                            </td>

                            <td>{{ $template->survey->name ?? '-' }}</td>

                            <td>{{ $template->template_name }}</td>

                            <td>{{ $template->external_template_id }}</td>

                            <td>{{ \Illuminate\Support\Str::limit($template->message, 50) }}</td>

                            <td>
                                <button class="btn btn-sm btn-warning" wire:click="edit({{ $template->id }})">
                                    Edit
                                </button>

                                <button class="btn btn-sm btn-danger" wire:click="delete({{ $template->id }})"
                                    onclick="confirm('Are you sure?') || event.stopImmediatePropagation()">
                                    Delete
                                </button>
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
