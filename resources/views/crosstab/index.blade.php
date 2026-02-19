@extends('layouts.new-app')

@section('content')
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">

                </div>

            </div>
            <div class="cardBox mb-3">
                <h3 class="fs-6 fw-bold  mb-4">Cross Tab Analysis</h3>
                <div class=" gap-3">
                    <form action="{{ route('crosstab.generate') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <label for="row">Survey</label>
                                <select name="survey_id" id="survey_id" class="form-select" required>
                                    <option value="" disabled selected>Select Survey</option>
                                    @foreach ($surveys as $survey)
                                        <option value="{{ $survey->id }}">{{ $survey->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="row">Row:</label>
                                <select name="row" id="row" class="form-select" required>
                                    <option value="" disabled selected>Select Row</option>
                                    <option value="cluster">Cluster</option>
                                    <option value="circle">Circle</option>
                                    <option value="sourcechannel">Source Channel</option>
                                    <option value="code"> Code</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="column">Column:</label>
                                <select name="column" id="column" class="form-select" required>
                                    <option value="" disabled selected>Select Column</option>
                                    <option value="cluster">Cluster</option>
                                    <option value="circle">Circle</option>
                                    <option value="sourcechannel">Source Channel</option>
                                    <option value="code"> Code</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-4">
                            <label for="value">Value (NPS):</label>
                            <input type="hidden" name="value" value="nps">
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn-primary">Generate Crosstab</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
