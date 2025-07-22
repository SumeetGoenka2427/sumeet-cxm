@extends('demo.app')
@extends('layouts.ai')
@section('content')
    <div class="mainDiv">
        <div class="contentDiv d-flex flex-wrap">
            <div class="newChatLeft">
                <div class="maintxt">
                    <h1 class=" mb-4"><b class="d-block fw-bold">Welcome John,</b> What can I help you with today?</h1>
                    <p>Use newly added prompts below to start a conversation</p>
                    <ul class="addList">
                        <li>
                            <a href="chat2.html" class="addedprompts">
                                <h3><img src="{{ asset('dashboard-img/icon.svg') }}" alt=""> Show me the result</h3>
                                <p>Lorem Ipsum simply dummy text for typesetting industry. lorem ipsum is officially
                                    demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="chat2.html" class="addedprompts">
                                <h3><img src="{{ asset('dashboard-img/icon.svg') }}" alt=""> Show me the result</h3>
                                <p>Lorem Ipsum simply dummy text for typesetting industry. lorem ipsum is officially
                                    demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="chat2.html" class="addedprompts">
                                <h3><img src="{{ asset('dashboard-img/icon.svg') }}" alt=""> Show me the result</h3>
                                <p>Lorem Ipsum simply dummy text for typesetting industry. lorem ipsum is officially
                                    demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="" class="addedprompts">
                                <h3><img src="{{ asset('dashboard-img/icon.svg') }}" alt=""> Show me the result</h3>
                                <p>Lorem Ipsum simply dummy text for typesetting industry. lorem ipsum is officially
                                    demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="" class="addedprompts">
                                <h3><img src="{{ asset('dashboard-img/icon.svg') }}" alt=""> Show me the result</h3>
                                <p>Lorem Ipsum simply dummy text for typesetting industry. lorem ipsum is officially
                                    demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="" class="addedprompts">
                                <h3><img src="{{ asset('dashboard-img/icon.svg') }}" alt=""> Show me the result</h3>
                                <p>Lorem Ipsum simply dummy text for typesetting industry. lorem ipsum is officially
                                    demo
                                </p>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="entertxt">
                    <div class="position-relative">
                        <textarea class="form-control" placeholder="Ask me anything..."></textarea>
                        <button type="button" class="sendBtn" data-bs-toggle="modal" data-bs-target="#demoModal"><img
                                src="{{ asset('dashboard-img/send-icon.svg') }}" alt="" width="16"></button>
                    </div>
                </div>
            </div>
            <div class="chatRightside">
                <h3 class="d-flex align-items-center justify-content-between gap-3">All Prompts <a href=""
                        class="text-primary">View All</a></h3>
                <ul class="recentList">
                    <li><a href="">I paid for express shipping through..</a></li>
                    <li><a href="">I requested a specific delivery time....</a></li>
                    <li><a href="">The tracking system is so confusi....</a></li>
                    <li><a href="">I paid for express shipping through..</a></li>
                </ul>
                <hr>
                <h3 class="d-flex align-items-center justify-content-between gap-3">All Prompts <a href=""
                        class="text-primary">View All</a></h3>
                <ul class="recentList">
                    <li><a href="">Lorem Ipsum simply dummy text here...</a></li>
                    <li><a href="">It is for typesetting industry and is used...</a></li>
                    <li><a href="">Lorem Ipsum simply dummy text here...</a></li>
                    <li><a href="">I paid for express shipping through..</a></li>
                    <li><a href="">Lorem Ipsum simply dummy text here...</a></li>
                    <li><a href="">I paid for express shipping through..</a></li>
                </ul>
            </div>
        </div>
    </div>
@endsection
