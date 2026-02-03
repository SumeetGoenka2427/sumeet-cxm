<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')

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
                            <th class="text-start">Customer Name</th>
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
                                <div class="d-flex align-items-center border-0 gap-2"><img
                                        class="agent-avatar rounded-circle"
                                        src="{{ asset('dashboard-img/profile.png') }}" alt=""> Sarah Mitchell
                                </div>
                            </td>
                            <td><a class="mt-0 btn btn-sm bg-light text-black" href="{{ route('ticket-overview') }}"> <i class="far fa-eye"></i></a></td>
                        </tr>
                        <tr>
                            <td class="text-center fw-semibold">1</td>
                            <td class="text-start">
                                <div class="d-flex align-items-center gap-2"><i class="fas fa-star text-primary"></i>
                                    CSAT Survey</div>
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
                                <div class="d-flex align-items-center border-0 gap-2"><img
                                        class="agent-avatar rounded-circle"
                                        src="{{ asset('dashboard-img/profile.png') }}" alt=""> Sarah Mitchell
                                </div>
                            </td>
                            <td><a class="mt-0 btn btn-sm bg-light text-black" href="{{ route('ticket-overview') }}"> <i class="far fa-eye"></i></a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
