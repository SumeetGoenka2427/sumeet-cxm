@extends('layouts.new-app')
@section('content')
    <div class="dashboardMainNew">
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Roles</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="{{ route('user') }}">Users</a></li>
                                <li class="breadcrumb-item active">Roles</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <livewire:auth.roles>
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
