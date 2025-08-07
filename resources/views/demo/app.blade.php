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

    <link href="{{ asset('dashboard-css/ai-style.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard-css/ai-style-2.css') }}" rel="stylesheet">

    @livewireStyles
</head>


<body>
    <header class="mainHeader">
        <div class="container-fluid">
            <figure class="mb-0">
                <img src="{{ asset('dashboard-img/logo.svg') }}" alt="" style="width: 90px; height: auto;">
                {{-- <img src="{{ asset('dashboard-img/birla-opus-logo.svg') }}" alt=""
                    style="width: 90px; height: auto;"> --}}
            </figure>
        </div>

    </header>

    <div class="sideBar">
        <div class="sideBarMenu">
            <ul class="mt-3">
                <li class="{{ request()->routeIs('summary.dashboard') ? 'current' : '' }}">
                    <a href="{{ route('summary.dashboard') }}" wire:navigate>Dashboard</a>
                </li>
                <li class="{{ request()->routeIs('demo.dashboard') ? 'current' : '' }}">
                    <a href="{{ route('demo.dashboard') }}" wire:navigate>Geographical Drilldown </a>
                </li>
                <li class="{{ request()->routeIs('sentiment.chart') ? 'current' : '' }}">
                    <a href="{{ route('sentiment.chart') }}">Category & Sentiment</a>
                </li>
                <li class="{{ request()->routeIs('demo.nps.search') ? 'current' : '' }}">
                    <a href="{{ route('demo.nps.search') }}" wire:navigate>NPS Search</a>
                </li>
                <li class="{{ request()->routeIs('regionNps') ? 'current' : '' }}">
                    <a href="{{ route('regionNps') }}">State Wise NPS </a>
                </li>
                <li class="{{ request()->routeIs('demo.crosstab') ? 'current' : '' }}">
                    <a href="{{ route('demo.crosstab') }}" wire:navigate>Crosstab</a>
                </li>
                <li class="{{ request()->routeIs('demo.quadrant') ? 'current' : '' }}">
                    <a href="{{ route('demo.quadrant') }}">Quadrant</a>
                </li>
                <li class="{{ request()->routeIs('demo.social.media.tabs') ? 'current' : '' }}">
                    <a href="{{ route('demo.social.media.tabs') }}" wire:navigate>Social Media VOC</a>
                </li>
                <li class="{{ request()->routeIs('user') ? 'current' : '' }}">
                    <a href="{{ route('user') }}" wire:navigate>User Management</a>
                </li>
                <li class="{{ request()->routeIs('ai.index') ? 'current' : '' }}">
                    <a href="{{ route('ai.index') }}" wire:navigate>Ai Analyzer</a>
                </li>
            </ul>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logoutBtn mt-4">
                    <img src="{{ asset('dashboard-img/logoutIocn.svg') }}" alt="Log Out" width="20"> Log Out
                </button>
            </form>
        </div>
    </div>

    <main>
        @yield('content')

        {{--  @php
            $questions = getNpsAnalysisData();
        @endphp  --}}

        {{--  @if (is_array($questions) || is_object($questions))
            @include('demo.ai-analysis')
        @endif  --}}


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
