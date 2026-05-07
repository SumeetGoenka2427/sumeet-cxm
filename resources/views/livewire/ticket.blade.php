<div class="container">
    @livewire('survey.survey-sidebar', ['campaignId' => $campaignId])
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        <div class="row ticketsAll px-1">
            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="fs-8 fw-medium mb-0">All Tickets</p>
                        <div class="icon-box bg-soft-green">😊</div>
                    </div>

                    <span class="fs-4 fw-bold text-black">
                        {{ $allTickets }}
                    </span>
                </div>
            </div>
            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="fs-8 fw-medium mb-0">Open Tickets</p>
                            <div class="icon-box bg-soft-purple">✔️</div>
                        </div>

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

                </div>
            </div>

            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="fs-8 fw-medium mb-0">In-Progress Tickets</p>
                        <div class="icon-box bg-soft-green"><img src="{{ asset('dashboard-img/work-progress.svg') }}"
                                alt="" width="25"></div>
                    </div>
                    <span class="fs-4 fw-bold text-black">
                        {{ $inProgressCount }}
                    </span>
                </div>
            </div>

            <div class="col px-2 mb-3">
                <div class="cardBox h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="fs-8 fw-medium mb-0">Closed Tickets</p>
                        <div class="icon-box bg-soft-blue"><img src="{{ asset('dashboard-img/close-ticket.svg') }}"
                                alt="" width="20"></div>
                    </div>
                    <span class="fs-4 fw-bold text-black">
                        {{ $closedCount }}
                    </span>
                    {{-- <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="fs-8 fw-medium mb-0">Auto <span class="fs-7 fw-bold text-black d-block">
                                132
                            </span></p>
                        <p class="fs-8 fw-medium mb-0">Manual <span class="fs-7 fw-bold text-black d-block">
                                213
                            </span></p>

                    </div> --}}
                </div>
            </div>
        </div>

        <div class="cardBox">
            <ul class="nav nav-tabs cstmTabPane">
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab == 'autoTabs' ? 'active' : '' }}"
                        wire:click="$set('activeTab','autoTabs')" data-bs-toggle="tab" data-bs-target="#autoTabs">
                        Auto
                    </button>

                </li>
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab == 'manualTabs' ? 'active' : '' }}"
                        wire:click="$set('activeTab','manualTabs')" data-bs-toggle="tab" data-bs-target="#manualTabs">
                        Manual
                    </button>
                </li>
            </ul>
            <div class="tab-content mt-3">
                <div class="tab-pane fade {{ $activeTab == 'autoTabs' ? 'show active' : '' }}" id="autoTabs">
                    <div class="table-responsive">
                        <table class="table align-middle tableDivBox">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th style="width: 5%;">#</th>
                                    <th class="text-start">Ticket Id</th>
                                    <th class="text-start">Category</th>
                                    <th class="text-start">Priority</th>
                                    <th class="text-start">Status</th>
                                    <th class="text-start">Assigned To</th>
                                    {{-- <th class="text-start">Customer Id</th> --}}
                                    {{-- <th class="text-start">NPS Score</th> --}}
                                    {{-- <th class="text-start">Instance Type</th> --}}
                                    <th class="text-start">Loop</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($vocDataAuto as $index => $voc)
                                    @php
                                        $status = $voc->status;
                                        $label = config("constants.ticket_status.$status");
                                        $badge = config("constants.ticket_badges.$status");

                                        $assignedUser = $voc->assignedUser;
                                    @endphp
                                    <tr>

                                        <td class="text-center fw-semibold">
                                            {{ $vocDataAuto->firstItem() + $index }}
                                        </td>
                                        <td class="text-center fw-semibold">
                                            #{{ $voc->id }} </td>
                                        <td class="text-start">
                                            <div class="d-flex align-items-center gap-2">
                                                {{-- <i class="fas fa-star text-primary"></i> --}}
                                                {{ $voc->category ?? '-' }}
                                            </div>
                                        </td>

                                        <td class="text-start">
                                            @php
                                                $priority = strtolower($voc->priority_level) ?? 'Unknown';
                                            @endphp

                                            @if ($priority == 'high')
                                                <span class="badge-urgent">
                                                    <i class="fas fa-exclamation-circle"></i> High
                                                </span>
                                            @elseif ($priority == 'medium')
                                                <span class="badge-progress">
                                                    <i class="fas fa-exclamation-circle"></i> Medium
                                                </span>
                                            @elseif ($priority == 'low')
                                                <span class="badge-resolved">
                                                    <i class="fas fa-exclamation-circle"></i> Low
                                                </span>
                                            @elseif ($priority == 'critical')
                                                <span class="badge-urgent">
                                                    <i class="fas fa-exclamation-circle"></i> Critical
                                                </span>
                                            @else
                                                <span class="badge-secondary">
                                                    <i class="fas fa-exclamation-circle"></i> Unknown
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-start">
                                            @if ($label && $badge)
                                                <span class="{{ $badge }}">{{ $label }}</span>
                                            @else
                                                <span class="badge-secondary">Unassigned</span>
                                            @endif
                                        </td>

                                        @php
                                            $names = $voc->assignedUsers->pluck('name')->toArray();
                                        @endphp
                                        @if (getAuthRole() == 'Admin')
                                            <td>
                                                <div class="d-flex align-items-center border-0 gap-2">
                                                    {{-- <img class="agent-avatar rounded-circle"
                                            src="{{ asset('dashboard-img/10.jpg') }}" alt=""> --}}
                                                    {{ !empty($names) ? implode(', ', $names) : 'System' }}</div>
                                            </td>
                                        @else
                                            <td>
                                                <div class="d-flex align-items-center border-0 gap-2">
                                                    {{-- <img class="agent-avatar rounded-circle"
                                            src="{{ asset('dashboard-img/10.jpg') }}" alt=""> --}}
                                                    You</div>
                                            </td>
                                        @endif
                                        {{-- <td class="text-center">
                                            {{ $voc->score }}
                                        </td> --}}

                                        {{-- <td>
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
                                            @elseif ($action_level == 'FEEDBACK')
                                                <span class="badge-purple">
                                                    <i class="fas fa-exclamation-circle"></i> FEEDBACK
                                                </span>
                                            @else
                                                <span class="badge-secondary">
                                                    <i class="fas fa-exclamation-circle"></i> Unknown
                                                </span>
                                            @endif
                                        </td> --}}


                                        <td>
                                            @if (getAuthRole() == 'Admin')
                                                <a class="mt-0 btn btn-sm bg-light text-black"
                                                    href="{{ route('ticket-overview', base64_encode($voc->id)) }}">
                                                    <i class="fa-solid fa-tasks"></i>
                                                </a>
                                            @else
                                                @php
                                                    $icon = 'fa-solid fa-tasks'; // default icon

                                                    if ($voc->picked_by == Auth::id() && $voc->status == 3) {
                                                        $icon = 'fa-solid fa-check';
                                                    } elseif ($voc->picked_by == Auth::id() && $voc->status == 2) {
                                                        $icon = 'fa-solid fa-tasks';
                                                    }
                                                @endphp

                                                <a class="mt-0 btn btn-sm bg-light text-black"
                                                    href="{{ route('ticket-overview', base64_encode($voc->id)) }}">
                                                    <i class="{{ $icon }}"></i>
                                                </a>
                                            @endif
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
                            {{ $vocDataAuto->links() }}
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade {{ $activeTab == 'manualTabs' ? 'show active' : '' }}" id="manualTabs">
                    <div class="table-responsive">
                        <table class="table align-middle tableDivBox">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th style="width: 5%;">#</th>
                                    <th class="text-start">Ticket Id</th>
                                    <th class="text-start">Category</th>
                                    <th class="text-start">Priority</th>
                                    <th class="text-start">Status</th>
                                    <th class="text-start">Assigned To</th>
                                    {{-- <th class="text-start">Customer Id</th> --}}
                                    {{-- <th class="text-start">NPS Score</th> --}}
                                    {{-- <th class="text-start">Instance Type</th> --}}
                                    <th class="text-start">Loop</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($vocDataManual as $index => $voc)
                                    @php
                                        $status = $voc->status;

                                        $label = config("constants.ticket_status.$status");
                                        $badge = config("constants.ticket_badges.$status");

                                        $assignedUser = $voc->assignedUser;
                                    @endphp
                                    <tr>

                                        <td class="text-center fw-semibold">
                                            {{ $vocDataAuto->firstItem() + $index }}
                                        </td>
                                        <td class="text-center fw-semibold">
                                            #{{ $voc->id }} </td>
                                        <td class="text-start">
                                            <div class="d-flex align-items-center gap-2">
                                                {{-- <i class="fas fa-star text-primary"></i> --}}
                                                {{ $voc->category ?? '-' }}
                                            </div>
                                        </td>

                                        <td class="text-start">
                                            @php
                                                $priority = strtolower($voc->priority_level) ?? 'Unknown';
                                            @endphp

                                            @if ($priority == 'high')
                                                <span class="badge-urgent">
                                                    <i class="fas fa-exclamation-circle"></i> High
                                                </span>
                                            @elseif ($priority == 'medium')
                                                <span class="badge-progress">
                                                    <i class="fas fa-exclamation-circle"></i> Medium
                                                </span>
                                            @elseif ($priority == 'low')
                                                <span class="badge-resolved">
                                                    <i class="fas fa-exclamation-circle"></i> Low
                                                </span>
                                            @elseif ($priority == 'critical')
                                                <span class="badge-urgent">
                                                    <i class="fas fa-exclamation-circle"></i> Critical
                                                </span>
                                            @else
                                                <span class="badge-secondary">
                                                    <i class="fas fa-exclamation-circle"></i> Unknown
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-start">
                                            @if ($label && $badge)
                                                <span class="{{ $badge }}">{{ $label }}</span>
                                            @else
                                                <span class="badge-secondary">Unassigned</span>
                                            @endif
                                        </td>

                                        @php
                                            $names = $voc->assignedUsers->pluck('name')->toArray();
                                        @endphp
                                        @if (getAuthRole() == 'Admin')
                                            <td>
                                                <div class="d-flex align-items-center border-0 gap-2">
                                                    {{-- <img class="agent-avatar rounded-circle"
                                            src="{{ asset('dashboard-img/10.jpg') }}" alt=""> --}}
                                                    {{ !empty($names) ? implode(', ', $names) : 'Jack' }}</div>
                                            </td>
                                        @else
                                            <td>
                                                <div class="d-flex align-items-center border-0 gap-2">
                                                    {{-- <img class="agent-avatar rounded-circle"
                                            src="{{ asset('dashboard-img/10.jpg') }}" alt=""> --}}
                                                    You</div>
                                            </td>
                                        @endif
                                        {{-- <td class="text-center">
                                            {{ $voc->score }}
                                        </td> --}}

                                        {{-- <td>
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
                                            @elseif ($action_level == 'FEEDBACK')
                                                <span class="badge-purple">
                                                    <i class="fas fa-exclamation-circle"></i> FEEDBACK
                                                </span>
                                            @else
                                                <span class="badge-secondary">
                                                    <i class="fas fa-exclamation-circle"></i> Unknown
                                                </span>
                                            @endif
                                        </td> --}}


                                        <td>
                                            @if (getAuthRole() == 'Admin')
                                                <a class="mt-0 btn btn-sm bg-light text-black"
                                                    href="{{ route('ticket-overview', base64_encode($voc->id)) }}">
                                                    <i class="fa-solid fa-tasks"></i>
                                                </a>
                                            @else
                                                @php
                                                    $icon = 'fa-solid fa-tasks'; // default icon

                                                    if ($voc->picked_by == Auth::id() && $voc->status == 3) {
                                                        $icon = 'fa-solid fa-check';
                                                    } elseif ($voc->picked_by == Auth::id() && $voc->status == 2) {
                                                        $icon = 'fa-solid fa-tasks';
                                                    }
                                                @endphp

                                                <a class="mt-0 btn btn-sm bg-light text-black"
                                                    href="{{ route('ticket-overview', base64_encode($voc->id)) }}">
                                                    <i class="{{ $icon }}"></i>
                                                </a>
                                            @endif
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
                            {{ $vocDataManual->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
