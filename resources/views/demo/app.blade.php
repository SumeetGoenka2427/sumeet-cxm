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
            <h3>DASHBOARD CONTENTS</h3>
            <ul class="mt-3">
                <li class="{{ request()->routeIs('summary.dashboard') ? 'current' : '' }}">
                    <a href="{{ route('summary.dashboard') }}">Dashboard</a>
                </li>
                <li class="{{ request()->routeIs('demo.dashboard') ? 'current' : '' }}">
                    <a href="{{ route('demo.dashboard') }}">Geographical Drilldown </a>
                </li>
                <li class="{{ request()->routeIs('sentiment.chart') ? 'current' : '' }}">
                    <a href="{{ route('sentiment.chart') }}">Category & Sentiment</a>
                </li>
                <li class="{{ request()->routeIs('demo.nps.search') ? 'current' : '' }}">
                    <a href="{{ route('demo.nps.search') }}">NPS Search</a>
                </li>
                <li class="{{ request()->routeIs('regionNps') ? 'current' : '' }}">
                    <a href="{{ route('regionNps') }}">State Wise NPS </a>
                </li>
                <li class="{{ request()->routeIs('demo.crosstab') ? 'current' : '' }}">
                    <a href="{{ route('demo.crosstab') }}">Crosstab</a>
                </li>
                <li class="{{ request()->routeIs('demo.social.media.tabs') ? 'current' : '' }}">
                    <a href="{{ route('demo.social.media.tabs') }}">Social Media VOC</a>
                </li>
                <li class="{{ request()->routeIs('user') ? 'current' : '' }}">
                    <a href="{{ route('user') }}">User Management</a>
                </li>
                <li class="{{ request()->routeIs('ai.index') ? 'current' : '' }}">
                    <a href="{{ route('ai.index') }}">Ai Analyzer</a>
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
        {{-- @include('demo.ai-analysis') --}}
    </main>

    <!-- AI Chat Floating Button -->
    @if(!request()->routeIs('ai.index'))
<div class="ai-chat-container">
    <div class="ai-chat-float" onclick="window.location.href='{{ route('ai.index') }}'">
        <div class="ai-chat-bubble">
            <lottie-player src="{{ asset('dashboard-img/ai-robot-chatbot.json') }}" background="transparent" speed="1"
                style="width: 60px; height: 60px;" loop autoplay>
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
    .ai-chat-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
    }

    .ai-chat-float {
        display: flex;
        align-items: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .ai-chat-bubble {
        width: 80px;
        height: 80px;
        background: #FFA50020; /* Light orange with transparency */
        border: 2px solid #FFA50040; /* Slightly darker orange border */
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 4px 12px rgba(255, 165, 0, 0.2);
        transition: all 0.3s ease;
    }

    .ai-chat-float:hover .ai-chat-bubble {
        transform: scale(1.1);
        box-shadow: 0 6px 16px rgba(255, 165, 0, 0.3);
        background: #FFA50030;
    }

    .ai-chat-tooltip {
        position: absolute;
        right: 100px;
        background: white;
        color: #333;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 14px;
        visibility: hidden;
        opacity: 0;
        transition: all 0.3s ease;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        min-width: 140px;
    }

    .ai-chat-heading {
        font-weight: 700;
        color: #FF8C00; /* Darker orange for heading */
        margin-bottom: 4px;
        font-size: 15px;
    }

    .ai-chat-subtext {
        font-size: 13px;
        color: #666;
    }

    .ai-chat-float:hover .ai-chat-tooltip {
        visibility: visible;
        opacity: 1;
        right: 90px;
    }

    .ai-chat-tooltip:after {
        content: "";
        position: absolute;
        top: 50%;
        left: 100%;
        margin-top: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: transparent transparent transparent white;
    }
</style>

    @livewireScripts
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    @stack('scripts')

</body>

</html>
