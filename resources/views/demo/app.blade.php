<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SurevyCXM - @yield('title')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS (Latest) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (Latest) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- jQuery UI CSS -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/smoothness/jquery-ui.css">

    <!-- Daterangepicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">

    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- CoreUI Pro (optional) -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui-pro@5.9.0/dist/css/coreui.min.css" rel="stylesheet"> --}}

    <!-- App Custom CSS -->
    <link href="{{ asset('dashboard-css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard-css/ai-style.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard-css/ai-style-2.css') }}" rel="stylesheet">


    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('dashboard-img/favicon.png') }}">

    <!-- JS Libraries (latest and non-duplicate) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <!-- Charts -->
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/highcharts-more.js"></script>
    <script src="https://code.highcharts.com/modules/solid-gauge.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Lottie Animation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.7.6/lottie.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

    <!-- Slick Carousel -->
    <script src="{{ asset('js/slick.min.js') }}"></script>

    @livewireStyles
</head>



<body>
    {{-- @include('demo.navbar') --}}
   <main>
        @yield('content')
        @php
            $questions = getNpsAnalysisData();
        @endphp
        @if (is_array($questions) || is_object($questions))
            @include('demo.ai-analysis')
        @endif
    </main>

    <!-- AI Chat Floating Button -->
    @if (!request()->routeIs('ai.index'))
        <div class="ai-chat-container">
            <div class="ai-chat-float" onclick="window.location.href='{{ route('ai.index') }}'">
                <div class="ai-chat-bubble">
                    <lottie-player src="{{ asset('dashboard-img/ai-robot-chatbot.json') }}" background="transparent"
                        speed="1" style="width: 60px; height: 60px;" loop autoplay>
                    </lottie-player>
                </div>
                <div class="ai-chat-tooltip">
                    <div class="ai-chat-heading">QDex AI</div>
                    <div class="ai-chat-subtext">Ask me anything</div>
                </div>
            </div>
        </div>
    @endif

    <style>

    </style>

    @livewireScripts
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const sidebarToggle = document.getElementById("sidebarToggle");
            const bodyEl = document.body;

            const themes = ["invertedsidebar", "transparentside", "cardsidebar", "vibrantsidebar"];

            // 🔹 Set default theme
            themes.forEach(t => bodyEl.classList.remove(t));
            bodyEl.classList.add("invertedsidebar");


            if (sidebarToggle) {
                sidebarToggle.addEventListener("click", function() {
                    bodyEl.classList.toggle("siderbar-open");
                });
            }

            themes.forEach(themeId => {
                const btn = document.getElementById(themeId);

                if (btn) {
                    btn.addEventListener("click", function() {
                        themes.forEach(t => bodyEl.classList.remove(t));
                        bodyEl.classList.add(themeId);
                    });
                }
            });

        });
    </script>
    @stack('scripts')

</body>

</html>
