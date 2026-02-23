<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CX Fest</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="{{ asset('cx-demo/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <section class="cxFestSurvey">
        <div class="cxFestSurveyContent {{ Route::currentRouteName() === 'cx-survey' ? 'loginBG' : '' }}">
            <div class="cxFestLogo {{ Route::currentRouteName() === 'cx-survey' ? '' : 'mb-2' }}">
                <img src="{{ asset('cx-demo/images/logo24.png') }}" class="m-auto" alt="">
            </div>
            @yield('content')
        </div>
    </section>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" `></script>
    <script>
        $(document).ready(function() {
            $('input[name="yesno"]').change(function() {
                if ($('#radioYes').is(':checked')) {
                    $('#yesQuestion').slideDown();
                    $('#noQuestion').slideUp();
                } else if ($('#radioNo').is(':checked')) {
                    $('#yesQuestion').slideUp();
                    $('#noQuestion').slideDown();
                }
            });
        });
    </script>
</body>

</html>
