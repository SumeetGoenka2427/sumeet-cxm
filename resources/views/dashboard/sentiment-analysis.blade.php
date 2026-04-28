@extends('layouts.survey-app')

@section('content')
    <livewire:dashboard.sentiment-analysis :campaign_id="$campaignId" />
@endsection
