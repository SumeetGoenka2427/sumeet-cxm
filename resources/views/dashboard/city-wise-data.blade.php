@extends('layouts.new-app')

@section('content')
    <livewire:city-wise-data :stateName="$state" />
@endsection
