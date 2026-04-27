@extends('layouts.survey-app')

@section('content')
    <livewire:dashboard.dashboard-snapshot :campaign_id="$campaignId" />
@endsection
