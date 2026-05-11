<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #edf2f9;
            color: #5e6e82;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-box {
            max-width: 700px;
            width: 100%;
            text-align: center;
            padding: 40px 25px;
        }

        .logo img {
            height: 55px;
            margin-bottom: 15px;
        }

        .error-code {
            font-size: 90px;
            font-weight: 800;
            letter-spacing: 2px;
            color:#f47321 !important;
            margin-bottom: 10px;
        }

        .error-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #000
        }

        .error-text {
            font-size: 15px;
            margin-bottom: 25px;
        }

        .error-details {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding:0 0 15px;
            border-radius: 10px;
            font-size: 14px;
            margin-top: 15px;
        }

        .btn-home {
            font-size: 14px;
            color: #fff;
            min-width: 90px;
            background: #004182 !important;
            border-radius: 4px;
            border: none;
            font-size: 13px;
            padding: 10px 15px;
        }

        .btn-home:hover {
            background: #0b5ed7;
        }
    </style>
</head>

<body>

    <div class="error-box">

        <!-- Logo -->
        <div class="logo">
            <img src="{{ asset('dashboard-img/logo-old.svg') }}" alt="Logo" width="150">
        </div>

        <!-- Error Code -->
        <div class="error-code">500</div>

        <!-- Title -->
        <div class="error-title">Internal Server Error</div>

        <!-- Message -->
        <p class="error-text">
            Something went wrong on our side. Please try again later or contact support if the issue continues.
        </p>

        <!-- Exception Message -->
        @if (!empty($exception->getMessage()))
            <div class="error-details">
                {{ $exception->getMessage() }}
            </div>
        @endif

        <!-- Button -->
        <a href="{{ url('/') }}" class="btn btn-sm justify-content-center ms-2 mt-2 btn-home">
            Go Back Home
        </a>

    </div>

</body>

</html>
