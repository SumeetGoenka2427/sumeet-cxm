@extends('layouts.survey-app')

@section('content')
    <livewire:survey.survey-type :surveyId="$surveyId" />
@endsection
