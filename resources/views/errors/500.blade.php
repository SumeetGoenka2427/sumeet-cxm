<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #232e3c;
            color: #fff;
            font-family: Arial, sans-serif;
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
            margin-bottom: 25px;
        }

        .error-code {
            font-size: 90px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #ff4d4f;
            margin-bottom: 10px;
        }

        .error-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .error-text {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 25px;
        }

        .error-details {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
            margin-top: 15px;
        }

        .btn-home {
            background: #0d6efd;
            border: none;
            padding: 10px 22px;
            border-radius: 10px;
            font-weight: 600;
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
            <img src="https://surevycxm-main.dev/dashboard-img/logo-old.svg" alt="Logo">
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
        @if(!empty($exception->getMessage()))
            <div class="error-details">
                {{ $exception->getMessage() }}
            </div>
        @endif

        <!-- Button -->
        <a href="{{ url('/') }}" class="btn btn-sm justify-content-center ms-2 mt-2 btn-light">
            Go Back Home
        </a>

    </div>

</body>

</html>
