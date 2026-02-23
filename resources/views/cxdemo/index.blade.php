@extends('cxdemo.layout')

@section('content')
    <div class="entryForm">
        <h6 class="mb-3">Fill Your Details</h6>

        <form method="POST" action="{{ route('survey.start.store') }}">
            @csrf

            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Enter Your Name" required>
            </div>

            <div class="mb-3">
                <input type="tel" name="phone" id="phone" class="form-control" placeholder="Enter Your Phone"
                    maxlength="10" required>
            </div>

            <div class="mb-3">
                <select class="form-select" name="role" required>
                    <option value="" selected>Choose Your Role</option>
                    <option value="HR">HR</option>
                    <option value="Manager">Manager</option>
                    <option value="Employee">Employee</option>
                </select>
            </div>

            <div class="d-flex justify-content-between align-items-center text-center py-3 gap-2">
                <a href="{{ route('survey.skip') }}" class="btn btn-outline-secondary w-50">
                    Skip
                </a>

                <button type="submit" class="btn btn-primary w-50">
                    Next <i class="bi bi-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
@endsection
