@extends('layouts.survey-app')
{{-- <link href="{{ asset('dashboard-css/survey-style.css') }}" rel="stylesheet"> --}}

@section('content')
    <livewire:survey.survey-preview :surveyId="$surveyId" />
@endsection
