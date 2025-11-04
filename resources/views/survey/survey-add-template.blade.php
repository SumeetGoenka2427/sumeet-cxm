@extends('layouts.survey-app')
<link href="{{ asset('survey-creation-css/survey-list.css') }}" rel="stylesheet">

@section('content')
    <livewire:survey.survey-add-template :category_id="$category_id" />
@endsection
