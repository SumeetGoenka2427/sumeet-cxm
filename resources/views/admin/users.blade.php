@extends('demo.app')
@section('content')
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="d-flex align-items-center justify-content-between gap-2 mt-2 mb-3">
                <h1 class="section-title mb-0 fs-4">Users</h1>
                <ol class="breadcrumb float-sm-right mb-0">
                    <li class="breadcrumb-item active">Users</li>
                    <li class="breadcrumb-item"><a href="{{ route('role') }}">Roles</a></li>
                </ol>
            </div>
                <livewire:auth.users>
        </div>
    </div>
    <script>
        $(function() {
            var __global = {};
            __global.checked = false;
            $(document).on('change', '.checkAll', function() {
                var isChecked = $(this).prop('checked');
                $(this).parent('td').parent('tr').find('input[type=checkbox]').each((k, v) => {
                    $(v).prop('checked', isChecked);
                });
            });
            $(document).on('click', '.clearPermissionForm', function() {
                __global.checked = false;
                $('input[type=checkbox]').each((k, v) => {
                    $(v).prop('checked', false);
                });
            });
            $(document).on('change', '.globalCheck', function() {
                __global.checked = !__global.checked;
                $('input[type=checkbox]').each((k, v) => {
                    $(v).prop('checked', !__global.checked);
                });
            });
            $(document).on('change', '.section-check', function() {
                var search = $(this).data('check');
                var isChecked = $(this).prop('checked');
                $('input[type=checkbox]').each((k, v) => {
                    if ($(v).data('check') == search) {
                        $(v).prop('checked', isChecked);
                    }
                });
            });
        });
    </script>
@endsection
