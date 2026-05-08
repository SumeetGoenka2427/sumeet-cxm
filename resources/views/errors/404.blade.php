<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef4fb;
            font-family: Inter, Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1f2937;
        }

        .error-wrapper {
            max-width: 900px;
            width: 100%;
            padding: 20px;
        }

        .error-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(148, 163, 184, 0.35);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .error-left {
            flex: 1;
        }

        .error-right {
            flex: 0.7;
            text-align: center;
        }

        .error-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            background: #e0ecff;
            color: #2563eb;
        }

        .error-code {
            font-size: 90px;
            font-weight: 800;
            letter-spacing: -2px;
            color: #2563eb;
            margin: 12px 0 5px 0;
            line-height: 1;
        }

        .error-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .error-desc {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .error-alert {
            border-radius: 12px;
            font-size: 13px;
            padding: 10px 14px;
        }

        .btn-theme {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 12px;
            padding: 10px 18px;
            font-size: 14px;
            transition: .2s;
        }

        .btn-theme:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.25);
        }

        .btn-outline-theme {
            border-radius: 12px;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            border: 1px solid #cbd5e1;
            color: #334155;
            background: #fff;
        }

        .btn-outline-theme:hover {
            background: #f1f5f9;
        }

        .error-illustration {
            width: 220px;
            height: 220px;
            border-radius: 18px;
            background: #e0ecff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            border: 1px solid rgba(37, 99, 235, 0.2);
        }

        .error-illustration span {
            font-size: 90px;
            font-weight: 800;
            color: #2563eb;
        }

        .footer-note {
            text-align: center;
            margin-top: 14px;
            font-size: 12px;
            color: #64748b;
        }

        @media(max-width: 768px) {
            .error-card {
                flex-direction: column;
                text-align: center;
            }

            .error-left,
            .error-right {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="error-wrapper">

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

                @if(!empty($exception?->getMessage()))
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

    </div>

</body>

</html>
