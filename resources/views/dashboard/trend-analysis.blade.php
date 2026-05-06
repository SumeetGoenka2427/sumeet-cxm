@extends('layouts.survey-app')

@section('content')
    <livewire:dashboard.trend-analysis :campaign_id="$campaignId" />
@endsection
