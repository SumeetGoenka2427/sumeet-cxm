@extends('layouts.survey-app')

@section('content')
    <livewire:survey.survey-language :survey-id="$surveyId" />
@endsection
