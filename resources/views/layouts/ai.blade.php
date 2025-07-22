<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SurveyCXM</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('ai-assets/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <header class="headerMain">
        <div class="container-fluid d-flex flex-wrap align-items-center py-3">
            <div class="logoDiv"><img src="{{ asset('ai-assets/images/SurveyCXM-logo.png') }}" alt="" width="130"></div>
            <div class="headeRight">
                <div class="headProfile d-flex align-items-center gap-2">
                    <span class="fw-medium fs-8">Admin</span>
                    <figure> <img src="{{ asset('ai-assets/images/profile-img.png') }}" alt=""></figure>
                </div>
                <div class="headlogout">
                    <a href="" class="logoutBtn">Logout <i class="bi bi-box-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </header>
    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
</body>

</html>