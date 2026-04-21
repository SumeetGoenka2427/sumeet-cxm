<div>
    <div class="container">
        @livewire('survey.survey-sidebar')

        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')

            {{-- Header --}}
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span id="greeting"></span>
                </div>

                {{-- <livewire:date-filter :filters="['survey', 'monthNew', 'dateRange']" /> --}}
            </div>

            {{-- Title --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold">
                    {{ $isEdit ? 'Edit Campaign' : 'Add Campaign' }}
                </h4>
            </div>

            {{-- Flash --}}
            @if (session()->has('message'))
                <div class="alert alert-success py-2">
                    {{ session('message') }}
                </div>
            @endif

            {{-- FORM CARD --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">

                    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">
                        <div class="row g-3">

                            {{-- Campaign Name --}}
                            <div class="col-md-4">
                                <label class="form-label">Campaign Name</label>
                                <input type="text" wire:model.defer="campaign_name"
                                    class="form-control @error('campaign_name') is-invalid @enderror"
                                    placeholder="Enter campaign name">

                                @error('campaign_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Survey --}}
                            <div class="col-md-4">
                                <label class="form-label">Survey</label>
                                <select wire:model.defer="survey_id"
                                    class="form-select @error('survey_id') is-invalid @enderror">
                                    <option value="">Select Survey</option>

                                    @foreach ($surveys as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>

                                @error('survey_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-2">
                                <label class="form-label">Status</label>
                                <select wire:model.defer="status" class="form-select">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>

                            {{-- Buttons --}}
                            <div class="col-md-2 d-flex align-items-end gap-2">
                                <button class="btn btn-primary w-100">
                                    {{ $isEdit ? 'Update' : 'Add' }}
                                </button>

                                @if ($isEdit)
                                    <button type="button" wire:click="resetForm" class="btn btn-secondary w-100">
                                        Cancel
                                    </button>
                                @endif
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            {{-- LIST CARD --}}
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Campaign List</h5>

                    <div class="table-responsive tableDiv2">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Campaign</th>
                                    <th>Survey</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th width="140">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($campaigns as $index => $camp)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td class="fw-semibold">
                                            {{ $camp->campaign_name }}
                                        </td>

                                        <td>{{ $camp->survey_name }}</td>

                                        <td>
                                            <span
                                                class="badge bg-{{ $camp->status == 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($camp->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($camp->created_at)->format('d M Y') }}
                                        </td>

                                        <td>
                                            <div class="d-flex gap-2">
                                                <button wire:click="edit({{ $camp->id }})"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Edit
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">
                                            No campaigns found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
