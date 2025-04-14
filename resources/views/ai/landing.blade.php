@extends('layouts.ai')
@section('content')
    <div>
        <div class="mainDiv">
            <div class="mainchat">
                <div class="container">
                    <lottie-player src="images/ai-robot-chatbot.json" background="transparent" speed="1"
                        style="width: 250px; height: 250px;margin: auto;" loop autoplay></lottie-player>
                    <h1>Hi Ask me anything i.e. Data or Analytics</h1>
                    <div class="inputtextMain">
                        <div class="inputInner">
                            <input class="form-control" placeholder="Ask me anything...">
                            <button type="button" class="sendBtn" data-bs-toggle="modal" data-bs-target="#demoModal"><img
                                    src="images/send-icon.svg" alt="" width="20"></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade demoModalContent" id="demoModal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-1">
                    <div class="modal-body ">
                        <lottie-player src="images/ai-robot-holding-phone.json" background="transparent" speed="1"
                            style="width: 220px; height: 220px;margin: auto;" loop autoplay></lottie-player>
                        <p class="mb-5">Hey, This is a Demo version Please select predefined queries to test your QJinne
                        </p>
                        <a href="new-chat.html" class="btn btn-primary">Continue</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
