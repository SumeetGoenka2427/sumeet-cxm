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
        <div class="cxFestSurveyContent">


            <div class="p-3 text-center thankyoutext">
                <div class="cxFestLogo mb-2 mt-5">
                    <img src="{{ asset('cx-demo/images/qd-logo.png') }}" class="m-auto" alt="">
                </div>
                <div>
                    <lottie-player src="{{ asset('cx-demo/images/thank-you.json') }}" autoplay="" loop=""
                        style="height: 100px; width: 200px;margin: auto;" background="transparent"></lottie-player>
                    <p>
                        We are so grateful for your answers! This will guide us in creating a better experience for you.
                    </p>
                </div>

            @if ($id)
                <div class="text-center mt-2 px-2 nextButton">
                    <button type="button" class="btn btn-primary px-4 py-2 text-nowrap"
                        onclick="window.location.href='{{ route('rate-delivery-survey', $id) }}'">
                        Rate Delivery Survey <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            @endif
              </div>
            <p class="mt-auto text-center">Powered By <img src="{{ asset('cx-demo/images/logo.svg') }}" alt=""
                    width="90"></p>
        </div>


    </section>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" `></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

</body>

</html>
