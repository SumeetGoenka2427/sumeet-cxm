@extends('layouts.survey-app')

@section('content')
    <livewire:dashboard.customer-vocs :campaign_id="$campaignId" />
@endsection
