@extends('demo.app')

@section('content')
    @php
        $client = auth()->user();
    @endphp

    <div class="{{ $client ? 'dashboardMain' : 'd-flex justify-content-center align-items-center min-vh-100' }}"
        style="padding-top: 80px">
        <div class="container">

            <div class="card shadow-sm p-4">
                <h3 class="fw-semibold fs-5 mb-3">Raise a Support Ticket</h3>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <p class="text-muted mb-4">
                    Need assistance? Fill out the form below to raise a support ticket, and our team will get back to you as
                    soon as possible.
                </p>

                <form action="{{ route('ticket.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="issue_type" class="form-label">Issue Type</label>
                            <select name="issue_type" id="issue_type" class="form-select" required>
                                <option value="" disabled selected>Select Issue Type</option>
                                <option value="technical">Technical</option>
                                <option value="billing">Billing</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="priority_level" class="form-label">Priority Level</label>
                            <select name="priority_level" id="priority_level" class="form-select" required>
                                <option value="" disabled selected>Select Priority Level</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" name="subject" id="subject" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="client_email" class="form-label">Email
                                @if (!$client)
                                    <span class="text-danger">*</span>
                                @endif
                            </label>
                            <input type="email" name="client_email" id="client_email" class="form-control"
                                value="{{ $client ? $client->email : '' }}" {{ $client ? 'readonly' : 'required' }}>
                        </div>

                        <div class="col-12">
                            <label for="issue_details" class="form-label">Issue Details</label>
                            <textarea name="issue_details" id="issue_details" class="form-control" rows="5" required></textarea>
                        </div>

                        <div class="col-12 text-center mt-3">
                            <button type="submit" class="btn btn-primary px-4">Submit Ticket</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection
