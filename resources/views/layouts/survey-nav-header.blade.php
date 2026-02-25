    <div class="mainHeader surveyHeader d-flex align-items-center">
        <div class="d-flex gap-3 align-items-center">
            <button id="sidebarToggle" class="sidebarToggle d-md-none" type="button"><i class="bi bi-list"></i></button>
            <figure class="mb-0 d-md-none">
                <img src="{{ asset('dashboard-img/logo-old.svg') }}" alt="">
            </figure>
        </div>
        {{-- <div class="headSearch d-none d-md-block">
            <input type="text" class="form-control" placeholder="Search...">
        </div> --}}
        <ul class="d-flex align-items-center gap-3 mb-0 list-unstyled headrRightMenu justify-content-end ms-auto">
            <li class="dropdown">
                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"><i
                        class="bi bi-gear-fill"></i></button>
                <ul class="dropdown-menu">
                    {{-- <li><button type="button" id='light' class="dropdown-item"><i
                                class="bi bi-brightness-high-fill me-2"></i>
                            Light</button></li>
                    <li><button type="button" id='dark' class="dropdown-item"><i class="bi bi-moon-fill me-2"></i>
                            Dark</button></li>
                    <li><button type="button" id='auto' class="dropdown-item"><i
                                class="bi bi-circle-half me-2"></i>
                            Auto</button></li>
                    <li class="d-flex align-items-center gap-2 navbar-vertical-divider my-2">
                        <span class="fs-8 fw-medium text-nowrap">Sidebar Theme</span>
                        <span class="w-100">
                            <hr class="my-0">
                        </span>
                    </li> --}}
                    <li><button type="button" id='transparentside'class="dropdown-item sideThemeBtn">
                            <img src="{{ asset('dashboard-img/default.png') }}" alt="" width="30">
                            Transparent</button></li>
                    <li><button type="button" id='cardsidebar' class="dropdown-item sideThemeBtn"><img
                                src="{{ asset('dashboard-img/card.png') }}" alt="" width="30">
                            Card</button></li>
                    <li><button type="button" id='vibrantsidebar' class="dropdown-item sideThemeBtn"><img
                                src="{{ asset('dashboard-img/vibrant.png') }}" alt="" width="30">
                            Vibrant</button></li>
                    <li><button type="button" id='invertedsidebar' class="dropdown-item sideThemeBtn"><img
                                src="{{ asset('dashboard-img/inverted.png') }}" alt="" width="30">
                            Inverted</button></li>
                </ul>
            </li>
            <li class="dropdown">
                <button type="button" class="dropdown-toggle notificationToggle position-relative"
                    data-bs-toggle="dropdown"><i class="bi bi-bell-fill"></i></button>
                <div class="dropdown-menu notificationDropdown px-0 py-3">
                    <div class="row justify-content-between align-items-center mb-3 px-3">
                        <div class="col-auto">
                            <h6 class="card-header-title mb-0">Notifications</h6>
                        </div>
                        <div class="col-auto ps-0 ps-sm-3"><a class="text-orange fs-7 fw-normal" href="#">Mark
                                all as
                                read</a></div>
                    </div>
                    {{-- <div class="list-group list-group-flush fw-normal">
                        <div class="list-group-title border-bottom fs-8 px-3 mt-2 pb-2">NEW</div>
                        <div class="list-group-item p-0">
                            <a class="notificationList" href="#!">
                                <figure>
                                    <img class="rounded-circle" src="{{ asset('dashboard-img/1-thumb.png') }}"
                                        alt="">
                                </figure>

                                <div class="notification-body">
                                    <p class="mb-1"><strong>Emma Watson</strong> replied to your comment :
                                        "Hello
                                        world 😍"</p>
                                    <span class="notification-time"><span class="me-2" role="img"
                                            aria-label="Emoji">💬</span>Just now</span>
                                </div>
                            </a>
                        </div>
                        <div class="list-group-item p-0">
                            <a class="notificationList notification-unread" href="#!">
                                <figure>
                                    <img class="rounded-circle" src="{{ asset('dashboard-img/1-thumb.png') }}"
                                        alt="">
                                </figure>

                                <div class="notification-body">
                                    <p class="mb-1"><strong>Emma Watson</strong> replied to your comment :
                                        "Hello
                                        world 😍"</p>
                                    <span class="notification-time"><span class="me-2" role="img"
                                            aria-label="Emoji">💬</span>Just now</span>
                                </div>
                            </a>
                        </div>
                        <div class="list-group-title border-bottom fs-8 px-3 mt-2 pb-2">EARLIER</div>
                        <div class="list-group-item p-0">
                            <a class="notificationList" href="#!">
                                <figure>
                                    <img class="rounded-circle" src="{{ asset('dashboard-img/1-thumb.png') }}"
                                        alt="">
                                </figure>

                                <div class="notification-body">
                                    <p class="mb-1"><strong>Emma Watson</strong> replied to your comment :
                                        "Hello
                                        world 😍"</p>
                                    <span class="notification-time"><span class="me-2" role="img"
                                            aria-label="Emoji">💬</span>Just now</span>
                                </div>
                            </a>
                        </div>
                        <div class="list-group-item p-0">
                            <a class="notificationList notification-unread" href="#!">
                                <figure>
                                    <img class="rounded-circle" src="{{ asset('dashboard-img/1-thumb.png') }}"
                                        alt="">
                                </figure>

                                <div class="notification-body">
                                    <p class="mb-1"><strong>Emma Watson</strong> replied to your comment :
                                        "Hello
                                        world 😍"</p>
                                    <span class="notification-time"><span class="me-2" role="img"
                                            aria-label="Emoji">💬</span>Just now</span>
                                </div>
                            </a>
                        </div>

                    </div> --}}
                    {{-- <div class="text-center px-3 pt-3 border-top">
                        <a class="text-orange fs-7 fw-normal" href="">View all</a>
                    </div> --}}
                </div>
            </li>
            <li class="dropdown">
                <!-- QR ICON ONLY -->
                <button type="button" class="dropdown-toggle btn btn-link p-0" data-bs-toggle="dropdown"
                    data-bs-auto-close="outside">
                    <i class="bi bi-share-fill"></i>
                </button>

                <!-- DROPDOWN -->
                <div class="dropdown-menu p-3 ">
                    <div class="shareDropdown">
                        <ul class="nav nav-tabs cstmTabPane mb-3">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#qrTabs"
                                    type="button">Scan QR</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#emailTabs"
                                    type="button">Email</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#messageTabs"
                                    type="button">Message</button>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active  text-center" id="qrTabs">
                                <h6 class="mb-3">Scan QR</h6>

                                <!-- BIG QR CODE -->
                                {!! QrCode::size(220)->generate('https://demo.surveycxm.com/cx-survey') !!}

                                <p class="mt-3 small text-muted">
                                    Scan to open survey
                                </p>
                            </div>
                            <div class="tab-pane fade" id="emailTabs">
                                <div class="surveyForm">
                                    <div class="form-group mb-3">
                                        <label for="" class="form-label">Email</label>
                                        <input type="email" id="emailInput" class="form-control"
                                            placeholder="Enter Email">
                                    </div>
                                    <div class="form-group text-center">
                                        <button type="button" onclick="sendEmail()" class="btn orangeBtn">
                                            Send
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="messageTabs">
                                <div class="surveyForm">

                                    <div class="form-group mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="text" id="phoneInput" class="form-control"
                                            placeholder="Enter phone number">
                                    </div>

                                    <div class="form-group text-center">
                                        <button type="button" onclick="sendSms()" class="btn orangeBtn">
                                            Send
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </li>
            {{-- <li class="dropdown">
                <button type="button" class="dropdown-toggle" data-bs-toggle="dropdown"><i
                        class="bi bi-grid-3x3-gap-fill"></i></button>
                <div class="dropdown-menu moreAppsDropdown p-3">
                    <div class="row text-center px-2">
                        <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                href=""><img class="rounded-circle" src="{{ asset('dashboard-img/3.jpg') }}"
                                    alt="" width="40" height="40">
                                <p class="mb-0 fw-medium fs-8">Account</p>
                            </a></div>
                        <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                href=""><img class="rounded" src="{{ asset('dashboard-img/themewagon.png') }}"
                                    alt="" width="40" height="40">
                                <p class="mb-0 fw-medium fs-8 pt-1">Themewagon</p>
                            </a></div>
                        <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                href=""><img class="rounded"
                                    src="{{ asset('dashboard-img/mailbluster.png') }}" alt="" width="40"
                                    height="40">
                                <p class="mb-0 fw-medium fs-8 pt-1">Mailbluster</p>
                            </a></div>
                        <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                href=""><img class="rounded" src="{{ asset('dashboard-img/google.png') }}"
                                    alt="" width="40" height="40">
                                <p class="mb-0 fw-medium fs-8 pt-1">Google</p>
                            </a></div>
                        <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                href=""><img class="rounded" src="{{ asset('dashboard-img/spotify.png') }}"
                                    alt="" width="40" height="40">
                                <p class="mb-0 fw-medium fs-8 pt-1">Spotify</p>
                            </a></div>
                        <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                href=""><img class="rounded" src="{{ asset('dashboard-img/steam.png') }}"
                                    alt="" width="40" height="40">
                                <p class="mb-0 fw-medium fs-8 pt-1">Steam</p>
                            </a></div>
                        <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                href=""><img class="rounded"
                                    src="{{ asset('dashboard-img/github-light.png') }}" alt=""
                                    width="40" height="40">
                                <p class="mb-0 fw-medium fs-8 pt-1">Github</p>
                            </a></div>
                        <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                href=""><img class="rounded" src="{{ asset('dashboard-img/discord.png') }}"
                                    alt="" width="40" height="40">
                                <p class="mb-0 fw-medium fs-8 pt-1">Discord</p>
                            </a></div>
                        <div class="col-4 px-1"><a class="d-block px-2 py-3 rounded-3 text-center"
                                href=""><img class="rounded" src="{{ asset('dashboard-img/xbox.png') }}"
                                    alt="" width="40" height="40">
                                <p class="mb-0 fw-medium fs-8 pt-1">xbox</p>
                            </a></div>

                    </div>
                </div>
            </li> --}}

            <li class="dropdown">
                <button class="dropdown-toggle profileToggle" type="button" id="profileDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <span><img src="{{ asset('dashboard-img/qdegrees-fav-icon.png') }}" alt=""></span>
                    {{-- {{ auth()->user()->name }} --}}
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                    <li>
                        <form class="mb-0" method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item ">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
        <script>
            function sendEmail() {

                const input = document.getElementById('emailInput');
                const email = input.value;

                fetch('/send-email', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            email: email
                        })
                    })
                    .then(res => res.json())
                    .then(data => {

                        alert(data.message);

                        if (data.success) {
                            input.value = ''; // reset field
                        }

                    })
                    .catch(() => alert('Something went wrong'));
            }
        </script>
        <script>
            function sendSms() {

                const input = document.getElementById('phoneInput');
                const phone = input.value;

                fetch('/send-sms-cx', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            phone: phone
                        })
                    })
                    .then(res => res.json())
                    .then(data => {

                        alert(data.message);

                        if (data.success) {
                            input.value = ''; // ← reset field
                        }

                    })
                    .catch(() => alert('Something went wrong'));
            }
        </script>
    </div>
