@extends('demo.app')

@section('content')
    <div class="mainDiv">
        <div class="contentDiv d-flex flex-wrap">
            <div class="newChatLeft">
                <div class="maintxt">
                    <div class="newChatBtn">
                        <a href="new-chat.html" class="btnChat"><i class="bi bi-plus-circle"></i> New Chat</a>
                    </div>

                    <div class="queryBody">
                        <div class="queryGroup">
                            <div class="queryOut">
                                <div class="d-flex align-items-center gap-2 justify-content-end w-100">
                                    <div class="queryTxt">
                                        <h4>Show me the result</h4>
                                    </div>
                                    <div class="profile">
                                        <img src="{{ asset('dashboard-img/user-1.png') }}" alt="" />
                                    </div>
                                </div>
                            </div>
                            <div class="queryIn">
                                <div class="profile">
                                    <img src="{{ asset('dashboard-img/cxm.png') }}" alt="" />
                                </div>
                                <div class="">
                                    <p>
                                        Essays and stories are distinct yet
                                        powerful formats, each serving
                                        different purposes and appealing to
                                        varied audiences:
                                    </p>

                                    <p>
                                        <b>Purpose:</b> Tone is often
                                        formal, analytical, or persuasive.
                                        It reflects the writer's stance on
                                        the subject and remains consistent
                                        to maintain credibility. For
                                        example, a research essay might
                                        adopt an authoritative tone, whereas
                                        a personal essay might lean towards
                                        a reflective tone.
                                    </p>

                                    <p>
                                        <b>Essays :</b> Essays are
                                        analytical or argumentative,
                                        focusing on explaining, examining,
                                        or persuading. They're ideal for
                                        presenting ideas logically and
                                        supporting them with evidence.
                                    </p>

                                    <p>
                                        <b>Stories:</b> Stories are creative
                                        and narrative-driven, aiming to
                                        entertain, evoke emotions, or
                                        immerse readers in a fictional or
                                        real-world experience.
                                    </p>

                                    <h3>Graphical Representation</h3>
                                    <figure>
                                        <img src="{{ asset('dashboard-img/graph.png') }}" alt="" />
                                    </figure>
                                    <div class="d-flex align-items-center gap-2 mt-3">
                                        <button type="button" class="bg-transparent border-0">
                                            <img src="{{ asset('dashboard-img/copyimg.svg') }}" alt=""
                                                width="15" />
                                        </button>
                                        <button type="button" class="bg-transparent border-0">
                                            <img src="{{ asset('dashboard-img/like.svg') }}" alt=""
                                                width="15" />
                                        </button>
                                        <button type="button" class="bg-transparent border-0">
                                            <img src="{{ asset('dashboard-img/dislike.svg') }}" alt=""
                                                width="15" />
                                        </button>
                                        <button type="button" class="bg-transparent border-0">
                                            <img src="{{ asset('dashboard-img/share.svg') }}" alt=""
                                                width="15" />
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="queryOut">
                                <div class="d-flex align-items-center gap-2 justify-content-end w-100 mb-3">
                                    <div class="queryTxt">
                                        <h4></h4>
                                    </div>
                                    <div class="profile">
                                        <img src="{{ asset('dashboard-img/user-1.png') }}" alt="" />
                                    </div>
                                </div>
                                <ul>
                                    <li>
                                        <a href="">Make an information decision</a>
                                    </li>
                                    <li>
                                        <a href="">Lorem Ipsum simply dummy
                                            text</a>
                                    </li>
                                    <li>
                                        <a href="">Make an informed decision</a>
                                    </li>
                                    <li>
                                        <a href="">start your research</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="queryIn">
                                <div class="profile">
                                    <img src="{{ asset('dashboard-img/cxm.png') }}" alt="" />
                                </div>
                                <div class="">
                                    <p>
                                        he evidence clearly demonstrates
                                        that renewable energy is not only
                                        environmentally essential but also
                                        economically beneficial for
                                        long-term sustainability.
                                        Policymakers must prioritize
                                        investment in clean energy to
                                        safeguard our planet for future
                                        generations.
                                    </p>

                                    <div class="queryTxt">
                                        <h4 class="mb-2">
                                            For account level information
                                            follow below verification
                                            parameters Optional(any three
                                            for Chat ):
                                        </h4>

                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th class="srNo">
                                                        Sr. No
                                                    </th>
                                                    <th>Parameter</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>
                                                        Full name as per the
                                                        loan account
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>
                                                        Sanctioned loan
                                                        amount
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>EMI amount</td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>EMI due date</td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>Date of birth</td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>PAN card number</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 mt-3">
                                        <button type="button" class="bg-transparent border-0">
                                            <img src="{{ asset('dashboard-img/copyimg.svg') }}" alt=""
                                                width="15" />
                                        </button>
                                        <button type="button" class="bg-transparent border-0">
                                            <img src="{{ asset('dashboard-img/like.svg') }}" alt=""
                                                width="15" />
                                        </button>
                                        <button type="button" class="bg-transparent border-0">
                                            <img src="{{ asset('dashboard-img/dislike.svg') }}" alt=""
                                                width="15" />
                                        </button>
                                        <button type="button" class="bg-transparent border-0">
                                            <img src="{{ asset('dashboard-img/share.svg') }}" alt=""
                                                width="15" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="queryOut">
                                <div class="d-flex align-items-center gap-2 justify-content-end w-100 mb-3">
                                    <div class="queryTxt">
                                        <h4></h4>
                                    </div>
                                    <div class="profile">
                                        <img src="{{ asset('dashboard-img/user-1.png') }}" alt="" />
                                    </div>
                                </div>
                                <ul>
                                    <li>
                                        <a href="">Can you provide more examples
                                            of tone?
                                        </a>
                                    </li>
                                    <li>
                                        <a href="">How can I create a persuasive
                                            tone in my writing?
                                        </a>
                                    </li>
                                    <li>
                                        <a href="">What are some writing formats I
                                            can choose from?</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="entertxt">
                    <div class="position-relative">
                        <textarea class="form-control" placeholder="Ask me anything..."></textarea>
                        <button type="button" class="sendBtn" data-bs-toggle="modal" data-bs-target="#demoModal">
                            <img src="{{ asset('dashboard-img/send-icon.svg') }}" alt="" width="16" />
                        </button>
                    </div>
                </div>
            </div>
            <div class="chatRightside">
                <h3 class="d-flex align-items-center justify-content-between gap-3">
                    All Prompts
                    <a href="#promptsModal" data-bs-toggle="modal" class="text-primary">View All</a>
                </h3>
                <ul class="recentList">
                    <li>
                        <a href="">I paid for express shipping through..</a>
                    </li>
                    <li>
                        <a href="">I requested a specific delivery time....</a>
                    </li>
                    <li>
                        <a href="">The tracking system is so confusi....</a>
                    </li>
                    <li>
                        <a href="">I paid for express shipping through..</a>
                    </li>
                </ul>
                <hr />
                <h3 class="d-flex align-items-center justify-content-between gap-3">
                    Recent Search
                    <a href="#recentModal" data-bs-toggle="modal" class="text-primary">View All</a>
                </h3>
                <ul class="recentList">
                    <li>
                        <a href="">Lorem Ipsum simply dummy text here...</a>
                    </li>
                    <li>
                        <a href="">It is for typesetting industry and is
                            used...</a>
                    </li>
                    <li>
                        <a href="">Lorem Ipsum simply dummy text here...</a>
                    </li>
                    <li>
                        <a href="">I paid for express shipping through..</a>
                    </li>
                    <li>
                        <a href="">Lorem Ipsum simply dummy text here...</a>
                    </li>
                    <li>
                        <a href="">I paid for express shipping through..</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="modal fade promptsModal" id="promptsModal">
        <div class="modal-dialog">
            <div class="modal-content border-0 rounded-1">
                <div class="modal-header">
                    <h1 class="modal-title fs-6 fw-semibold">
                        All Prompts
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="allList">
                        <li>
                            <a href="">
                                <span>1.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>2.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>3.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>4.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>5.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>6.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>7.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>8.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>9.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>10.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="modal-footer justify-content-center border-0">
                    <button type="button" class="btn btn-primary">
                        Search
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade promptsModal" id="recentModal">
        <div class="modal-dialog">
            <div class="modal-content border-0 rounded-1">
                <div class="modal-header">
                    <h1 class="modal-title fs-6 fw-semibold">
                        Recent Search
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="allList">
                        <li>
                            <a href="">
                                <span>1.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>2.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>3.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>4.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>5.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>6.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>7.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>8.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>9.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <span>10.</span>
                                <p>
                                    Lorem Ipsum simply dummy text for
                                    typesetting industry. lorem ipsum is
                                    officially demo
                                </p>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="modal-footer justify-content-center border-0">
                    <button type="button" class="btn btn-primary">
                        Search
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
