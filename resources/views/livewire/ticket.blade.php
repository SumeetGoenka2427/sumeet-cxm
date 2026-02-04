<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        <div class="row ticketsAll px-1">
            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between  w-100">
                        <div>
                            <p class="fs-8 fw-medium">Open Tickets</p>
                            <span class="fs-4 fw-bold text-black">257</span>
                        </div>
                        <div>
                            <p class="fs-8 fw-medium text-end pb-2">Overdue</p>
                            <div class="form-check form-switch">
                                <input class="form-check-input d-none" type="checkbox" id="overdueCheck0">
                                <label for="overdueCheck0" class="toggleSwitch"></label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <p class="fs-8 fw-medium">In-Progress Tickets</p>
                    <span class="fs-4 fw-bold text-black">10</span>
                </div>
            </div>
            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <p class="fs-8 fw-medium">Completed Tickets</p>
                    <span class="fs-4 fw-bold text-black">10</span>
                </div>
            </div>
            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <p class="fs-8 fw-medium">Closed Tickets</p>
                    <span class="fs-4 fw-bold text-black">10</span>
                </div>
            </div>
        </div>
        <div class="cardBox">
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
                                <div class="d-flex align-items-center gap-2"><i class="fas fa-star text-primary"></i>
                                    CSAT Survey</div>
                            </td>
                            <td class="text-start"><span class="badge-urgent"><i class="fas fa-exclamation-circle"></i>
                                    High</span></td>
                            <td class="text-start">
                                <span class="badge-progress">In Progress</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center border-0 gap-2"><img
                                        class="agent-avatar rounded-circle" src="{{ asset('dashboard-img/10.jpg') }}"
                                        alt=""> Alex Thompson</div>
                            </td>
                            <td>
                                #223345
                            </td>
                            <td>3</td>
                            <td><a class="mt-0 btn btn-sm bg-light text-black" href="{{ route('ticket-overview') }}">
                                    <i class="far fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td class="text-center fw-semibold">1</td>
                            <td class="text-start">
                                <div class="d-flex align-items-center gap-2"><i class="fas fa-star text-primary"></i>
                                    NPS Survey</div>
                            </td>
                            <td class="text-start"><span class="badge-purple"><i class="fas fa-exclamation-circle"></i>
                                    Low</span></td>
                            <td class="text-start">
                                <span class="badge-resolved">Resolved</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center border-0 gap-2"><img
                                        class="agent-avatar rounded-circle" src="{{ asset('dashboard-img/10.jpg') }}"
                                        alt=""> Alex Thompson</div>
                            </td>
                            <td>
                                #223345
                            </td>
                            <td>8</td>
                            <td><a class="mt-0 btn btn-sm bg-light text-black" href="{{ route('ticket-overview') }}">
                                    <i class="far fa-eye"></i></a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
