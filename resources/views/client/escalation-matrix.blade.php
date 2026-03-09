@extends('layouts.survey-app')

@section('content')
    <livewire:escalation-matrix-form :teamId="$teamId" :escId="$escId" />
@endsection
