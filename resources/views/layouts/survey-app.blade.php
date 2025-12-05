<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Survey CXM</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">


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
    <header class="mainHeader py-0">
        <div class="container d-flex flex-wrap justify-content-between align-items-center">
            <div class="d-flex gap-3 align-items-center headerleftDiv">
                <button id="sidebarToggle" type="button"><i class="bi bi-list"></i></button>
                <figure class="mb-0">
                    <img src="{{ asset('dashboard-img/logo-old.svg') }}" alt="">
                </figure>
            </div>
            <div class="headerRightDiv">
                <ul class="d-flex align-items-center gap-3 mb-0 list-unstyled headrRightMenu justify-content-end">
                    @if (!request()->routeIs('summary.dashboard'))
                        <li>
                            <a href="{{ route('summary.dashboard') }}" class=" py-2"><i
                                    class="fa-solid fa-gauge"></i></a>
                        </li>
                    @endif

                    @if (!request()->routeIs('surveyList'))
                        <li>
                            <a href="{{ route('surveyList') }}" class=" py-2"><i
                                    class="bi bi-file-earmark-text-fill"></i></a>
                        </li>
                    @endif
                    <li class="dropdown">
                        <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"><i
                                class="bi bi-gear-fill"></i></button>
                        <ul class="dropdown-menu">
                            <li><button type="button" id='light' class="dropdown-item"><i
                                        class="bi bi-brightness-high-fill me-2"></i>
                                    Light</button></li>
                            <li><button type="button" id='dark' class="dropdown-item"><i
                                        class="bi bi-moon-fill me-2"></i>
                                    Dark</button></li>
                            <li><button type="button" id='auto' class="dropdown-item"><i
                                        class="bi bi-circle-half me-2"></i>
                                    Auto</button></li>
                            <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                                <span class="fs-8 fw-medium text-nowrap">Sidebar Theme</span>
                                <span class="w-100">
                                    <hr class="my-0">
                                </span>
                            </li>
                            <li><button type="button" id='transparent'class="dropdown-item sideThemeBtn">
                                    <img src="{{ asset('dashboard-img/default.png') }}" alt="" width="30">
                                    Transparent</button></li>
                            <li><button type="button" id='card' class="dropdown-item sideThemeBtn"><img
                                        src="{{ asset('dashboard-img/card.png') }}" alt="" width="30">
                                    Card</button></li>
                            <li><button type="button" id='vibrant' class="dropdown-item sideThemeBtn"><img
                                        src="{{ asset('dashboard-img/vibrant.png') }}" alt="" width="30">
                                    Vibrant</button></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <button type="button" class="dropdown-toggle notificationToggle position-relative"
                            data-bs-toggle="dropdown"><i class="bi bi-bell-fill"></i></button>
                        <div class="dropdown-menu notificationDropdown px-0 py-3">
                            <div class="row justify-content-between align-items-center mb-3 px-3">
                                <div class="col-auto">
                                    <h6 class="card-header-title mb-0">Notifications</h6>
                                </div>
                                <div class="col-auto ps-0 ps-sm-3"><a class="text-orange fs-7 fw-normal"
                                        href="#">Mark
                                        all as
                                        read</a></div>
                            </div>
                            <div class="list-group list-group-flush fw-normal">
                                <div class="list-group-title border-bottom fs-8 px-3 mt-2 pb-2">NEW</div>
                                <div class="list-group-item p-0">
                                    <a class="notificationList" href="#!">
                                        <figure>
                                            <img class="rounded-circle" src="{{ asset('dashboard-img/1-thumb.png') }}"
                                                alt="">
                                        </figure>

                                        <div class="notification-body">
                                            <p class="mb-1"><strong>Emma Watson</strong> replied to your comment :
                                                "Hello
                                                world 😍"</p>
                                            <span class="notification-time"><span class="me-2" role="img"
                                                    aria-label="Emoji">💬</span>Just now</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="list-group-item p-0">
                                    <a class="notificationList notification-unread" href="#!">
                                        <figure>
                                            <img class="rounded-circle"
                                                src="{{ asset('dashboard-img/1-thumb.png') }}" alt="">
                                        </figure>

                                        <div class="notification-body">
                                            <p class="mb-1"><strong>Emma Watson</strong> replied to your comment :
                                                "Hello
                                                world 😍"</p>
                                            <span class="notification-time"><span class="me-2" role="img"
                                                    aria-label="Emoji">💬</span>Just now</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="list-group-title border-bottom fs-8 px-3 mt-2 pb-2">EARLIER</div>
                                <div class="list-group-item p-0">
                                    <a class="notificationList" href="#!">
                                        <figure>
                                            <img class="rounded-circle"
                                                src="{{ asset('dashboard-img/1-thumb.png') }}" alt="">
                                        </figure>

                                        <div class="notification-body">
                                            <p class="mb-1"><strong>Emma Watson</strong> replied to your comment :
                                                "Hello
                                                world 😍"</p>
                                            <span class="notification-time"><span class="me-2" role="img"
                                                    aria-label="Emoji">💬</span>Just now</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="list-group-item p-0">
                                    <a class="notificationList notification-unread" href="#!">
                                        <figure>
                                            <img class="rounded-circle"
                                                src="{{ asset('dashboard-img/1-thumb.png') }}" alt="">
                                        </figure>

                                        <div class="notification-body">
                                            <p class="mb-1"><strong>Emma Watson</strong> replied to your comment :
                                                "Hello
                                                world 😍"</p>
                                            <span class="notification-time"><span class="me-2" role="img"
                                                    aria-label="Emoji">💬</span>Just now</span>
                                        </div>
                                    </a>
                                </div>

                            </div>
                            <div class="text-center px-3 pt-3 border-top">
                                <a class="text-orange fs-7 fw-normal" href="">View all</a>
                            </div>
                        </div>
                    </li>
                    <li class="dropdown">
                        <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"><i
                                class="bi bi-grid-3x3-gap-fill"></i></button>
                        <div class="dropdown-menu moreAppsDropdown p-3">
                            <div class="row text-center px-2">
                                <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                        href=""><img class="rounded-circle"
                                            src="{{ asset('dashboard-img/3.jpg') }}" alt="" width="40"
                                            height="40">
                                        <p class="mb-0 fw-medium fs-8">Account</p>
                                    </a></div>
                                <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                        href=""><img class="rounded"
                                            src="{{ asset('dashboard-img/themewagon.png') }}" alt=""
                                            width="40" height="40">
                                        <p class="mb-0 fw-medium fs-8 pt-1">Themewagon</p>
                                    </a></div>
                                <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                        href=""><img class="rounded"
                                            src="{{ asset('dashboard-img/mailbluster.png') }}" alt=""
                                            width="40" height="40">
                                        <p class="mb-0 fw-medium fs-8 pt-1">Mailbluster</p>
                                    </a></div>
                                <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                        href=""><img class="rounded"
                                            src="{{ asset('dashboard-img/google.png') }}" alt=""
                                            width="40" height="40">
                                        <p class="mb-0 fw-medium fs-8 pt-1">Google</p>
                                    </a></div>
                                <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                        href=""><img class="rounded"
                                            src="{{ asset('dashboard-img/spotify.png') }}" alt=""
                                            width="40" height="40">
                                        <p class="mb-0 fw-medium fs-8 pt-1">Spotify</p>
                                    </a></div>
                                <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                        href=""><img class="rounded"
                                            src="{{ asset('dashboard-img/steam.png') }}" alt=""
                                            width="40" height="40">
                                        <p class="mb-0 fw-medium fs-8 pt-1">Steam</p>
                                    </a></div>
                                <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                        href=""><img class="rounded"
                                            src="{{ asset('dashboard-img/github-light.png') }}" alt=""
                                            width="40" height="40">
                                        <p class="mb-0 fw-medium fs-8 pt-1">Github</p>
                                    </a></div>
                                <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                        href=""><img class="rounded"
                                            src="{{ asset('dashboard-img/discord.png') }}" alt=""
                                            width="40" height="40">
                                        <p class="mb-0 fw-medium fs-8 pt-1">Discord</p>
                                    </a></div>
                                <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                        href=""><img class="rounded"
                                            src="{{ asset('dashboard-img/xbox.png') }}" alt=""
                                            width="40" height="40">
                                        <p class="mb-0 fw-medium fs-8 pt-1">xbox</p>
                                    </a></div>

                            </div>
                        </div>
                    </li>

                    <li class="dropdown">
                        <button class="dropdown-toggle profileToggle" type="button" id="profileDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <span><img src="{{ asset('dashboard-img/qdegrees-fav-icon.png') }}"
                                    alt=""></span>
                            {{-- {{ auth()->user()->name }} --}}
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li>
                                <form class="mb-0" method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item ">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    @include('layouts.toasts')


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


        $(function() {
            var header = $(".headerRightDiv");

            $(window).scroll(function() {
                var scroll = $(window).scrollTop();
                if (scroll >= 50) {
                    header.addClass("shadowAdd");
                } else {
                    header.removeClass("shadowAdd");
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // 1) Sidebar toggle --------------------------------------
            const sidebarToggle = document.getElementById("sidebarToggle");
            const bodyEl = document.body;

            if (sidebarToggle) {
                sidebarToggle.addEventListener("click", function() {
                    bodyEl.classList.toggle("collapsed");
                });
            }

            // 2) Theme buttons ----------------------------------------
            const themes = ["transparent", "card", "vibrant"];

            themes.forEach(themeId => {
                const btn = document.getElementById(themeId);

                if (btn) {
                    btn.addEventListener("click", function() {

                        // Remove all theme classes first
                        themes.forEach(t => bodyEl.classList.remove(t));

                        // Add the selected theme
                        bodyEl.classList.add(themeId);
                    });
                }
            });

        });
    </script>

    @stack('scripts')
</body>

</html>
