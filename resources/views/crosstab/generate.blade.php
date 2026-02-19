@extends('layouts.new-app')

@section('content')
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">

                </div>

            </div>
            <div class="cardBox mb-3">
                <div class="col-md-12 px-md-2">
                    <div class="d-flex justify-content-between align-atems-center mb-3">
                        <h3 class="fs-6 fw-bold m-0 p-0">Cross Tabulation Overview</h3>
                        <a href="{{ route('crosstab') }}" class="btn-primary d-inline">Cross Tab Analysis</a>
                    </div>

                    <div class="table-responsive tableDiv">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>{{ ucfirst($row) }}</th>
                                    @foreach ($columns as $col)
                                        <th>{{ $col }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($crosstab as $rowKey => $rowData)
                                    <tr>
                                        <td>{{ $rowKey }}</td>
                                        @foreach ($columns as $col)
                                            <td>{{ $rowData[$col] ?? 0 }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
