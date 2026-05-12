<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <h2 class="fs-5 mb-0">Campaign/Surveys</h2>

            {{-- <div class="col-md-auto ms-auto d-flex gap-2 align-items-center">
                <button class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <button class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-calendar"></i> Date Range
                </button>
            </div> --}}
        </div>

        <div class="row px-lg-1">
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-purple">
                            <i class="bi bi-people"></i>
                        </div>
                        <span class="green-badge">+12.5%</span>
                    </div>
                    <p class="mb-0">Total Triggered</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">{{ $totalTriggerd }}</b>
                </div>
            </div>
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-green">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <span class="red-badge">-8.1%</span>
                    </div>
                    <p class="mb-0">Total Responses</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">{{ $totalRecived }}</b>
                </div>
            </div>
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-orange">
                            <i class="bi bi-activity"></i>
                        </div>
                        <span class="green-badge">+4.2%</span>
                    </div>
                    <p class="mb-0">Average Response Rate</p>
                    <b class="border-end-0  fs-5 text-black fw-bold"> {{ $avgResponseRate }}%
                    </b>
                </div>
            </div>
            <div class="col-lg-3 mb-3 px-lg-2">
                <div class="cardBox">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="cardIcon icon-orange">
                            <i class="bi bi-activity"></i>
                        </div>
                        <span class="green-badge">+4.2%</span>
                    </div>
                    <p class="mb-0">Org NPS Score</p>
                    <b class="border-end-0  fs-5 text-black fw-bold">44
                    </b>
                </div>
            </div>
        </div>

        <!-- TABS -->
        <div class="cardBox mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Customer Journey List</h5>
                {{-- <button class="btn btn-sm btn-light border fs-8">
                    <i class="fa fa-download"></i> Export CSV
                </button> --}}
            </div>
            <div class="table-responsive tableDiv2">
                <table class="table align-middle">
                    <thead class="text-muted">
                        <tr>
                            <th>Campaign Name</th>
                            <th>Type</th>
                            <th>Score</th>
                            <th>Total Triggered</th>
                            <th>Total Response</th>
                            <th>Response Rate</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($campaigns as $camp)
                            @php
                                // Type based badge color
                                $type = strtoupper($camp->type);

                                $badgeClass = match ($type) {
                                    'CSAT' => 'badge-urgent',
                                    'NPS' => 'badge-purple',
                                    'JOURNEY' => 'badge-resolved',
                                    default => 'badge-secondary',
                                };

                                // Dummy data (baad me DB se replace kar lena)
                                $triggered = $camp->total_triggered;
                                $response = $camp->total_response;
                                $rate = $triggered > 0 ? round(($response / $triggered) * 100, 1) : 0;
                            @endphp

                            <tr>
                                <td>
                                    <div class="text-black">{{ $camp->campaign_name }}</div>
                                    <!-- <div class="small-text">
                                        Last run: {{ \Carbon\Carbon::parse($camp->created_at)->format('Y-m-d') }}
                                    </div> -->
                                </td>

                                <td>
                                    <span class="{{ $badgeClass }}">{{ $type }}</span>
                                </td>

                                <td>
                                    <span>{{ $camp->score }}</span>
                                </td>

                                <td>{{ number_format($triggered) }}</td>

                                <td>{{ number_format($response) }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                            <div class="progress-bar bg-primary" role="progressbar"
                                                style="width: {{ $rate }}%">
                                            </div>
                                        </div>
                                        <small>{{ $rate }}%</small>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <div class="dropdown actionDropdown">
                                        <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a href="{{ route('dashboard.snapshot', ['id' => base64_encode($camp->id)]) }}"
                                                    class="dropdown-item">Analysis</a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">
                                    No campaigns found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Showing {{ $campaigns->firstItem() }} to {{ $campaigns->lastItem() }} of
                    {{ $campaigns->total() }}
                    results
                </small>

                {{ $campaigns->links() }}
            </div>
        </div>
    </div>
</div>
