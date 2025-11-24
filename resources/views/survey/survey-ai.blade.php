@extends('layouts.survey-app')
<link href="{{ asset('survey-creation-css/survey-list.css') }}" rel="stylesheet">
<link href="{{ asset('survey-creation-css/ai-chat-style.css') }}" rel="stylesheet">
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
@section('content')
    <livewire:survey.survey-ai />
@endsection
