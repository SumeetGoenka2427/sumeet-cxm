<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Survey CXM - QDegrees</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.2/themes/smoothness/jquery-ui.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <link href="{{ asset('dashboard-css/story/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('dashboard-css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard-css/story/slick.css') }}" rel="stylesheet" />
    <link href="{{ asset('dashboard-css/story/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('dashboard-css/story/quad-style.css') }}" rel="stylesheet" />
    <link href="{{ asset('dashboard-css/story/loyalty-style.css') }}" rel="stylesheet" />
    <link href="{{ asset('dashboard-css/story/heatmap-style.css') }}" rel="stylesheet" />
    <link href="{{ asset('dashboard-css/story/360-style.css') }}" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.7.6/lottie.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/ui/1.11.2/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/highcharts-more.js"></script>
    <script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/slick.min.js') }}"></script>
</head>

<body>

    <header class="mainHeader">
        <div class="container-fluid">
            <figure class="mb-0">
                <img src="{{ asset('dashboard-img/logo.svg') }}" alt="Logo" style="width: 90px; height: auto;">
            </figure>
        </div>
    </header>

    @include('demo.sidebar')

    <div class="dashboardMain">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    @if (!request()->routeIs('ai.index'))
        <div class="ai-chat-container">
            <div class="ai-chat-float" onclick="window.location.href='{{ route('ai.index') }}'">
                <div class="ai-chat-bubble">
                    <lottie-player src="{{ asset('dashboard-img/ai-robot-chatbot.json') }}" background="transparent"
                        speed="1" style="width: 60px; height: 60px;" loop autoplay></lottie-player>
                </div>
                <div class="ai-chat-tooltip">
                    <div class="ai-chat-heading">QDex AI</div>
                    <div class="ai-chat-subtext">Ask me anything</div>
                </div>
            </div>
        </div>
    @endif

    @livewireScripts
    @stack('scripts')

</body>

</html>
