<div class="container">
    @livewire('survey.survey-sidebar', ['surveyId' => $surveyId])
    <div class="dashboardMain mainSection pb-4">
        @include('layouts.survey-nav-header')
        <div class="row">
            <div class="col-md-12">
                <div class="cardBox  mb-3">
                    <h5 class="fs-6 mb-3 fw-semibold text-capitalize">Survey Defination</h5>
                    <div class="row surveyForm">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Survey Name</label>
                            <input type="text" wire:model.lazy="surveyName" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Survey Description</label>
                            <input type="text" wire:model.lazy="survey_desc" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Survey Status</label>
                            <select wire:model.lazy="status" class="form-control">
                                <option value="">Select status</option>
                                <option value="1">Active</option>
                                <option value="2">Inactive</option>
                                <option value="3">Paused</option>
                                {{-- <option value="4">Completed</option> --}}
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
