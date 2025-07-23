<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SurevyCXM - QDegrees</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('dashboard-css/style.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('dashboard-img/favicon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui-pro@5.9.0/dist/css/coreui.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

    <link href="{{ asset('dashboard-css/ai-style.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard-css/ai-style-2.css') }}" rel="stylesheet">
    @livewireStyles
</head>


<body>
    <header class="mainHeader">
        <div class="container-fluid">
            <figure class="mb-0">
                <img src="{{ asset('dashboard-img/logo.svg') }}" alt="" style="width: 90px; height: auto;">
            </figure>
        </div>

    </header>


    @include('demo.sidebar')


    <main>
        @yield('content')
        {{-- @include('demo.ai-analysis') --}}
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
    @stack('scripts')

</body>

</html>
