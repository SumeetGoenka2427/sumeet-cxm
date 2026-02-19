@extends('layouts.new-app')
@section('content')
    <style>
        .dataTables_filter {
            margin-bottom: 16px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #d7d7d7;
            border-radius: 3px;
            padding: 5px;
            background-color: transparent;
            margin-left: 3px;
            max-width: 360px;
            width: 360px;
            height: 40px;
            margin-left: 10px !important;
        }

        table th:nth-child(1),
        table td:nth-child(1) {
            width: 50px;
            text-align: center;
        }
    </style>
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="profileHeader position-sticky mb-3">
                <div class="d-flex align-items-center gap-2">

                </div>
                <livewire:date-filter :filters="['survey', 'year', 'month']" />
            </div>
            <div class="Survey_trigger_Total">
                <div class="boxDiv">
                    <div class="cardBox mb-3">
                        <div class="borderRight py-2">
                            <h6 class="boxTitle uploadFileTitle text-black m-0">NPS Search</h6>
                        </div>
                        <div class="table-responsive tableDiv">
                            <table class="table" id="myTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Phone</th>
                                        <th>Zone</th>
                                        <th>Region</th>
                                        <th>Transaction Type</th>
                                        <th>Rating</th>
                                        <th>Response Date</th>
                                        <th>View More</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>+91 9876543210</td>
                                        <td>North</td>
                                        <td>Delhi</td>
                                        <td>Purchase</td>
                                        <td>5</td>
                                        <td>2025-01-31</td>
                                        <td><a href="#" class="btn btn-primary btn-sm">View</a></td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>+91 8765432109</td>
                                        <td>South</td>
                                        <td>Bangalore</td>
                                        <td>Service</td>
                                        <td>4</td>
                                        <td>2025-01-30</td>
                                        <td><a href="#" class="btn btn-primary btn-sm">View</a></td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>+91 7654321098</td>
                                        <td>West</td>
                                        <td>Mumbai</td>
                                        <td>Support</td>
                                        <td>3</td>
                                        <td>2025-01-29</td>
                                        <td><a href="#" class="btn btn-primary btn-sm">View</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#myTable').DataTable({
                    responsive: true,
                    dom: 'Bfrtip', // Enables buttons for export/print
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ]
                });
            });
        </script>
    @endpush
@endsection
