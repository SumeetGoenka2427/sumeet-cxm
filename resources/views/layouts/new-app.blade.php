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

    @livewireScripts
    <x-livewire-alert::scripts />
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

    @stack('scripts')
</body>

</html>
