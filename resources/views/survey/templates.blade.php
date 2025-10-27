@extends('layouts.survey-app')
<link href="{{ asset('survey-creation-css/survey-list.css') }}" rel="stylesheet">

@section('content')
    <livewire:survey.template-browser />
@endsection
