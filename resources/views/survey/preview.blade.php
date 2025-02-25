@extends('layouts.survey-app')

@section('content')
    <livewire:survey.survey-preview :surveyId="$surveyId" />
@endsection
