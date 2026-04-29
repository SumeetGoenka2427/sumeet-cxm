@extends('layouts.survey-app')

@section('content')
    <livewire:ticket :campaign_id="$campaignId" />

@endsection
