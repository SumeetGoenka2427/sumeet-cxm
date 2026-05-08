@extends('layouts.survey-app')

@section('content')
    <livewire:filter-summary :campaign_id="$campaignId" />
@endsection
