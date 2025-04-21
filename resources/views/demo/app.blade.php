<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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

    @livewireStyles
</head>

<!-- Chatbot Styles -->
<style>
    .chatbot-icon {
        width: 90px;
        height: 90px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: fixed;
        flex-direction: column;
        bottom: 20px;
        right: 20px;
        background-color: #ffffff;
        color: white;
        font-size: 26px;
        padding: 10px 10px;
        border-radius: 50%;
        cursor: pointer;
        z-index: 1000;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .chatbot-box {
        position: fixed;
        bottom: 80px;
        right: 20px;
        width: 650px;
        background: white;
        border-radius: 5px;
        display: none;
        flex-direction: column;
        z-index: 1001;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);

    }

    .chatbot-header {
        /* background-color: #007bff; */
        color: white;
        padding: 10px;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chatbot-body {
        padding: 10px;
        max-height: 200px;
        overflow-y: auto;
        font-size: 14px;
    }

    #chatbot-form {
        display: flex;
        border-top: 1px solid #eee;
    }

    #chatbot-input {
        border: none;
        padding: 10px;
        width: 100%;
        border-bottom-left-radius: 12px;
        border-bottom-right-radius: 12px;
        outline: none;
    }

    .bot-msg,
    .user-msg {
        margin-bottom: 8px;
        padding: 10px 10px;
        border-radius: 20px;
        max-width: 100%;
    }

    .bot-msg {
        background-color: #f1f1f1;
        align-self: flex-start;
    }

    .user-msg {
        background-color: #007bff;
        color: white;
        align-self: flex-end;
        text-align: right;
    }

    .chatbot-header span {
        cursor: pointer;
        background-color: #004182;
        width: 25px;
        height: 25px;
        font-size: 11px;
        display: flex;
        border-radius: 50%;
        justify-content: center;
        align-items: center;
    }

    .chatbot-header strong {
        font-size: 16px;
        font-weight: 500;
        color: #000
    }
</style>

<body>
    <header class="mainHeader">
        <div class="container-fluid">
            <figure class="mb-0">
                <img src="{{ asset('dashboard-img/logo.svg') }}" alt=""
                    style="width: 90px; height: auto;">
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
                <li class="{{ request()->routeIs('demo.crosstab') ? 'current' : '' }}">
                    <a href="{{ route('demo.crosstab') }}">Crosstab</a>
                </li>
                <li class="{{ request()->routeIs('demo.social.media.tabs') ? 'current' : '' }}">
                    <a href="{{ route('demo.social.media.tabs') }}">Social Media VOC</a>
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
    </main>

    <div id="chatbot-toggle" class="chatbot-icon text-center" title="Chat with us">
        <lottie-player src="{{ asset('dashboard-img/ai-chatbot.json') }}" background="transparent" speed="1"
            style="width: 60px; height: 60px;" loop autoplay>
        </lottie-player>

        <span style="font-weight: 700; color: #f47320; font-size: 13px; display: block;">
            Q<b style="font-weight: 700;color: #344b9d">Dex</b>
        </span>
    </div>

    <!-- Chatbot Container -->
    <div id="chatbot-box" class="chatbot-box shadow-lg">
        <div class="chatbot-header">
            <strong> Chatbot</strong>
            <span id="close-chatbot" style="cursor: pointer;"><i class="bi bi-x-lg"></i></span>
        </div>
        <div class="chatbot-body" id="chatbot-body">
            <div class="bot-msg">Hey! I’m QDex, your AI expert. How can I help you today?</div>
        </div>
        <form id="chatbot-form">
            <input type="text" id="chatbot-input" placeholder="Type your message..." autocomplete="off" />
        </form>
        <!-- Livewire Insight Selector Component -->
        <div id="livewire-question-box" style="display: none; padding: 10px;">
            @livewire('demo.insight-selector')
        </div>
    </div>
    @livewireScripts
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script>
        let firstMessage = true;

        document.getElementById('chatbot-toggle').addEventListener('click', function() {
            document.getElementById('chatbot-box').style.display = 'flex';
        });

        document.getElementById('close-chatbot').addEventListener('click', function() {
            document.getElementById('chatbot-box').style.display = 'none';
        });

        document.getElementById('chatbot-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const input = document.getElementById('chatbot-input');
            const msg = input.value.trim();

            if (msg !== '') {
                const userMsg = document.createElement('div');
                userMsg.className = 'user-msg';
                userMsg.innerText = msg;
                document.getElementById('chatbot-body').appendChild(userMsg);

                const botMsg = document.createElement('div');
                botMsg.className = 'bot-msg';

                if (firstMessage) {
                    botMsg.innerText =
                        'Hey there, this is a demo module. Please choose from questions below to test me.\n' +
                        'Please note,In a live environment you would be able to ask anything and will be able to generate live reports/analysis from your available data set.';

                    document.getElementById('livewire-question-box').style.display = 'block';
                    firstMessage = false;
                } else {
                    botMsg.innerText =
                        'This demo chatbot is currently limited. Please use the question list below.';
                }

                document.getElementById('chatbot-body').appendChild(botMsg);
                document.getElementById('chatbot-body').scrollTop = document.getElementById('chatbot-body')
                    .scrollHeight;
                input.value = '';
            }
        });
    </script>


    @stack('scripts')

</body>

</html>
