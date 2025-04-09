<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Birla Opus</title>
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
    @livewireStyles
</head>

<body>
    <header class="mainHeader">
        <div class="container-fluid">
            <figure class="mb-0">
                <img src="{{ asset('dashboard-img/logo.svg') }}" alt="">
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
                    <a href="{{ route('demo.dashboard') }}">State Wise NPS </a>
                </li>
                <li class="{{ request()->routeIs('sentiment.chart') ? 'current' : '' }}">
                    <a href="{{ route('sentiment.chart') }}">Category & Sentiment</a>
                </li>
            </ul>

            <button type="button" class="logoutBtn"><img src="{{ asset('dashboard-img/logoutIocn.svg') }}"
                    alt={{ route('new-dashboard') }} width="20"> Log Out
            </button>
        </div>
    </div>

    <main>
        @yield('content')
    </main>
    @livewireScripts

    <script src="https://code.highcharts.com/modules/wordcloud.js"></script>

    @stack('scripts')

</body>

</html>
