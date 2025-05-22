<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Survey CXM</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('dashboard-css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    @livewireStyles
</head>

<!-- Chatbot Styles -->
<style>
    .chatbot-icon {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #007bff;
        color: white;
        font-size: 26px;
        padding: 12px 16px;
        border-radius: 50%;
        cursor: pointer;
        z-index: 1000;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .chatbot-box {
        position: fixed;
        bottom: 80px;
        right: 20px;
        width: 300px;
        background: white;
        border-radius: 12px;
        display: none;
        flex-direction: column;
        z-index: 1001;
        border: 1px solid #ccc;
    }

    .chatbot-header {
        background-color: #007bff;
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
        padding: 6px 10px;
        border-radius: 10px;
        max-width: 85%;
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
</style>

<body>
    <header class="mainHeader">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <figure class="mb-0">
                <img src="{{ asset('dashboard-img/logo.svg') }}" alt="">
            </figure>
            {{-- <a href="{{ route('surveyList') }}" class="px-4 py-2 rounded-lg shadow-md transition btn-primary">
                Survey List
            </a> --}}

            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" id="profileDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item ">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    @include('layouts.toasts')
    <div class="sideBar">
        <div class="sideBarMenu">
            <h5 class="dashboard-heading">Dashboard</h5>
            <ul class="dashboard-menu mt-3">
                <li class="{{ request()->routeIs('new-dashboard') ? 'current' : '' }}">
                    <a href="{{ route('new-dashboard') }}">Summary</a>
                </li>
                <li class="{{ request()->routeIs('monthOnps') ? 'current' : '' }}">
                    <a href="{{ route('monthOnps') }}">Region Wise NPS</a>
                </li>
                <li class="{{ request()->routeIs('regionNps') ? 'current' : '' }}">
                    <a href="{{ route('regionNps') }}">State Wise NPS </a>
                </li>

                <li class="{{ request()->routeIs('productWiseNps') ? 'current' : '' }}">
                    <a href="{{ route('productWiseNps') }}">Product Wise NPS</a>
                </li>
                <li class="{{ request()->routeIs('oneGlance') ? 'current' : '' }}">
                    <a href="{{ route('oneGlance') }}">NPS At One Glance</a>
                </li>
                <li class="{{ request()->routeIs('crosstab') ? 'current' : '' }}">
                    <a href="{{ route('crosstab') }}">Crosstab</a>
                </li>
                <li class="{{ request()->routeIs('benchChart') ? 'current' : '' }}">
                    <a href="{{ route('benchChart') }}">Benchmarking</a>
                </li>
                {{-- <li class="{{ request()->routeIs('trendChart') ? 'current' : '' }}">
                    <a href="{{ route('trendChart') }}">Trend Chart</a>
                </li> --}}
                {{-- <li class="{{ request()->routeIs('voc') ? 'current' : '' }}">
                    <a href="{{ route('voc') }}">Customer Verbatim</a>
                </li>
                <li class="{{ request()->routeIs('benchChart') ? 'current' : '' }}">
                    <a href="{{ route('benchChart') }}">Question Wise Response</a>
                </li> --}}
                <li class="{{ request()->routeIs('showMtdYtd') ? 'current' : '' }}">
                    <a href="{{ route('showMtdYtd') }}">MTD & YTD</a>
                </li>
                <li class="{{ request()->routeIs('customerSearch') ? 'current' : '' }}">
                    <a href="{{ route('customerSearch') }}">NPS Search</a>
                </li>
                <li class="{{ request()->routeIs('user') ? 'current' : '' }}">
                    <a href="{{ route('user') }}">User Management</a>
                </li>
                <li class="{{ request()->routeIs('user') ? 'current' : '' }}">
                    <a href="{{ route('user') }}">Ai</a>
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

    <div id="chatbot-toggle" class="chatbot-icon" title="Chat with us">
        💬
    </div>

    <!-- Chatbot Container -->
    <div id="chatbot-box" class="chatbot-box shadow-lg">
        <div class="chatbot-header">
            <strong>🤖 Chatbot</strong>
            <span id="close-chatbot" style="cursor: pointer;">&times;</span>
        </div>
        <div class="chatbot-body" id="chatbot-body">
            <div class="bot-msg">Hi there! Ask me anything. 😊</div>
        </div>
        <form id="chatbot-form">
            <input type="text" id="chatbot-input" placeholder="Type your message..." autocomplete="off" />
        </form>
    </div>
    @livewireScripts
    {{-- <x-livewire-alert::scripts /> --}}
    @livewireChartsScripts
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>

    <script src="https://code.highcharts.com/modules/wordcloud.js"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <!-- Alerts -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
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

                // Simple dummy reply
                const botMsg = document.createElement('div');
                botMsg.className = 'bot-msg';
                botMsg.innerText = '🤖 You said: ' + msg;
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
