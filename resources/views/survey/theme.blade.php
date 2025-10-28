@extends('layouts.survey-app')

@section('content')
    <livewire:survey.survey-theming-form :surveyId="$surveyId" />
@endsection
