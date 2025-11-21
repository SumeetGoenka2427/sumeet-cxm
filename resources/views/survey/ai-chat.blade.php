@extends('layouts.survey-app')
<link href="{{ asset('survey-creation-css/survey-list.css') }}" rel="stylesheet">
<link href="{{ asset('survey-creation-css/ai-chat-style.css') }}" rel="stylesheet">

@section('content')
    <div class="mainDiv d-flex flex-column h-100">
        <div class="contentDiv d-flex w-100">
            <div class="newChatLeft d-flex flex-column justify-content-center overflow-hidden mx-auto">
                <div class="maintxt  d-flex justify-content-center">
                    <div class="chatInner w-100">
                        <div class="queryBody">
                            <div class="queryGroup">
                                <div class="queryOut">
                                    <div class="d-flex align-items-center gap-2 justify-content-end w-100">
                                        <div class="queryTxt">
                                            <h4>📘 Employee Feedback</h4>
                                        </div>
                                        <div class="profile">
                                            <img src="{{ asset('ai-images/user-1.png') }}" alt="">
                                        </div>
                                    </div>

                                </div>
                                <div class="queryIn">
                                    <div class="profile">
                                        <img src="{{ asset('ai-images/cxm.png') }}" alt="">
                                    </div>
                                    <div class="">
                                        <div class="queryTxt mb-2">
                                            <p>
                                                🧠 Generating clarifying questions...
                                            </p>
                                        </div>
                                        <div class="queryTxt mb-2">
                                            <p> ✅ Clarifying questions ready — answering one-by-one now.</p>
                                        </div>
                                        <div class="queryTxt mb-2">
                                            <p>🧠 What department is this survey for?</p>
                                        </div>
                                        <div class="queryTxt">
                                            <div class="d-flex align-items-center gap-2 questionButton">
                                                <button type="button" class="option-btn">HR</button>
                                                <button type="button" class="option-btn">Sales</button>
                                                <button type="button" class="option-btn">Tech</button>
                                                <button type="button" class="option-btn">All</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="queryOut">
                                    <div class="d-flex align-items-center gap-2 justify-content-end w-100">
                                        <div class="queryTxt">
                                            <h4>📘 HR</h4>
                                        </div>
                                        <div class="profile">
                                            <img src="{{ asset('ai-images/user-1.png') }}" alt="">
                                        </div>
                                    </div>

                                </div>
                                <div class="queryIn">
                                    <div class="profile">
                                        <img src="{{ asset('ai-images/cxm.png') }}" alt="">
                                    </div>
                                    <div class="">
                                        <div class="queryTxt mb-2">
                                            <p>
                                                🧠 What is your feedback focus?
                                            </p>
                                        </div>



                                        <div class="queryTxt">
                                            <div class="d-flex align-items-center gap-2 questionButton">
                                                <button type="button" class="option-btn">Workplace</button>
                                                <button type="button" class="option-btn">Management</button>
                                                <button type="button" class="option-btn">Growth</button>
                                                <button type="button" class="option-btn">Culture</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="surveyQBox">
                                    <div class="row px-md-1">
                                        <div class="col-md-12 px-md-2 mb-3">
                                            <div class="questionCard h-100">
                                                <h3>📋 Employee Feedback Template 1</h3>
                                                <p><strong>Purpose:</strong> Gather feedback on overall job satisfaction
                                                </p>
                                                <p><strong>Duration:</strong> 3–5 mins</p>
                                                <div style="margin-top:8px">
                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>On a of 1-10, how satisfied are you with
                                                            your job?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="number" selected="">0–10</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Do you feel valued in your role?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="yesno" selected="">Yes/No</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Are you satisfied with the communication within
                                                            the company?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="yesno" selected="">Yes/No</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>How likely are you to recommend this company as
                                                            a great place to work?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="5point" selected="">0–5</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Please share any additional feedback or
                                                            suggestions for improvement.</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="text" selected="">Text</option>
                                                                <option value="text" selected="">(text box for
                                                                    response)</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-2 mx-auto w-50">
                                                    <a href="" class="btn btn-secondary w-100">
                                                        Generate More</a>
                                                    <a href="" class="btn orangeBtn w-100">
                                                        Select</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 px-md-2 mb-3">
                                            <div class="questionCard h-100">
                                                <h3>📋 Employee Feedback Template 2</h3>
                                                <p><strong>Purpose:</strong> Gather feedback on overall job satisfaction
                                                </p>
                                                <p><strong>Duration:</strong> 3–5 mins</p>
                                                <div style="margin-top:8px">
                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>On a of 1-10, how satisfied are you with
                                                            your job?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="number" selected="">0–10</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Do you feel valued in your role?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="yesno" selected="">Yes/No</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Are you satisfied with the communication within
                                                            the company?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="yesno" selected="">Yes/No</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>How likely are you to recommend this company as
                                                            a great place to work?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="5point" selected="">0–5</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Please share any additional feedback or
                                                            suggestions for improvement.</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="text" selected="">Text</option>
                                                                <option value="text" selected="">(text box for
                                                                    response)</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-2 mx-auto w-50">
                                                    <a href="" class="btn btn-secondary w-100">
                                                        Generate More</a>
                                                    <a href="" class="btn orangeBtn w-100">
                                                        Select</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 px-md-2 mb-3">
                                            <div class="questionCard h-100">
                                                <h3>📋 Employee Feedback Template 3</h3>
                                                <p><strong>Purpose:</strong> Gather feedback on overall job satisfaction
                                                </p>
                                                <p><strong>Duration:</strong> 3–5 mins</p>
                                                <div style="margin-top:8px">
                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>On a of 1-10, how satisfied are you with
                                                            your job?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="number" selected="">0–10</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Do you feel valued in your role?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="yesno" selected="">Yes/No</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Are you satisfied with the communication within
                                                            the company?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="yesno" selected="">Yes/No</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>How likely are you to recommend this company as
                                                            a great place to work?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="5point" selected="">0–5</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Please share any additional feedback or
                                                            suggestions for improvement.</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="text" selected="">Text</option>
                                                                <option value="text" selected="">(text box for
                                                                    response)</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="d-flex gap-2 mx-auto w-50">
                                                    <a href="" class="btn btn-secondary w-100">
                                                        Generate More</a>
                                                    <a href="" class="btn orangeBtn w-100">
                                                        Select</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 px-md-2 mb-3">
                                            <div class="questionCard h-100">
                                                <h3>📋 Employee Feedback Template 4</h3>
                                                <p><strong>Purpose:</strong> Gather feedback on overall job satisfaction
                                                </p>
                                                <p><strong>Duration:</strong> 3–5 mins</p>
                                                <div style="margin-top:8px">
                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>On a of 1-10, how satisfied are you with
                                                            your job?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="number" selected="">0–10</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Do you feel valued in your role?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="yesno" selected="">Yes/No</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Are you satisfied with the communication within
                                                            the company?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="yesno" selected="">Yes/No</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>How likely are you to recommend this company as
                                                            a great place to work?</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="5point" selected="">0–5</option>
                                                                <option value="text">1</option>
                                                                <option value="text">2</option>
                                                                <option value="text">3</option>
                                                                <option value="text">4</option>
                                                                <option value="text">5</option>
                                                                <option value="text">6</option>
                                                                <option value="text">7</option>
                                                                <option value="text">8</option>
                                                                <option value="text">9</option>
                                                                <option value="text">10</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                        <label>Please share any additional feedback or
                                                            suggestions for improvement.</label>
                                                        <div style="margin-left:12px">
                                                            <select class="form-select fs-8">
                                                                <option value="text" selected="">Text</option>
                                                                <option value="text" selected="">(text box for
                                                                    response)</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-2 mx-auto w-50">
                                                    <a href="" class="btn btn-secondary w-100">
                                                        Generate More</a>
                                                    <a href="" class="btn orangeBtn w-100">
                                                        Select</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="entertxt w-100">
                    <div class="position-relative">
                        <input type="text" class="form-control" placeholder="Ask me anything..." />
                        <button type="button" class="sendBtn orangeBtn" data-bs-toggle="modal"
                            data-bs-target="#demoModal">Send
                            <img src="{{ asset('ai-images/send-white-icon.svg') }}" alt=""
                                width="16"></button>
                    </div>
                </div>
            </div>
            <div class="chatRightside position-relative previewShow">
                {{-- <div class="previewToggle">
                    <i class="fa-solid fa-angle-right"></i>
                </div> --}}
                <div class="d-flex h-100 flex-column iframe-mobile ">
                    <div class="aiSurveyPrivew h-100 d-flex flex-column">
                        <div class="overflow-x-auto h-100">
                            <div class="questionCard">
                                <div class="">
                                    <h3 class="fw-bold">📋 Employee Feedback Template 1</h3>
                                    <p><strong>Purpose:</strong> Gather feedback on overall job satisfaction</p>
                                    <p><strong>Duration:</strong> 3–5 mins</p>
                                    <div style="margin-top:8px">
                                        <div class="question-row d-flex align-items-center justify-content-between mb-3">
                                            <label>On a of 1-10, how satisfied are you with
                                                your job?</label>
                                            <div style="margin-left:12px">
                                                <select class="form-select fs-8">
                                                    <option value="number" selected="">0–10</option>
                                                    <option value="text">1</option>
                                                    <option value="text">2</option>
                                                    <option value="text">3</option>
                                                    <option value="text">4</option>
                                                    <option value="text">5</option>
                                                    <option value="text">6</option>
                                                    <option value="text">7</option>
                                                    <option value="text">8</option>
                                                    <option value="text">9</option>
                                                    <option value="text">10</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="question-row d-flex align-items-center justify-content-between mb-3">
                                            <label>Do you feel valued in your role?</label>
                                            <div style="margin-left:12px">
                                                <select class="form-select fs-8">
                                                    <option value="yesno" selected="">Yes/No</option>
                                                    <option value="text">1</option>
                                                    <option value="text">2</option>
                                                    <option value="text">3</option>
                                                    <option value="text">4</option>
                                                    <option value="text">5</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="question-row d-flex align-items-center justify-content-between mb-3">
                                            <label>Are you satisfied with the communication within
                                                the company?</label>
                                            <div style="margin-left:12px">
                                                <select class="form-select fs-8">
                                                    <option value="yesno" selected="">Yes/No</option>
                                                    <option value="text">1</option>
                                                    <option value="text">2</option>
                                                    <option value="text">3</option>
                                                    <option value="text">4</option>
                                                    <option value="text">5</option>
                                                    <option value="text">6</option>
                                                    <option value="text">7</option>
                                                    <option value="text">8</option>
                                                    <option value="text">9</option>
                                                    <option value="text">10</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="question-row d-flex align-items-center justify-content-between mb-3">
                                            <label>How likely are you to recommend this company as
                                                a great place to work?</label>
                                            <div style="margin-left:12px">
                                                <select class="form-select fs-8">
                                                    <option value="5point" selected="">0–5</option>
                                                    <option value="text">1</option>
                                                    <option value="text">2</option>
                                                    <option value="text">3</option>
                                                    <option value="text">4</option>
                                                    <option value="text">5</option>
                                                    <option value="text">6</option>
                                                    <option value="text">7</option>
                                                    <option value="text">8</option>
                                                    <option value="text">9</option>
                                                    <option value="text">10</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="question-row d-flex align-items-center justify-content-between mb-3">
                                            <label>Please share any additional feedback or
                                                suggestions for improvement.</label>
                                            <div style="margin-left:12px">
                                                <select class="form-select fs-8">
                                                    <option value="text" selected="">Text</option>
                                                    <option value="text" selected="">(text box for
                                                        response)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="">
                                    <h3 class="fw-bold">📋 Employee Feedback Template 2</h3>
                                    <p><strong>Purpose:</strong> Gather feedback on overall job satisfaction
                                    </p>
                                    <p><strong>Duration:</strong> 3–5 mins</p>
                                    <div style="margin-top:8px">
                                        <div class="question-row d-flex align-items-center justify-content-between mb-3">
                                            <label>On a of 1-10, how satisfied are you with
                                                your job?</label>
                                            <div style="margin-left:12px">
                                                <select class="form-select fs-8">
                                                    <option value="number" selected="">0–10</option>
                                                    <option value="text">1</option>
                                                    <option value="text">2</option>
                                                    <option value="text">3</option>
                                                    <option value="text">4</option>
                                                    <option value="text">5</option>
                                                    <option value="text">6</option>
                                                    <option value="text">7</option>
                                                    <option value="text">8</option>
                                                    <option value="text">9</option>
                                                    <option value="text">10</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="question-row d-flex align-items-center justify-content-between mb-3">
                                            <label>Do you feel valued in your role?</label>
                                            <div style="margin-left:12px">
                                                <select class="form-select fs-8">
                                                    <option value="yesno" selected="">Yes/No</option>
                                                    <option value="text">1</option>
                                                    <option value="text">2</option>
                                                    <option value="text">3</option>
                                                    <option value="text">4</option>
                                                    <option value="text">5</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="question-row d-flex align-items-center justify-content-between mb-3">
                                            <label>Are you satisfied with the communication within
                                                the company?</label>
                                            <div style="margin-left:12px">
                                                <select class="form-select fs-8">
                                                    <option value="yesno" selected="">Yes/No</option>
                                                    <option value="text">1</option>
                                                    <option value="text">2</option>
                                                    <option value="text">3</option>
                                                    <option value="text">4</option>
                                                    <option value="text">5</option>
                                                    <option value="text">6</option>
                                                    <option value="text">7</option>
                                                    <option value="text">8</option>
                                                    <option value="text">9</option>
                                                    <option value="text">10</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="question-row d-flex align-items-center justify-content-between mb-3">
                                            <label>How likely are you to recommend this company as
                                                a great place to work?</label>
                                            <div style="margin-left:12px">
                                                <select class="form-select fs-8">
                                                    <option value="5point" selected="">0–5</option>
                                                    <option value="text">1</option>
                                                    <option value="text">2</option>
                                                    <option value="text">3</option>
                                                    <option value="text">4</option>
                                                    <option value="text">5</option>
                                                    <option value="text">6</option>
                                                    <option value="text">7</option>
                                                    <option value="text">8</option>
                                                    <option value="text">9</option>
                                                    <option value="text">10</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="question-row d-flex align-items-center justify-content-between mb-3">
                                            <label>Please share any additional feedback or
                                                suggestions for improvement.</label>
                                            <div style="margin-left:12px">
                                                <select class="form-select fs-8">
                                                    <option value="text" selected="">Text</option>
                                                    <option value="text" selected="">(text box for
                                                        response)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="survey-footer text-center "
                            style="
                            background-color: transparent;
                            color: #000000;
                            padding: 8px 0 0 ;
                        ">
                            <ul class="btmBtn">
                                <li>
                                    <button type="button">Customize Selected</button>
                                </li>
                                <li>
                                    <button type="button">Finalize Template</button>
                                </li>
                                <li>
                                    <button type="button">Download JSON</button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
