@extends('layouts.survey-app')

@section('content')
    <livewire:survey.qr-code :surveyId="$surveyId" />
@endsection
