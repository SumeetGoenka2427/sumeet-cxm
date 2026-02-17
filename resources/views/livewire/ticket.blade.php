<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        <div class="row ticketsAll px-1">

            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
<<<<<<< HEAD
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <p class="fs-8 fw-medium mb-0">Overall Sentiment</p>
                           <div class="icon-box bg-soft-green">😊</div>
                        </div>
                        <span class="fs-4 fw-bold text-black">257</span>
=======
                    <div class="d-flex justify-content-between w-100">
                        <div>
                            <p class="fs-8 fw-medium">Open Tickets</p>
                            <span class="fs-4 fw-bold text-black">
                                {{ $openCount }}
                            </span>
                        </div>
                        {{-- <div>
                            <p class="fs-8 fw-medium text-end pb-2">Overdue</p>
                            <div class="form-check form-switch">
                                <input class="form-check-input d-none" type="checkbox" id="overdueCheck0">
                                <label for="overdueCheck0" class="toggleSwitch"></label>
                            </div>
                        </div> --}}
>>>>>>> 115f133c8471167bdaf28636b3c5e5fb66745e2d
                    </div>

                </div>
            </div>

            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
<<<<<<< HEAD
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
=======
                    <p class="fs-8 fw-medium">In-Progress Tickets</p>
                    <span class="fs-4 fw-bold text-black">
                        {{ $inProgressCount }}
                    </span>
>>>>>>> 115f133c8471167bdaf28636b3c5e5fb66745e2d
                </div>
            </div>

            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
<<<<<<< HEAD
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
=======
                    <p class="fs-8 fw-medium">Closed Tickets</p>
                    <span class="fs-4 fw-bold text-black">
                        {{ $closedCount }}
                    </span>
>>>>>>> 115f133c8471167bdaf28636b3c5e5fb66745e2d
                </div>
            </div>

        </div>

        <div class="cardBox">
<<<<<<< HEAD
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
=======
            <div class="table-responsive">
                <table class="table align-middle tableDivBox">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th style="width: 5%;">#</th>
                            <th class="text-start">Survey Type</th>
                            <th class="text-start">Priority</th>
                            <th class="text-start">Status</th>
                            <th class="text-start">Assigned To</th>
                            {{-- <th class="text-start">Customer Id</th> --}}
                            <th class="text-start">NPS Score</th>
                            <th class="text-start">Instance Type</th>
                            <th class="text-start">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vocData as $index => $voc)
                            <tr>
                                <td class="text-center fw-semibold">
                                    {{ $vocData->firstItem() + $index }}
                                </td>

                                <td class="text-start">
                                    <div class="d-flex align-items-center gap-2">
                                        {{-- <i class="fas fa-star text-primary"></i> --}}
                                        {{ $voc->vocAlerts->touchpoint ?? 'NPS Survey' }}
                                    </div>
                                </td>

                                <td class="text-start">
                                    @php
                                        $priority = $voc->vocAlerts->priority_level ?? 'Unknown';
                                    @endphp

                                    @if ($priority == 'High')
                                        <span class="badge-urgent">
                                            <i class="fas fa-exclamation-circle"></i> High
                                        </span>
                                    @elseif ($priority == 'Medium')
                                        <span class="badge-purple">
                                            <i class="fas fa-exclamation-circle"></i> Medium
                                        </span>
                                    @elseif ($priority == 'Low')
                                        <span class="badge-purple">
                                            <i class="fas fa-exclamation-circle"></i> Low
                                        </span>
                                    @else
                                        <span class="badge-secondary">
                                            <i class="fas fa-exclamation-circle"></i> Unknown
                                        </span>
                                    @endif
                                </td>

                                <td class="text-start">
                                    @php
                                        $status = $voc->action_status ?? null;
                                        $label = config("constants.ticket_status.$status");
                                        $badge = config("constants.ticket_badges.$status");
                                    @endphp

                                    @if ($label && $badge)
                                        <span class="{{ $badge }}">{{ $label }}</span>
                                    @else
                                        <span class="badge-secondary">Unknown</span>
                                    @endif
                                </td>


                                <td>
                                    <div class="d-flex align-items-center border-0 gap-2">
                                        {{-- <img class="agent-avatar rounded-circle"
                                            src="{{ asset('dashboard-img/10.jpg') }}" alt=""> --}}
                                        {{ optional($voc->vocAlerts->employees)->emp_name ?? '-' }}
                                    </div>
                                </td>
                                {{-- <td>
                                    {{ optional($voc->vocAlerts->customer)->cust_acc_no ?? '-' }}
                                </td> --}}

                                <td class="text-center">
                                    {{ $voc->vocAlerts->nps_score }}
                                </td>

                                <td>
                                    @php
                                        $action_level = $voc->action_level ?? 'Unknown';
                                    @endphp

                                    @if ($action_level == 'WARNING')
                                        <span class="badge-urgent">
                                            <i class="fas fa-exclamation-circle"></i> WARNING
                                        </span>
                                    @elseif ($action_level == 'OFF_DUTY')
                                        <span class="badge-urgent">
                                            <i class="fas fa-exclamation-circle"></i> OFF_DUTY
                                        </span>
                                    @elseif ($action_level == 'TRAINING')
                                        <span class="badge-purple">
                                            <i class="fas fa-exclamation-circle"></i> TRAINING
                                        </span>
                                    @else
                                        <span class="badge-secondary">
                                            <i class="fas fa-exclamation-circle"></i> Unknown
                                        </span>
                                    @endif
                                </td>


                                <td>
                                    <a class="mt-0 btn btn-sm bg-light text-black"
                                        href="{{ route('ticket-overview', base64_encode($voc->id)) }}">
                                        <i class="far fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    No tickets found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">
                    {{ $vocData->links() }}
>>>>>>> 115f133c8471167bdaf28636b3c5e5fb66745e2d
                </div>
            </div>
        </div>
    </div>
</div>
