@extends('layouts.survey-app')

@section('content')
    <livewire:action-planning :id="$decodeId" />
@endsection
