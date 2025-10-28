@extends('layouts.survey-app')

@section('content')
    <livewire:survey.survey-behavior-form :surveyId="$surveyId" />
@endsection
