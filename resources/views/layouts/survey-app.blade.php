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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet">
    <link href="{{ asset('quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('quill/quill.bubble.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('dashboard-css/style.css') }}" rel="stylesheet">

    <!-- In your head section -->
    <!-- Flatpickr (Date Picker) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@lottiefiles/lottie-player@2.0.12/dist/lottie-player.min.js"></script>

    @livewireStyles
    <!-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> -->
    <style>
        #toastContainer {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .custom-toast {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 260px;
            max-width: 340px;
            padding: 12px 16px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            color: #374151;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            transform: translateX(30px);
            opacity: 0;
            transition: all .25s ease;
        }

        .custom-toast.show {
            transform: translateX(0);
            opacity: 1;
        }

        .toast-icon {
            font-size: 16px;
        }

        .success {
            border-left: 4px solid #16a34a;
        }

        .error {
            border-left: 4px solid #dc2626;
        }

        .info {
            border-left: 4px solid #2563eb;
        }

        .warning {
            border-left: 4px solid #d97706;
        }

        .success .toast-icon {
            color: #16a34a;
        }

        .error .toast-icon {
            color: #dc2626;
        }

        .info .toast-icon {
            color: #2563eb;
        }

        .warning .toast-icon {
            color: #d97706;
        }
    </style>
</head>


<body>

    <div id="toastContainer"></div>
    @include('layouts.toasts')


    <main>
        @yield('content')
    </main>

    @livewireScripts
    {{-- <!-- <x-livewire-alert::scripts /> --> --}}
    @livewireChartsScripts
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/livewire/sortable@v1.x.x/dist/livewire-sortable.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Flatpickr (Date Picker) -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script src="{{ asset('quill/quill.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.min.js"></script>
    <script>
        mermaid.initialize({
            startOnLoad: true,
            theme: 'default'
        });
    </script>
    <script>
        function showToast(message, type = "info") {

            const icons = {
                success: "✔",
                error: "✖",
                info: "ℹ",
                warning: "⚠"
            };

            let toast = document.createElement("div");
            toast.className = "custom-toast " + type;

            toast.innerHTML =
                '<span class="toast-icon">' + icons[type] + '</span>' +
                '<span>' + message + '</span>';

            toast.onclick = () => toast.remove();

            let container = document.getElementById("toastContainer");
            container.appendChild(toast);

            setTimeout(() => toast.classList.add("show"), 100);

            setTimeout(() => {
                toast.classList.remove("show");
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }
    </script>
    <script>
        window.toastr = {
            success: (msg) => showToast(msg, "success"),
            error: (msg) => showToast(msg, "error"),
            info: (msg) => showToast(msg, "info"),
            warning: (msg) => showToast(msg, "warning")
        };
    </script>

    <!-- Before closing body tag -->
    <script>
        $(function() {
            var header = $(".mainHeader");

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
        $(document).ready(function() {

            const $bodyEl = $("body");
            const themes = ["invertedsidebar", "transparentside", "cardsidebar", "vibrantsidebar"];

            // 🔹 Set default theme
            $.each(themes, function(i, t) {
                $bodyEl.removeClass(t);
            });
            $bodyEl.addClass("invertedsidebar");

            // Sidebar toggle
            $(".sidebarToggle").on("click", function() {
                $bodyEl.toggleClass("siderbar-open");
            });

            // Theme buttons
            $.each(themes, function(i, themeId) {

                $("#" + themeId).on("click", function() {

                    $.each(themes, function(i, t) {
                        $bodyEl.removeClass(t);
                    });

                    $bodyEl.addClass(themeId);
                });

            });

        });
    </script>

    <script>
        $(document).ready(function() {
            $(".js-select2").select2({
                theme: "bootstrap-5",
                closeOnSelect: false,
                placeholder: "Select Channel",
                allowClear: false,
                tags: true
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
