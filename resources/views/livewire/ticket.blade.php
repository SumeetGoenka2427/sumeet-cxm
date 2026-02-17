<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        <div class="row ticketsAll px-1">
            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <p class="fs-8 fw-medium mb-0">Overall Sentiment</p>
                           <div class="icon-box bg-soft-green">😊</div>
                        </div>
                        <span class="fs-4 fw-bold text-black">257</span>
                    </div>

                </div>
            </div>
            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <p class="fs-8 fw-medium mb-0">In-Progress Tickets</p>
                        <div class="icon-box bg-soft-green"><img src="{{ asset('dashboard-img/work-progress.svg') }}"
                                alt="" width="15"></div>
                    </div>

                    <span class="fs-4 fw-bold text-black">10</span>
                </div>
            </div>
            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <p class="fs-8 fw-medium mb-0">Completed Tickets</p>
                        <div class="icon-box bg-soft-green"><img
                                src="{{ asset('dashboard-img/completed-tickets.svg') }}" alt="" width="15"></div>
                    </div>


                    <span class="fs-4 fw-bold text-black">10</span>
                </div>
            </div>
            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <p class="fs-8 fw-medium mb-0">Closed Tickets</p>
                        <div class="icon-box bg-soft-green"><img src="{{ asset('dashboard-img/completed-tickets.svg') }}"
                                alt="" width="15"></div>
                    </div>

                    <span class="fs-4 fw-bold text-black">10</span>
                    <hr class="my-1">
                    <div class="d-flex align-items-center justify-content-between">
                        <p class="fs-8 fw-medium mb-0">Auto <span class="fs-7 fw-bold text-black d-block">8</span></p>
                        <p class="fs-8 fw-medium mb-0">Manual <span class="fs-7 fw-bold text-black d-block">2</span></p>

                    </div>
                </div>
            </div>
        </div>
        <div class="cardBox">
            <ul class="nav nav-tabs cstmTabPane mb-4">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#autoTabs"
                        type="button">Auto</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#manualTabs"
                        type="button">Manual</button>
                </li>
            </ul>
            <div class="tab-content mt-3">
                <div class="tab-pane fade show active" id="autoTabs">
                    <div class="table-responsive">
                        <table class="table align-middle tableDivBox">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th style="width: 5%;">#</th>
                                    <th class="text-start">Survey Type</th>
                                    <th class="text-start">Priority</th>
                                    <th class="text-start">Status</th>
                                    <th class="text-start">Assigned To</th>
                                    <th class="text-start">Customer Id</th>
                                    <th class="text-start">Score</th>
                                    <th class="text-start"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center fw-semibold">1</td>
                                    <td class="text-start">
                                        <div class="d-flex align-items-center gap-2"><i
                                                class="fas fa-star text-primary"></i>
                                            CSAT Survey</div>
                                    </td>
                                    <td class="text-start"><span class="badge-urgent"><i
                                                class="fas fa-exclamation-circle"></i>
                                            High</span></td>
                                    <td class="text-start">
                                        <span class="badge-progress">In Progress</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center border-0 gap-2"><img
                                                class="agent-avatar rounded-circle"
                                                src="{{ asset('dashboard-img/10.jpg') }}" alt=""> Alex Thompson
                                        </div>
                                    </td>
                                    <td>
                                        #223345
                                    </td>
                                    <td>3</td>
                                    <td><a class="mt-0 btn btn-sm bg-light text-black"
                                            href="{{ route('ticket-overview') }}">
                                            <i class="far fa-eye"></i></a></td>
                                </tr>
                                <tr>
                                    <td class="text-center fw-semibold">1</td>
                                    <td class="text-start">
                                        <div class="d-flex align-items-center gap-2"><i
                                                class="fas fa-star text-primary"></i>
                                            NPS Survey</div>
                                    </td>
                                    <td class="text-start"><span class="badge-purple"><i
                                                class="fas fa-exclamation-circle"></i>
                                            Low</span></td>
                                    <td class="text-start">
                                        <span class="badge-resolved">Resolved</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center border-0 gap-2"><img
                                                class="agent-avatar rounded-circle"
                                                src="{{ asset('dashboard-img/10.jpg') }}" alt=""> Alex Thompson
                                        </div>
                                    </td>
                                    <td>
                                        #223345
                                    </td>
                                    <td>8</td>
                                    <td><a class="mt-0 btn btn-sm bg-light text-black"
                                            href="{{ route('ticket-overview') }}">
                                            <i class="far fa-eye"></i></a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade  " id="manualTabs">
                    <div class="table-responsive">
                        <table class="table align-middle tableDivBox">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th style="width: 5%;">#</th>
                                    <th class="text-start">Survey Type</th>
                                    <th class="text-start">Priority</th>
                                    <th class="text-start">Status</th>
                                    <th class="text-start">Assigned To</th>
                                    <th class="text-start">Customer Id</th>
                                    <th class="text-start">Score</th>
                                    <th class="text-start"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center fw-semibold">1</td>
                                    <td class="text-start">
                                        <div class="d-flex align-items-center gap-2"><i
                                                class="fas fa-star text-primary"></i>
                                            CSAT Survey</div>
                                    </td>
                                    <td class="text-start"><span class="badge-urgent"><i
                                                class="fas fa-exclamation-circle"></i>
                                            High</span></td>
                                    <td class="text-start">
                                        <span class="badge-progress">In Progress</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center border-0 gap-2"><img
                                                class="agent-avatar rounded-circle"
                                                src="{{ asset('dashboard-img/10.jpg') }}" alt=""> Alex
                                            Thompson
                                        </div>
                                    </td>
                                    <td>
                                        #223345
                                    </td>
                                    <td>3</td>
                                    <td><a class="mt-0 btn btn-sm bg-light text-black"
                                            href="{{ route('ticket-overview') }}">
                                            <i class="far fa-eye"></i></a></td>
                                </tr>
                                <tr>
                                    <td class="text-center fw-semibold">1</td>
                                    <td class="text-start">
                                        <div class="d-flex align-items-center gap-2"><i
                                                class="fas fa-star text-primary"></i>
                                            NPS Survey</div>
                                    </td>
                                    <td class="text-start"><span class="badge-purple"><i
                                                class="fas fa-exclamation-circle"></i>
                                            Low</span></td>
                                    <td class="text-start">
                                        <span class="badge-resolved">Resolved</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center border-0 gap-2"><img
                                                class="agent-avatar rounded-circle"
                                                src="{{ asset('dashboard-img/10.jpg') }}" alt=""> Alex
                                            Thompson
                                        </div>
                                    </td>
                                    <td>
                                        #223345
                                    </td>
                                    <td>8</td>
                                    <td><a class="mt-0 btn btn-sm bg-light text-black"
                                            href="{{ route('ticket-overview') }}">
                                            <i class="far fa-eye"></i></a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
