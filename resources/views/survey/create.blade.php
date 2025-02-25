@extends('layouts.survey-app')

@section('content')
    <livewire:survey.create-survey :surveyId="$surveyId" />
@endsection
