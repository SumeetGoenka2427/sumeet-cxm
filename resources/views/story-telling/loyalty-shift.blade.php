@extends('demo.app')
@section('content')
    <link href="{{ asset('dashboard-css/story/loyalty-style.css') }}" rel="stylesheet">
    <div class="dashboardMain" style="padding-top: 70px !important;">
        <section class="main-dash-sec mainCreateSec pb-5">
            <div class="container-fluid">
                <div class="w-100 pt-3">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="w-100 py-3 bg-white topCustomerSec px-3">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <h4><span class="sub-head"><b>L</b>oyalty
                                            </span>Shift NPS</h4>
                                        <p class="subtosub pt-2 mb-0">Number of respondents in Date Range</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="bg-white tableCustomer2 px-2 py-2 mt-3">
                                <div class="row tablePreDiction align-items-end">
                                    <div class="col-md-9">
                                        <div class="w-100 table-responsive table-view tableNewFile">
                                            <table class="w-100">
                                                <thead>
                                                    <tr>
                                                        <th>Movement</th>
                                                        <th><img src="{{ asset('images/t-smile3.svg') }}"></th>
                                                        <th>Promoters / 60</th>
                                                        <th> <img src="{{ asset('images/t-smile2.svg') }}"></th>
                                                        <th>Neutrals / 20</th>
                                                        <th> <img src="{{ asset('images/t-smile1.svg') }}"></th>
                                                        <th>Detractors / 20</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="txtGRN">Promoters</div>
                                                        </td>
                                                        <td>
                                                            <div class="txtGRN fontBig">17</div>
                                                        </td>
                                                        <td>
                                                            <div class="lottieTb"><lottie-player
                                                                    src="{{ asset('images/cyber-security.json') }}"
                                                                    background="transparent" speed="1"
                                                                    class="d-block mx-auto" style="width:100%" loop
                                                                    autoplay></lottie-player>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="txtONG fontBig">05</div>
                                                        </td>
                                                        <td>
                                                            <div class="lottieTb"><lottie-player
                                                                    src="{{ asset('images/search-not-found-1.json') }}"
                                                                    background="transparent" speed="1"
                                                                    class="d-block mx-auto" style="width:100%" loop
                                                                    autoplay></lottie-player>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="txtRED fontBig d-flex align-items-center">
                                                                01
                                                                <div class="botttomArrowLO">
                                                                    <lottie-player
                                                                        src="{{ asset('images/Bottom-Arrow.json') }}"
                                                                        background="transparent" speed="1"
                                                                        class="d-block mx-auto" style="width:100%" loop
                                                                        autoplay></lottie-player>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="lottieTb"><lottie-player
                                                                    src="{{ asset('images/Frame-11.json') }}"
                                                                    background="transparent" speed="1"
                                                                    class="d-block mx-auto" style="width:100%" loop
                                                                    autoplay></lottie-player>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="txtONG">Neutrals</div>
                                                        </td>
                                                        <td>
                                                            <div class="txtGRN fontBig d-flex align-items-center">
                                                                05
                                                                <div class="botttomArrowLO">
                                                                    <lottie-player
                                                                        src="{{ asset('images/Top-Arrow.json') }}"
                                                                        background="transparent" speed="1"
                                                                        class="d-block mx-auto" style="width:100%"
                                                                        loop="" autoplay=""></lottie-player>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="lottieTb"><lottie-player
                                                                    src="{{ asset('images/welcome.json') }}"
                                                                    background="transparent" speed="1"
                                                                    class="d-block mx-auto" style="width:100%" loop
                                                                    autoplay></lottie-player>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="txtONG fontBig">
                                                                03</div>
                                                        </td>
                                                        <td>
                                                            <div class="lottieTb"><lottie-player
                                                                    src="{{ asset('images/subscribe-us1.json') }}"
                                                                    background="transparent" speed="1"
                                                                    class="d-block mx-auto" style="width:100%" loop
                                                                    autoplay></lottie-player>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="txtRED fontBig d-flex align-items-center">
                                                                01
                                                                <div class="botttomArrowLO">
                                                                    <lottie-player
                                                                        src="{{ asset('images/Bottom-Arrow.json') }}"
                                                                        background="transparent" speed="1"
                                                                        class="d-block mx-auto" style="width:100%" loop
                                                                        autoplay></lottie-player>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="lottieTb"><lottie-player
                                                                    src="{{ asset('images/Frame-11.json') }}"
                                                                    background="transparent" speed="1"
                                                                    class="d-block mx-auto" style="width:100%" loop
                                                                    autoplay></lottie-player>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="txtRED">Detractors</div>
                                                        </td>
                                                        <td>
                                                            <div class="txtGRN fontBig d-flex align-items-center">
                                                                05
                                                                <div class="botttomArrowLO">
                                                                    <lottie-player
                                                                        src="{{ asset('images/Top-Arrow.json') }}"
                                                                        background="transparent" speed="1"
                                                                        class="d-block mx-auto" style="width:100%"
                                                                        loop="" autoplay=""></lottie-player>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="lottieTb"><lottie-player
                                                                    src="{{ asset('images/well-done.json') }}"
                                                                    background="transparent" speed="1"
                                                                    class="d-block mx-auto" style="width:100%" loop
                                                                    autoplay></lottie-player>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="txtONG fontBig">
                                                                02</div>
                                                        </td>
                                                        <td>
                                                            <div class="lottieTb"><lottie-player
                                                                    src="{{ asset('images/loading-page.json') }}"
                                                                    background="transparent" speed="1"
                                                                    class="d-block mx-auto" style="width:100%" loop
                                                                    autoplay></lottie-player>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="txtRED fontBig d-flex align-items-center">
                                                                18
                                                                <div class="botttomArrowLO">
                                                                    <lottie-player
                                                                        src="{{ asset('images/Bottom-Arrow.json') }}"
                                                                        background="transparent" speed="1"
                                                                        class="d-block mx-auto" style="width:100%" loop
                                                                        autoplay></lottie-player>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="lottieTb lottieTb2"><lottie-player
                                                                    src="{{ asset('images/C003-j.json') }}"
                                                                    background="transparent" speed="1"
                                                                    class="d-block mx-auto" style="width:100%" loop
                                                                    autoplay></lottie-player>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="txtYWL">Newly responded</div>
                                                        </td>
                                                        <td>
                                                            <div class="txtGRN fontBig">
                                                                30</div>
                                                        </td>
                                                        <td>
                                                            <div class="tbImgBottom text-center"><img
                                                                    src="{{ asset('images/t-smile3.svg') }}">
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="txtONG fontBig">
                                                                10</div>
                                                        </td>
                                                        <td>
                                                            <div class="tbImgBottom text-center"><img
                                                                    src="{{ asset('images/t-smile2.svg') }}">
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="txtRED fontBig d-flex align-items-center">
                                                                0
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="tbImgBottom text-center"><img
                                                                    src="{{ asset('images/t-smile1.svg') }}">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="w-100 rightSecNew text-center">
                                            <div class="w-75 lottieRAIGHTnEE">
                                                <lottie-player src="{{ asset('images/C003-j.json') }}"
                                                    background="transparent" speed="1" class="d-block mx-auto"
                                                    style="width:100%" loop autoplay></lottie-player>
                                            </div>
                                            <div class="txtRED w-100">
                                                Detractors<br />
                                                <span> 18</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row tablePreDiction">
                        <div class="col-md-12">
                            <div class="bg-white tableCustomer2 px-2 py-2 mt-3">
                                <div class="w-100 table-responsive table-view ">
                                    <table class="w-100">
                                        <thead>
                                            <tr>
                                                <th>Customer Name</th>
                                                <th>Response Count</th>
                                                <th>Overall Score</th>
                                                <th>Overall NPS</th>
                                                <th>Response&nbsp;1 <i class="fas fa-sms"></i></th>
                                                <th>Response&nbsp;2</th>
                                                <th>Response&nbsp;3</th>
                                                <th>Response&nbsp;4</th>
                                                <th>Response&nbsp;5</th>
                                                <th>Response&nbsp;6</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>Rohan Singh</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>6</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>41</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>6.83</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noRed">D | <img
                                                                src="{{ asset('images/chat-bubbles-with-ellipsis.png') }}"
                                                                width="12px">
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noOrange">P | <img
                                                                src="{{ asset('images/mail.png') }}" width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noGreen">Pr | <img
                                                                src="{{ asset('images/call-center.png') }}"
                                                                width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noRed">D | <img
                                                                src="{{ asset('images/qr-code-1.png') }}" width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noOrange">P | <img
                                                                src="{{ asset('images/mail.png') }}" width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noGreen">Pr | <img
                                                                src="{{ asset('images/chat-bubbles-with-ellipsis.png') }}"
                                                                width="12px">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>Deeksha jain</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>5</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>43</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>7.16</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noGreen">Pr | <img
                                                                src="{{ asset('images/chat-bubbles-with-ellipsis.png') }}"
                                                                width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noRed">D | <img
                                                                src="{{ asset('images/mail.png') }}" width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noGreen">Pr | <img
                                                                src="{{ asset('images/call-center.png') }}"
                                                                width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noRed">D | <img
                                                                src="{{ asset('images/chat-bubbles-with-ellipsis.png') }}"
                                                                width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noOrange">P | <img
                                                                src="{{ asset('images/mail.png') }}" width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>Summet</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>4</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>37</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>6.16</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noRed">D | <img
                                                                src="{{ asset('images/mail.png') }}" width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noOrange">P | <img
                                                                src="{{ asset('images/qr-code-1.png') }}" width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noRed">D | <img
                                                                src="{{ asset('images/chat-bubbles-with-ellipsis.png') }}"
                                                                width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noGreen">Pr | <img
                                                                src="{{ asset('images/mail.png') }}" width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                </td>
                                                <td>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>Krishan</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>6</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>39</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <h6>6.50</h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noGreen">Pr | <img
                                                                src="{{ asset('images/chat-bubbles-with-ellipsis.png') }}"
                                                                width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noRed">D | <img
                                                                src="{{ asset('images/mail.png') }}" width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noGreen">Pr | <img
                                                                src="{{ asset('images/qr-code-1.png') }}" width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noRed">D | <img
                                                                src="{{ asset('images/mail.png') }}" width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noOrange">P | <img
                                                                src="{{ asset('images/chat-bubbles-with-ellipsis.png') }}"
                                                                width="12px">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="feedbackTxt">
                                                        <span class="nofEED noRed">D | <img
                                                                src="{{ asset('images/call-center.png') }}"
                                                                width="12px">
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="modal fade" id="exampleModalToggle">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content rounded-2">
                                                <div class="modal-header " style="background-color: #D8D8D8;">
                                                    <div class="">
                                                        <h1 class="modal-title fs-5" id="exampleModalToggleLabel">CSAT
                                                            4/5
                                                        </h1>
                                                        <p class="m-0 fw-medium ">Collected: Wed 11 May 2022 at 16:27
                                                            PM
                                                        </p>
                                                    </div>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-0">
                                                    <table width="" class="modal-tbl">
                                                        <tr class="border-bottom my-1">
                                                            <td class="bg-sec fw-semibold ps-2 py-3 first-td">
                                                                TouchPoint
                                                            </td>
                                                            <td class="font_sze ps-2">simply dummy text of the printing
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bg-sec fw-semibold ps-2 py-3 first-td">
                                                                TouchPoint
                                                            </td>
                                                            <td class="font_sze ps-2">simply dummy text of the printing
                                                            </td>
                                                        </tr>
                                                        <tr class="border-bottom my-1">
                                                            <td class="bg-sec fw-semibold ps-2 py-3 first-td">
                                                                TouchPoint
                                                            </td>
                                                            <td class="font_sze ps-2">simply dummy text of the printing
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="bg-sec fw-semibold ps-2 py-3 first-td">
                                                                TouchPoint
                                                            </td>
                                                            <td class="font_sze ps-2">simply dummy text of the printing
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script>
        var selector = '.man-tr';
        $(selector).on('click', function() {
            $(selector).removeClass('active');
            $(this).addClass('active');
        });
    </script>
    <script>
        function myFunction() {
            var element = document.getElementById("myDIV");
            element.classList.toggle("mystyle");
        }
    </script>
@endsection
