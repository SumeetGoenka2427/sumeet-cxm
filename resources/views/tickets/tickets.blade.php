<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="dashboardMain" style="padding-top: 90px">
        <div class="container-fluid">
            <div class="cardBox">
        <h1 class="mb-4">Ticket Management</h1>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="list-group">
            @foreach ($tickets as $ticket)
                <div class="list-group-item mb-3">
                    <h3>{{ $ticket->subject }}</h3>
                    <p><strong>Issue Type:</strong> {{ $ticket->issue_type }}</p>
                    <p><strong>Priority:</strong> {{ $ticket->priority_level }}</p>
                    <p><strong>Details:</strong> {{ $ticket->issue_details }}</p>
                    <p><strong>Status:</strong> {{ $ticket->status }}</p>
                    @if ($ticket->status === 'open')
                        <form action="{{ route('admin.tickets.accept', $ticket) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-warning">Accept Ticket</button>
                        </form>
                    @endif
                    @if ($ticket->status === 'in_progress')
                        <form action="{{ route('admin.tickets.resolve', $ticket) }}" method="POST" class="d-inline">
                            @csrf
                            <textarea name="rca" class="form-control mb-2" placeholder="Root Cause Analysis" required></textarea>
                            <button type="submit" class="btn btn-success">Mark as Resolved</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    </div>
    </div>
</body>

</html>
