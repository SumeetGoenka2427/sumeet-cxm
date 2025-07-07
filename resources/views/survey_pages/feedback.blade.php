@extends('survey_pages.app')

@section('content')
    <div class="mainBg"
        style="background-image: url('{{ asset('survey/images/bg-vector.png') }}'); background-size: contain;">
        <div class="container">
            <div class="sectionMain">
                <div class="text-center mb-5">
                    <img src="{{ asset('survey/images/Birla-opus-logo.png') }}" width="165" class="logoHeader">
                </div>

                <form action="{{ route('survey.feedback.submit') }}" method="POST">
                    @csrf
                    <div class="surveyQuestion">
                        <strong>Any feedback or suggestions that you would like to share with us.</strong>
                        <div class="form-group mb-3 mt-4">
                            <textarea class="form-control mb-1" rows="5" name="feedback" placeholder="Enter Feedback or Suggestions"></textarea>
                            <b class="d-block text-end opacity-50 fw-medium">0/300</b>
                        </div>
                        <input type="hidden" name="survey_entry_id" value="{{ $survey_entry_id }}">
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <div class="modal fade" id="selctProfile">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h1 class="modal-title fs-6">Select Profile</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="selectRadio mx-4">
                        <li><input type="radio" name="radio" id="profileSlect1"><label
                                for="profileSlect1"><span>Consumer</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect2"><label
                                for="profileSlect2"><span>Contractor</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect3"><label
                                for="profileSlect3"><span>Painter</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect4"><label
                                for="profileSlect4"><span>Consumer</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect5"><label
                                for="profileSlect5"><span>Architecture</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect6"><label
                                for="profileSlect6"><span>Interior Designer</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect7"><label
                                for="profileSlect7"><span>Builder</span></label></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="perposeVisit">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h1 class="modal-title fs-6">Purpose of visit</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="selectRadio mx-4">
                        <li><input type="radio" name="radio" id="profileSlect01"><label
                                for="profileSlect01"><span>Purchase planned immediately</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect02"><label
                                for="profileSlect02"><span>Purchase later</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect03"><label
                                for="profileSlect03"><span>Painter</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect04"><label
                                for="profileSlect04"><span>Consumer</span></label></li>

                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
