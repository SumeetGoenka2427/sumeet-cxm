<!DOCTYPE html>
<html>
<head>
    <title>Error</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="alert alert-danger shadow-sm">
        <h4 class="mb-2">Something went wrong!</h4>
        <p class="mb-0">{{ session('error_message') ?? 'Unknown error occurred.' }}</p>

        <a href="{{ url()->previous() }}" class="btn btn-sm btn-secondary mt-3">Go Back</a>
    </div>
</div>

</body>
</html>
