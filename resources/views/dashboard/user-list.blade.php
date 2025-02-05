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

    <div class="dashboardMain">
        <div class="profileHeader d-flex justify-content-between align-items-center">
            <h5 class="mb-0">User Management</h5>
            <a href="#" class="btn wiseNps mb-3">+ Add User</a>
        </div>

        <div class="container-fluid">
            <div class="Survey_trigger_Total">
                <div class="boxDiv">
                    <div class="cardBox mb-3">
                        <div class="borderRight py-2">
                            <h6 class="boxTitle uploadFileTitle text-black m-0">User List</h6>
                        </div>
                        <div class="table-responsive tableDiv">
                            <table class="table" id="userTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>John Doe</td>
                                        <td>johndoe@example.com</td>
                                        <td>Admin</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                        <td>
                                            <a href="#" class="btn btn-warning btn-sm">Edit</a>
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Jane Smith</td>
                                        <td>janesmith@example.com</td>
                                        <td>Editor</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                        <td>
                                            <a href="#" class="btn btn-warning btn-sm">Edit</a>
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Robert Johnson</td>
                                        <td>robertj@example.com</td>
                                        <td>Viewer</td>
                                        <td><span class="badge bg-danger">Inactive</span></td>
                                        <td>
                                            <a href="#" class="btn btn-warning btn-sm">Edit</a>
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Emily Davis</td>
                                        <td>emilyd@example.com</td>
                                        <td>Admin</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                        <td>
                                            <a href="#" class="btn btn-warning btn-sm">Edit</a>
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>Michael Brown</td>
                                        <td>michaelb@example.com</td>
                                        <td>Editor</td>
                                        <td><span class="badge bg-danger">Inactive</span></td>
                                        <td>
                                            <a href="#" class="btn btn-warning btn-sm">Edit</a>
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#userTable').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        });
    </script>
@endpush
