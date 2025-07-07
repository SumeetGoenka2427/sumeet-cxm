@extends('survey_pages.app')

@section('content')
    <div class="mainBg"
        style="background-image: url('{{ asset('survey/images/bg-vector.png') }}'); background-size: contain;">
        <div class="container">
            <div class="sectionMain">
                <div class="text-center mb-5">
                    <img src="{{ asset('survey/images/Birla-opus-logo.png') }}" width="165" class="logoHeader">
                </div>
                <div class="surveyQuestion text-center">
                    <lottie-player src="images/painting-works.json" autoplay="" loop=""
                        style="height: 300px; width: 300px;margin: auto;padding-bottom: 30px;"
                        background="transparent"></lottie-player>
                    <h3>Thank You !</h3>
                    <strong class="mx-5 text-black fw-medium d-block"> We are so grateful for your Feedback. This will
                        help
                        us in creating a better experience for you.</strong>
                </div>
            </div>
        </div>
    </div>
@endsection
