<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Survey CXM</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <!-- Font Awesome Icons CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('quill/quill.bubble.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('dashboard-css/style.css') }}" rel="stylesheet">

    <!-- In your head section -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- Flatpickr (Date Picker) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@lottiefiles/lottie-player@2.0.12/dist/lottie-player.min.js"></script>

    @livewireStyles
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</head>

<body>
    <header class="mainHeader">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <figure class="mb-0">
                <img src="{{ asset('dashboard-img/logo-old.svg') }}" alt="">
            </figure>
            <div class="d-flex align-items-center gap-2 ms-auto">
                @if (!request()->routeIs('summary.dashboard'))
                    <a href="{{ route('summary.dashboard') }}" class="btn orangeBtn py-2">Dashboard</a>
                @endif

                {{-- @if (!request()->routeIs('survey.templates.category'))
                    <a href="{{ route('survey.templates.category') }}" class="btn orangeBtn py-2">Templates</a>
                @endif --}}

                @if (!request()->routeIs('surveyList'))
                    <a href="{{ route('surveyList') }}" class="btn orangeBtn py-2">Survey</a>
                @endif
            </div>

            <div class="dropdown">
                <button class=" dropdown-toggle profileToggle" type="button" id="profileDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <span><img src="{{ asset('dashboard-img/qdegrees-fav-icon.png') }}" alt=""></span>
                    {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                    <li>
                        <form class="mb-0" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item ">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    @include('layouts.toasts')

    @if (Route::is(
            'create-survey',
            'survey.theming',
            'survey.behavior',
            'survey-add-logic',
            'survey-language',
            'survey-metadata'))
        @include('layouts.survey-nav', ['surveyId' => request()->route('surveyId')])
    @endif
    <main>
        @yield('content')
    </main>

    @livewireScripts
    {{-- <!-- <x-livewire-alert::scripts /> --> --}}
    @livewireChartsScripts
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


    <script src="https://cdn.jsdelivr.net/gh/livewire/sortable@v1.x.x/dist/livewire-sortable.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Flatpickr (Date Picker) -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script src="{{ asset('quill/quill.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

    <!-- Before closing body tag -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": true,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000"
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    @stack('scripts')
</body>

</html>
