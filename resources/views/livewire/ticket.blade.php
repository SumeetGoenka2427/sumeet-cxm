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
                            <th class="text-start">Customer Id</th>
                            <th class="text-start">Score</th>
                            <th class="text-start"></th>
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
                                        {{ $voc->touchpoint ?? 'NPS Survey' }}
                                    </div>
                                </td>

                                <td class="text-start">
                                    @php
                                        $priority = $voc->priority_level ?? 'Unknown';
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
                                    @php $status = $voc->tracker->action_status ?? null; @endphp

                                    @if ($status == 'Open')
                                        <span class="badge-progress">Open</span>
                                    @elseif ($status == 'In Progress')
                                        <span class="badge-progress">In Progress</span>
                                    @elseif ($status == 'Closed')
                                        <span class="badge-resolved">Closed</span>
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
                                <td>
                                    {{ optional($voc->vocAlerts->customer)->cust_acc_no ?? '-' }}
                                </td>

                                <td>
                                    {{ $voc->vocAlerts->nps_score }}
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
                </div>
            </div>
        </div>
    </div>
</div>
