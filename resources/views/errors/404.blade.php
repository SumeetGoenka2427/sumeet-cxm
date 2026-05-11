<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>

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
            
        }

        .logo img {
            height: 55px;
        }

        .error-code {
            font-size: 90px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #f47321 !important;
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
            padding: 0 0 15px;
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
            display: inline-block;
            text-decoration: none
        }

        .btn-outline-theme {
            color: #fff !important;
            min-width: 90px;
            background: #f47321 !important;
            border-radius: 4px;
            border: none;
            font-size: 13px;
            padding: 10px 15px;
            text-align: center;
            text-decoration: none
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
        <div class="error-code">404</div>

        <!-- Title -->
        <div class="error-title">Page Not Found</div>

        <!-- Message -->
        <p class="error-text">
            The page you are looking for does not exist, or it may have been moved.
            Please check the URL or return back to dashboard.
        </p>


        {{-- @if (!empty($exception?->getMessage()))
            <div class="alert alert-danger error-alert p-3">
                <b>Error:</b> {{ $exception->getMessage() }}
            </div>
        @endif --}}

        <!-- Button -->

        <div class="d-flex gap-2 justify-content-center flex-wrap mt-3">
            <a href="{{ url('/') }}" class=" btn-home">
                Go to Dashboard
            </a>

            <a href="javascript:history.back()" class="btn-outline-theme">
                Go Back
            </a>
        </div>

    </div>

    {{-- <div class="error-wrapper">

        <div class="error-card">

            <div class="error-left">
                <div class="error-badge">
                    ⚠️ QDegrees Platform
                </div>

                <div class="error-code">404</div>

                <div class="error-title">
                    Page Not Found
                </div>

                <div class="error-desc">
                    The page you are looking for does not exist, or it may have been moved.
                    Please check the URL or return back to dashboard.
                </div>

                @if (!empty($exception?->getMessage()))
                    <div class="alert alert-danger error-alert">
                        <b>Error:</b> {{ $exception->getMessage() }}
                    </div>
                @endif

                <div class="d-flex gap-2 flex-wrap mt-3">
                    <a href="{{ url('/') }}" class="btn btn-theme">
                        Go to Dashboard
                    </a>

                    <a href="javascript:history.back()" class="btn btn-outline-theme">
                        Go Back
                    </a>
                </div>
            </div>

            <div class="error-right">
                <div class="error-illustration">
                    <span>?</span>
                </div>
            </div>

        </div>

        <div class="footer-note">
            © {{ date('Y') }} QDegrees | SurveyCXM
        </div>

    </div> --}}

</body>

</html>
