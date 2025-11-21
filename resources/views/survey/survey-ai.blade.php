@extends('layouts.survey-app')
<link href="{{ asset('survey-creation-css/survey-list.css') }}" rel="stylesheet">
<link href="{{ asset('survey-creation-css/ai-chat-style.css') }}" rel="stylesheet">
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
@section('content')
    <div class="mainDiv d-flex flex-column h-100">
        <div class="contentDiv d-flex justify-content-center overflow-hidden">
            <div class="newChatLeft  w-100 d-flex flex-column justify-content-center overflow-hidden align-items-start">
                <div class="maintxt d-flex flex-column ">
                    <div class="chatInner text-center d-flex flex-column ">
                        <div class="w-100">
                            <figure class="lottieFigure">
                                <lottie-player src="{{ asset('ai-images/hand.json') }}" background="transparent"
                                    speed="1" style="width: 35px; height: 35px;margin: auto;" loop
                                    autoplay></lottie-player>
                            </figure>
                            <h1 class="mb-3"><b class="d-block">Welcome John</b> What can I
                                help you with today?</h1>
                            <p>Use newly added prompts below to start a conversation</p>
                        </div>
                        <ul class="addList mt-auto">
                            <li>
                                <a href="{{ route('survey-ai-chat') }}" class="addedprompts h-100">
                                    <figure class="mb-3"><img src="{{ asset('ai-images/employee-feedback.svg') }}"
                                            alt="" width="24">
                                    </figure>
                                    <h3> Employee Feedback</h3>
                                    <p>Lorem Ipsum simply dummy text for typesetting industry. lorem ipsum is
                                        officially
                                        demo
                                    </p>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('survey-ai-chat') }}" class="addedprompts h-100">
                                    <figure class="mb-3"><img src="{{ asset('ai-images/customer-satisfaction.svg') }}"
                                            alt="" width="24">
                                    </figure>
                                    <h3> Customer Satisfaction</h3>
                                    <p>Lorem Ipsum simply dummy text for typesetting industry. lorem ipsum is
                                        officially
                                        demo
                                    </p>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('survey-ai-chat') }}" class="addedprompts h-100">
                                    <figure class="mb-3"><img src="{{ asset('ai-images/website-feedback.svg') }}"
                                            alt="" width="24">
                                    </figure>
                                    <h3> Website Feedback</h3>
                                    <p>Lorem Ipsum simply dummy text for typesetting industry. lorem ipsum is
                                        officially
                                        demo
                                    </p>
                                </a>
                            </li>
                            <li>
                                <a href="" class="addedprompts h-100">
                                    <figure class="mb-3"><img src="{{ asset('ai-images/product-experience.svg') }}"
                                            alt="" width="28">
                                    </figure>
                                    <h3> Product Experience</h3>
                                    <p>Lorem Ipsum simply dummy text for typesetting industry. lorem ipsum is
                                        officially
                                        demo
                                    </p>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="entertxt">
                    <div class="position-relative">
                        <input type="text" class="form-control" placeholder="Ask me anything..." />
                        <button type="button" class="sendBtn orangeBtn">Send <img
                                src="{{ asset('ai-images/send-white-icon.svg') }}" alt="" width="16"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
